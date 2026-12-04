<?php

namespace App\Http\Controllers;

use Session;
use Exception;
use Carbon\Carbon;
use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Pincodes;
use App\Models\Wishlist;
use App\Models\CouponUse;
use App\Models\CategoryTax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{ProductVariant, ProductVariantCombination, Coupon, ProductGraphics};

class CartController extends Controller
{

    public function addToCart(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer'],
                'quantity' => ['nullable', 'integer', 'min:0'],
                'variant_combination_id' => ['nullable', 'integer', 'min:1'],
                'addType' => ['nullable', 'string'],
            ]);

            $userId = Auth::id();
            $productId = (int) $validated['product_id'];
            $quantity = (int) ($validated['quantity'] ?? 1);
            $browserId = $request->cookie('browser_id');
            $product = Product::active()->findOrFail($productId);
            $productVariantCount = ProductVariant::where('product_id', $productId)->count();
            $hasVariants = $productVariantCount > 0;
            $combinationId = (int) ($validated['variant_combination_id'] ?? 0);
            $combination = $combinationId
                ? ProductVariantCombination::where('product_id', $productId)->find($combinationId)
                : null;

            if ($hasVariants && ! $combination) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select a valid product option.',
                ], 422);
            }
            if (
                $combination
                && (
                    count($combination->variantValueIds()) !== $productVariantCount
                    || count($combination->variantSelections()) !== $productVariantCount
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'The selected product option combination is invalid.',
                ], 422);
            }

            $matchingCombination = function ($query) use ($combinationId) {
                if ($combinationId > 0) {
                    $query->where('product_variant_combination_id', $combinationId);
                } else {
                    $query->whereNull('product_variant_combination_id')
                        ->orWhere('product_variant_combination_id', 0);
                }
            };
            $cartQuery = Cart::where('product_id', $productId)
                ->where($matchingCombination);
            if ($userId) {
                $cartQuery->where('user_id', $userId);
            } else {
                $cartQuery->whereNull('user_id')->where('browser_id', $browserId);
            }
            $alreadyExists = $cartQuery->first();

            if (($validated['addType'] ?? null) === 'remove' || $quantity === 0) {
                $alreadyExists?->delete();

                return response()->json(['success' => true]);
            }

            $maximumQuantity = (int) ($product->max_selling_units ?? 0);
            $otherCombinationCartQuery = Cart::where('product_id', $productId)
                ->where($matchingCombination);
            if ($userId) {
                $otherCombinationCartQuery->where('user_id', $userId);
            } else {
                $otherCombinationCartQuery->whereNull('user_id')->where('browser_id', $browserId);
            }
            if ($alreadyExists) {
                $otherCombinationCartQuery->where('id', '!=', $alreadyExists->id);
            }
            $otherCombinationQuantity = (int) $otherCombinationCartQuery->sum('quantity');
            $availableQuantity = $combination
                ? ($product->in_stock ? max(0, (int) $combination->qty) : 0)
                : ($product->in_stock
                    ? ($product->qty !== null
                        ? max(0, (int) $product->qty)
                        : 10)
                    : 0);

            if ($quantity < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quantity must be at least 1.',
                ], 422);
            }
            $isReducingQuantity = $alreadyExists && $quantity < (int) $alreadyExists->quantity;
            $currentCombinationQuantity = $otherCombinationQuantity + (int) ($alreadyExists?->quantity ?? 0);
            $remainingUserLimit = $maximumQuantity > 0
                ? max(0, $maximumQuantity - $otherCombinationQuantity)
                : 0;
            if (! $isReducingQuantity && $maximumQuantity > 0 && $quantity > $remainingUserLimit) {
                return response()->json([
                    'success' => false,
                    'message' => "Maximum limit per user is {$maximumQuantity} for this option. You already have {$currentCombinationQuantity} in your cart.",
                ], 422);
            }
            if (! $isReducingQuantity && $quantity > $availableQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Only {$availableQuantity} unit(s) are currently available in stock.",
                ], 422);
            }

            if (! $alreadyExists) {
                Cart::create([
                    'user_id' => $userId,
                    'browser_id' => $browserId,
                    'product_id' => $productId,
                    'product_variant_combination_id' => $combinationId,
                    'quantity' => $quantity,
                ]);
            } else {
                $alreadyExists->quantity = $quantity;
                $alreadyExists->save();
            }

            return response()->json([
                'success' => true,
            ]);
        } catch (\Exception $e) {
            Log::error('Add to cart error: ' . $e->getMessage());
            return response()->json([
                'success'   => false,
                'message'   => 'An error occurred',
                'error_msg' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * getCartItems function
     *
     * @param Request $request
     * @return void
     */
    public function getCartItems(Request $request)
    {   
        try {
            $browserId = request()->cookie('browser_id');
            $userId = Auth::id();
            $carts = collect();
            if ($userId || $browserId) {
                $carts = Cart::with(['product', 'productVariantCombination'])
                    ->where(function ($query) use ($userId, $browserId) {
                        if ($userId) {
                            $query->where('user_id', $userId);
                        } else {
                            $query->whereNull('user_id');
                        }

                        if ($browserId) {
                            $query->orWhere('browser_id', $browserId);
                        }
                    })
                    ->get();
            }
            
            $cartItems = [];
            $tax_price = 0;
            foreach ($carts as $cart) {
                $product = $cart->product;
                if(empty($product)){
                    continue;
                }
                //$productVariantCombinationId = $cart->product_variant_combination_id ? $cart->productVariantCombination->product : null;

                $categoryTaxes = CategoryTax::where('category_taxes.category_id', $product->main_category_id ?? 0)
                    ->leftJoin('taxes', 'taxes.id', '=', 'category_taxes.tax_id')
                    ->select(
                        'category_taxes.id',
                        'category_taxes.category_id',
                        'taxes.tax_type',
                        'taxes.tax_option',
                        'taxes.tax_from',
                        'taxes.tax_to',
                        'taxes.tax_rate'
                    )
                    ->get();
                
                $combination = $cart?->productVariantCombination;
                $combinationIds = $combination?->variantValueIds() ?? [];
                $selectedVariants = $combination?->variantSelections() ?? [];

                $image = "";
                if(@$product->product_type==1){  
                    $img = ProductGraphics::where('variant_id', $product?->id)
                    ->where('product_id', $product?->id)->where('graphic_type', 'image')->where('is_front',1)->where('status', 1)->first();
                    if($img) {
                        $image = $img->graphic;
                    }
                } else  {
                    if ($combinationIds !== []) {
                        $img = ProductGraphics::whereIn('variant_id', $combinationIds)->where('product_id', $product?->id)->where('graphic_type', 'image')->where('status', 1)->first();
                        if($img) {
                            $image = $img->graphic;
                        }

                    }

                    if (empty($image)) {
                        $image = $product->product_main_images->first()?->graphic;
                    }
                }
                                
                
                $tax_option = "inclusive";
                $tax_type = 'flat';
                $tax_price_total = 0;
                $tax_id = "";
                $tax_rate = 0;
                $finalTax = 0;
                $sellingPrice = $combination?->selling_price ?? $product?->selling_price;
                
                if (!empty($categoryTaxes)) {
                    foreach ($categoryTaxes as $taxKey => $tax) {
                        $tax_type = $tax->tax_type;
                        $taxprice = 0;
                        $tax_price = 0;
                        if ($tax->tax_type == "flat") {
                            $tax_id = $tax->id;
                            $tax_rate = $tax->tax_rate;
                            $tax_option = $tax->tax_option;
                            if ($tax_option == "inclusive") {
                                $taxprice = 1 + ($tax_rate / 100);
                                $tax_price = ($tax->tax_rate > 0 || strToLower($tax->tax_rate) != "no tax") ? ($sellingPrice / $taxprice) : 0;
                                $tax_price = $sellingPrice - $tax_price;
                            } else {
                                $tax_price = ($tax->tax_rate > 0 || strToLower($tax->tax_rate) != "no tax") ? (($sellingPrice * $tax->tax_rate) / 100) : 0;
                            }
                        } else if ($tax->tax_type == "floating") {
                            if (((int)$sellingPrice >= (int)$tax->tax_from) && ((int)$sellingPrice <= (int)$tax->tax_to)) {
                                $tax_id = $tax->id;
                                $tax_rate = $tax->tax_rate;
                                $tax_option = $tax->tax_option;
                                $rate = ($tax->tax_rate > 0 || strToLower($tax->tax_rate) != "no tax") ? $tax->tax_rate : 0;
                                if ($tax_option == "inclusive") {
                                    $taxprice = 1 + ($rate / 100);
                                    $tax_price = ($rate > 0) ? ($sellingPrice / $taxprice) : 0;
                                    $tax_price = $sellingPrice - $tax_price;
                                    break; // exit loop once match is found
                                } else {
                                    $tax_price = ($rate > 0) ? (($sellingPrice * $rate) / 100) : 0;
                                    break; // exit loop once match is found
                                }
                            }
                        }
                    }
                }
                $finalTax = $tax_price * $cart->quantity;

                $finalTax = $tax_price * $cart->quantity;
                $cartPrice = $combination?->price ?? $product?->buying_price ?? $product?->price;
                $cartSellingPrice = $combination?->selling_price ?? $product?->selling_price;
                $cartDiscount = !empty($combination?->discount) ? $combination->discount : $product?->discount;
                $cartDiscountType = !empty($combination?->discount_type) ? $combination->discount_type : $product?->discount_type;
                $combinationStock = $product->in_stock ? max(0, (int) ($combination?->qty ?? 0)) : 0;
                $stockQuantity = $combination
                    ? $combinationStock
                    : ($product->in_stock
                        ? ($product->qty !== null
                            ? max(0, (int) $product->qty)
                            : 10)
                        : 0);
                $userMaximumQuantity = (int) ($product->max_selling_units ?? 0);
                $maximumQuantity = $stockQuantity;

                $priceArr = productDisplayPrice($cartPrice ?? 0);
                $price = $priceArr['raw_amount'];
                $sellingPriceArr = productDisplayPrice($cartSellingPrice);
                $sellingPrice = $sellingPriceArr['raw_amount'];
                $discountAmount = (!empty($combination?->discount_type) && $combination->discount_type == 'flat') ? $price - $sellingPrice : $cartDiscount;



                $cartItems[] = [
                    'randomId'          => uniqid('prod_', true),
                    'productId'         => $product->id,
                    'name'              => $product->name,
                    'variantCombinationId' => $combination?->id,
                    'max_selling_units' => $maximumQuantity,
                    'user_max_selling_units' => $userMaximumQuantity,
                    'min_selling_units' => 1,
                    'quantity'          => $cart->quantity,
                    'price'                     => $price,
                    'priceWithCurrency'         => $priceArr['amount'],
                    'sellingPrice'              => $sellingPrice,
                    'sellingPriceWithCurrency'  => $sellingPriceArr['amount'],
                    'discountType'              => $cartDiscountType,
                    'discountAmount'            => round($discountAmount,2),                   
                    'image'             => Config('constant.PRODUCT_IMAGE_URL') . $image,
                    'selectedVariants'  => $selectedVariants,
                    'tax_option'        => $tax_option,
                    'tax_id'            => $tax_id,
                    'tax_rate'          => $tax_rate,
                    'tax_price'         => $finalTax,
                    'tax_type'          => $tax_type,
                    'rawTaxArr'         => e(json_encode($categoryTaxes)),
                ];
            }
            return response()->json([
                'success' => true,
                'cartItems' => $cartItems

            ]);
        } catch (\Exception $e) {
            Log::error('Add to cart error: ' . $e->getMessage());
            return response()->json([
                'success'   => false,
                'message'   => 'An error occurred',
                'error_msg' => $e->getMessage()
            ], 500);
        }
    }


    public function viewCart()
    {
        try {
            $cartItems = [];
            $userData = '';
            return view('cart.view_cart', compact('cartItems','userData'));
        } 
        catch (\Exception $e) {
            Log::error($e);
            return redirect()->back()->with(['error' => 'Unable to load cart', 'error_msg' => $e->getMessage()]);
        }
    }


    public function checkDelevery(Request $request)
    {
        // try {
        $pincode = $request->pincode;
        $checkpincode = Pincodes::where('pincode', $pincode)->first();
        if ($checkpincode->delivery == 1) {
            $message = "<span style='color:green; font-weight:600;'> Great news! Delivery is available to your area.</span>";
        } elseif ($checkpincode->delivery == 2) {
            $message = "<span style='color:red; font-weight:600;'> Sorry, we currently do not deliver to this location.</span>";
        } elseif ($checkpincode->delivery == 3) {
            $extracharge = $checkpincode->extra_charge ? ' of ₹' . $checkpincode->extra_charge : '';
            $message = "<span style='color:orange; font-weight:600;'> Delivery available with an extra charge{$extracharge}.</span>";
        } else {
            $message = "<span style='color:#555;'> Delivery not available for this pincode.</span>";
        }
        return response()->json([
            'success' => true,
            'data' => [
                'extra_charge' => $checkpincode->extra_charge,
                'message' => $message,
            ]
        ]);

    
    }

    public function applyCoupon(Request $request)
    {
        $userId =  Auth::check() ? Auth::id() : null;

        $request->validate([
            'coupon_code' => 'required|string',
            'cart_total'  => 'required|numeric',
            'cart_items'  => 'required|array',
        ]);

        $coupon = Coupon::where('coupon_code', $request->coupon_code)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->where('end_date', '>=', Carbon::now())
                    ->orwhereNull('end_date');
            })
            ->where(function ($query) use ($userId) {
                $query->where('start_date', '<=', Carbon::now())
                    ->orwhereNull('start_date');
            })->with('coupon_user')
            ->first();
        if (!$coupon) {
            return response()->json(['status' => false, 'message' => 'Invalid or inactive coupon.']);
        }
        $checkCategory = $coupon->category_id;
        $checkSubCat   = !empty($coupon->sub_categories) ? array_filter(json_decode($coupon->sub_categories, true)) : null;
        if ($checkCategory || $checkSubCat) {
            $productIds = collect($request->cart_items)
                ->pluck('productId')
                ->unique()
                ->values()
                ->toArray();

            $products = Product::whereIn('id', $productIds)
                // ->where('is_public', 1)
                ->where('draf', 0)
                ->get(['id', 'main_category_id', 'main_sub_category_id']);

            if ($products->isEmpty()) {
                return response()->json(['status' => false, 'message' => 'Cart contains no valid public products.']);
            }

            $productCategoryIds    = $products->pluck('main_category_id')->unique()->toArray();
            $productSubCategoryIds = $products->pluck('main_sub_category_id')->unique()->toArray();

            // Category check
            if ($checkCategory && !in_array($coupon->category_id, $productCategoryIds)) {
                return response()->json(['status' => false, 'message' => 'Coupon is not valid for the selected product category.']);
            }

            // Subcategory check           
            if ($checkSubCat) {
                $allowedSubCats = is_array($coupon->sub_categories)
                    ? $coupon->sub_categories
                    : array_filter(json_decode($coupon->sub_categories, true));

                $intersect = array_intersect($allowedSubCats, $productSubCategoryIds);

                if (empty($intersect)) {
                    return response()->json(['status' => false, 'message' => 'Coupon is not valid for the selected subcategories.']);
                }
            }
        }

        if ($coupon->user_type && $coupon->user_type !== 'all' && $userId) {
            if (!$userId) {
                return response()->json(['status' => false, 'message' => 'Login required to apply this coupon.']);
            }

            $userOrderCount = Order::where('user_id', $userId)->count();

            if ($coupon->user_type === 'new' && $userOrderCount > 0) {
                return response()->json(['status' => false, 'message' => 'This coupon is only valid for new users.']);
            }

            if ($coupon->user_type === 'existing' && $userOrderCount === 0) {
                return response()->json(['status' => false, 'message' => 'This coupon is only valid for existing users.']);
            }
        }
        if ($userId && $coupon->per_user_avalibity > 0) {
            $perUserUsed = CouponUse::where('user_id', $userId)->where('coupon_id', $coupon->id)->count();
            if ($coupon->per_user_avalibity <= $perUserUsed) {
                return response()->json(['status' => false, 'message' => 'Coupon limit reached.']);
            }
        }
        // Date validity check
        $today = now()->toDateString();
        $formattedDate = Carbon::parse($coupon->start_date)->format('Y-m-d');
        $formattedEnd = Carbon::parse($coupon->end_date)->format('Y-m-d');
        if ($coupon->start_date && $formattedDate > $today) {
            return response()->json(['status' => false, 'message' => 'Coupon not started yet.']);
        }

        if ($coupon->end_date && $formattedEnd < $today) {
            return response()->json(['status' => false, 'message' => 'Coupon expired.']);
        }

        // Limit check
        if (!$coupon->is_unlimited && $coupon->available_coupons <= 0) {
            return response()->json(['status' => false, 'message' => 'Coupon limit reached.']);
        }

        // Private user check
        if ($coupon->coupon_type === 'private') {
            if (!$userId) {
                return response()->json(['status' => false, 'message' => 'Login required to apply this coupon.']);
            }
            $couponUsers = $coupon?->coupon_user?->pluck('user_id')?->toArray() ?? [];
            if (!in_array($userId, $couponUsers)) {
                return response()->json(['status' => false, 'message' => 'You are not allowed to use this private coupon.']);
            }
            /* if (!$request->user_id || !$coupon->customers->contains($request->user_id)) {
                return response()->json(['status' => false, 'message' => 'You are not allowed to use this coupon.']);
            } */
        }


        // Min cart value check
        if ($coupon->min_cart_value && $request->cart_total < $coupon->min_cart_value) {
            return response()->json(['status' => false, 'message' => 'Cart total is below the minimum required for this coupon.']);
        }

        // Discount calculation
        $discount = 0;
        $discount = $coupon->discount_type === 'flat'
            ? $coupon->discount_value
            : ($request->cart_total * $coupon->discount_value) / 100;

        // Apply min and max caps (if set)
        if ($coupon->max_discount) {
            $discount = min($discount, $coupon->max_discount);
        }
        if ($coupon->min_discount) {
            $discount = max($discount, $coupon->min_discount);
        }

        return response()->json([
            'status'   => true,
            'message'  => 'Coupon applied successfully.',
            'discount' => round($discount, 2),
            'coupon'   => $coupon->only('id', 'coupon_code', 'discount_type', 'discount_value'),
        ]);
    }


    public function getCoupon(Request $request)
    {
        $cartItems = $request->cart_items;

        $userId =  Auth::guard('customer')->check() ? Auth::guard('customer')->id() : '';
        if (!$cartItems || !is_array($cartItems)) {
            return response()->json(['status' => false, 'message' => 'Cart information required.']);
        }

        // Step 1: Gather Product Info
        $productIds = collect($cartItems)->pluck('productId')->unique()->toArray();
        $products = Product::whereIn('id', $productIds)->get();

        $categoryIds = $products->pluck('main_category_id')->unique()->toArray();
        $subCategoryIds = $products->pluck('main_sub_category_id')->unique()->toArray();
        $today = now()->toDateString();
        // Step 2: Fetch Active Coupons with Valid Date Range
        $coupons = Coupon::where('is_active', 1)
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($userId) {
                if ($userId) {
                    $q->whereDoesntHave('customers')
                        ->orWhereHas('customers', function ($subQ) use ($userId) {
                            $subQ->where('users.id', $userId);
                        });
                } else {
                    $q->where('coupon_type', 'public');
                }
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
            })
            ->get()
            ->filter(function ($coupon) use ($categoryIds, $subCategoryIds) {
                if ($coupon->category_id && !in_array($coupon->category_id, $categoryIds)) {
                    return false;
                }

                if (!empty($coupon->sub_categories)) {
                    $allowed = is_array($coupon->sub_categories)
                        ? $coupon->sub_categories
                        : json_decode($coupon->sub_categories, true);
                    if (!array_intersect($allowed, $subCategoryIds)) {
                        return false;
                    }
                }

                // Add more user-based filtering if needed (user_id, user_type, etc.)

                return true;
            })->values();

        if ($coupons->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'No applicable coupons found.']);
        }

        $cartTotal = collect($cartItems)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // Step 4: Transform coupons
        $transformedCoupons = $coupons->map(function ($coupon) use ($cartTotal) {
            $isApplicable = true;
            $reason = '';

            if ($coupon->min_order_amount && $cartTotal < $coupon->min_order_amount) {
                $isApplicable = false;
                $reason = 'Minimum order amount ₹' . $coupon->min_order_amount . ' not met.';
            }

            $discountAmount = 0;
            if ($coupon->discount_type === 'flat') {
                $discountAmount = $coupon->discount_value;
            } elseif ($coupon->discount_type === 'percentage') {
                $discountAmount = ($cartTotal * $coupon->discount_value) / 100;
                if ($coupon->max_discount) {
                    $discountAmount = min($discountAmount, $coupon->max_discount);
                }
            }

            $description = '';

            if (!$coupon->min_discount && !$coupon->max_discount) {
                if ($coupon->discount_type === 'flat') {
                    $description = 'Get Rs. ' . $coupon->discount_value . ' off';
                } elseif ($coupon->discount_type === 'percentage') {
                    $description = 'Get' . $coupon->discount_value . '% off';
                }
            }


            if ($coupon->min_discount && $coupon->max_discount) {
                /* $description .= 'Between Rs.' . $coupon->max_discount . ' and Rs. ' . $coupon->min_discount; */
                $description .= 'Get Rs.' . $coupon->min_discount . ' to Rs. ' . $coupon->max_discount . ' off ';
            } elseif ($coupon->max_discount) {
                $description .= ' Up to Rs.' . $coupon->max_discount;
            } elseif ($coupon->min_discount) {
                $description .= 'Minimum Rs.' . $coupon->min_discount;
            }



            if ($coupon->min_cart_value) {
                $description .= ' on minimum purchase of Rs. ' . $coupon->min_cart_value;
                if ($cartTotal < $coupon->min_cart_value) {
                    $isApplicable = false;
                    $difference = $coupon->min_cart_value - $cartTotal;
                    $reason = 'Shop for Rs. ' . $difference . ' more to apply';
                }
            }

            if ($coupon->user_type === 'new') {
                $description .= '(Only for new users)';
            }

            if ($coupon->end_date) {
                $description .= '</br> Expires on: ' . \Carbon\Carbon::parse($coupon->end_date)->format('jS F Y');
            }
            $per_user_avalibity = '';
            if ($coupon->per_user_avalibity) {
                $per_user_avalibitys = $coupon->per_user_avalibity;
                $per_user_avalibity .= $per_user_avalibitys;
            }


            return [
                'code'            => $coupon->coupon_code,
                'name'            => $coupon->name,
                'description'            => $coupon->description,
                'discount_type'   => $coupon->discount_type,
                'discount_value'  => $coupon->discount_value,
                'discount_amount' => round($discountAmount),
                'description'     => $description ?? 'Discount available',
                'is_applicable'   => $isApplicable,
                'reason'          => $reason,
                'per_user_avalibity' => $per_user_avalibity,
            ];
        })->values();

        return response()->json([
            'status'  => true,
            'message' => 'Valid coupons fetched.',
            'coupons' => $transformedCoupons
        ]);
    }

    public function getProductDetails(Request $request)
    {
        $product = Product::with('frontProductImage')->findOrFail($request->product_id);
    
        $frontProductImage = $product->frontProductImage->where('is_front', 1)->first();

        $imgUrl = $frontProductImage->graphic ?? '';

        return response()->json([
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'slug' => $product->slug,
                'selling_price' => $product->selling_price,
                'discount_type' => $product->discount_type,
                'discount_amount' => $product->discount_amount,
                'min_selling_units' => $product->min_selling_units,
                'max_selling_units' => $product->max_selling_units,
                'image' => url($imgUrl != '' ? 'uploads/products/'.$imgUrl : 'assets/front/images/default-product.jpg'),
                'tax_arr' => $product->tax_arr
            ]
        ]);
    }

    public function getCartProducts(Request $request)
    {
        $cartItems = $request->input('cart_items', []);
        if (! is_array($cartItems) || $cartItems === []) {
            return response()->json([]);
        }

        $products = [];
        foreach ($cartItems as $cartItemIndex => $item) {
            $productId = (int) ($item['productId'] ?? 0);
            $product = Product::active()->find($productId);
            if (! $product) {
                $products[] = [
                    'cartItemIndex' => $cartItemIndex,
                    'productId' => $productId,
                    'unavailable' => true,
                ];
                continue;
            }

            $combinationId = (int) ($item['variantCombinationId'] ?? 0);
            $combination = $combinationId
                ? ProductVariantCombination::where('product_id', $productId)->find($combinationId)
                : null;

            if (! $combination && ! empty($item['selectedVariants'])) {
                $combination = ProductVariantCombination::findForProductAndSelections(
                    $productId,
                    $item['selectedVariants']
                );
            }

            $productVariantCount = ProductVariant::where('product_id', $productId)->count();
            if (
                $productVariantCount > 0
                && (
                    ! $combination
                    || count($combination->variantValueIds()) !== $productVariantCount
                    || count($combination->variantSelections()) !== $productVariantCount
                )
            ) {
                $products[] = [
                    'cartItemIndex' => $cartItemIndex,
                    'productId' => $productId,
                    'variantCombinationId' => null,
                    'unavailable' => true,
                ];
                continue;
            }

            $price = $combination?->price ?? $product->buying_price ?? $product->price;
            $sellingPrice = $combination?->selling_price ?? $product->selling_price;
            $stockQuantity = $combination
                ? ($product->in_stock ? max(0, (int) $combination->qty) : 0)
                : ($product->in_stock
                    ? ($product->qty !== null
                        ? max(0, (int) $product->qty)
                        : 10)
                    : 0);
            $maxSellingUnits = (int) ($product->max_selling_units ?? 0);
            $priceInfo = productDisplayPrice($price);
            $sellingPriceInfo = productDisplayPrice($sellingPrice);

            $products[] = [
                'cartItemIndex' => $cartItemIndex,
                'productId' => $productId,
                'variantCombinationId' => $combination?->id,
                'price' => $priceInfo['raw_amount'],
                'priceWithCurrency' => $priceInfo['amount'],
                'selling_price' => $sellingPriceInfo['raw_amount'],
                'sellingPriceWithCurrency' => $sellingPriceInfo['amount'],
                'max_selling_units' => $stockQuantity,
                'user_max_selling_units' => $maxSellingUnits,
                'min_selling_units' => 1,
                'discountType' => $combination?->discount_type ?? $product->discount_type,
                'discountAmount' => $combination?->discount ?? $product->discount ?? 0,
                'unavailable' => $stockQuantity <= 0,
            ];
        }

        return response()->json([
            'products' => $products
        ]);
    }
}
