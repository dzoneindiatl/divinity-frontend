<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Models\State;
use App\Models\City;
use App\Models\User;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Country;
use App\Models\UserAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemTax;
use App\Models\OrderStatusHistory;
use App\Models\OrderNotifications;
use App\Models\orderSuccessEmail;
use App\Models\CategoryTax;
use App\Models\ProductVariantCombination;
use App\Models\ProductVariant;
use App\Models\Coupon;
use App\Models\CouponUse;
use App\Models\InvoiceSetting;
use App\Models\WalletHistory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Session, Auth, Config, DB;
use App\Service\PayPalService;
// use App\Notifications\orderSuccessEmail;
use Illuminate\Support\Facades\Notification;
use App\Service\MailService; 

/*

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use App\Models\ProductVariantCombination;

use App\Models\PaymentMethod;
use App\Models\ProductVariantCombinationImage;


use Illuminate\Support\Str;
use Razorpay\Api\Api;
use App\Models\Coupon;
use App\Models\CouponUse;

use App\Models\Country;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemTax;
use App\Models\OrderStatusHistory;
use App\Models\WalletHistory;
use App\Models\{OrderNotifications,OrderAddress};
use Illuminate\Support\Facades\DB;

use App\Service\PayPalService;
use App\Notifications\orderSuccessEmail;
use Illuminate\Support\Facades\Notification;
*/

class CheckoutController extends Controller
{
    protected $paypalService;
    protected $mailService; 
    public function __construct(PayPalService $paypalService,MailService $mailService)
    {
        $this->paypalService = $paypalService;
        $this->mailService = $mailService;
    }
    

    
    public function getPinCodeInfo(Request $request) {
        if(empty($request->pincode)){
            return response()->json(['status'=>'error', 'message' => 'Pincode required.'], 400);
        }
        $pincode = $request->pincode;
        // Validate the pincode format (assuming it's a 6-digit number)
        if (!preg_match('/^\d{6}$/', $pincode)) {
            return response()->json(['status'=>'error', 'message' => 'Invalid pincode format.'], 400);
        }

        // Fetch pincode information from the database       

        return Cache::remember('pincode_info_'.$pincode, Carbon::now()->addDays(30), function() use($pincode) {
            $pincodeInfo = DB::table('pincodes')->where('pincode', $pincode)->first();
            if (!$pincodeInfo) {
                return response()->json(['status'=>'error', 'message' => 'Pincode not found.'], 404);
            }
            $city = null;
            if(!empty($pincodeInfo->state_id) && !empty($pincodeInfo->district)){
                $city = City::where('state_id', $pincodeInfo->state_id)
                            ->where('country_id', $pincodeInfo->country_id)
                            ->where('name', 'LIKE', '%'.$pincodeInfo->district.'%')
                            ->first();
            }

            return response()->json(['status'=>'success', 'data'=>[
                    'pincode' => $pincodeInfo->pincode,
                    'city' => !empty( $city->name) ? $city->name : '',
                    'city_id' => !empty($city->id) ? $city->id : $pincodeInfo->city_id,
                    'state' => $pincodeInfo->statename,
                    'state_id' => $pincodeInfo->state_id,
                    'country' => 'IN',
                    'country_id' => $pincodeInfo->country_id,
                ]
            ]);
        });
    }


    public function saveAddress(Request $request){
        $postData = $request->all();
        $user = Auth::user();
        $address = new UserAddress();
        $address->type = $request->type ?? $request->address_type; // 'billing' or 'shipping'
        $address->user_id = $user->id;
        $address->name = $postData['firstname'].' '.$postData['lastname'];
        $address->email = $user->email;
        $address->phone_number = $postData['phone'];
        $address->alternate_number = $postData['phone'];
        $address->country_id = $request->country ?? $request->country_id;
        $address->state_id = $request->state ?? $request->state_id;
        $address->city_id = $request->city ?? $request->city_id;
        $address->postal_code = $postData['postal_code'];
        $address->landmark = $postData['addressSecond'];
        $address->address = $postData['address'];
        $address->address_type = $postData['address_place_type']; // 1=Home, 2=Office, 3=Others
        $address->save();
         
        return response()->json([
            'success' => true,
            'message' => 'Your address has been successfully saved.',
            'redirect_url' => url('/checkout')
        ]);
    }


    /**
     * index function for checkout
     *
     * @return void
     */
    public function index()
    {
        //try {
            $cartItems = [];
            $userData = [];
            $state = [];
            $city = [];
            $countryList = Country::get();
            
           $userBillingAddress =[];
           $usershippingAddress =[];
            if (Auth::user()) {
                $userId = auth()->user()->id;
                 $userBillingAddress = UserAddress::with(['country', 'state', 'city'])->where(['user_id' => $userId, 'type' => 'billing'])->orderBy('id', 'desc')->get();
                 $usershippingAddress = UserAddress::with(['country', 'state', 'city'])->where(['user_id' =>$userId, 'type'=>'shipping'])->orderBy('id', 'desc')->get();
                $userData = User::where('users.id', $userId)
                    ->where('user_addresses.is_primary', 1)
                    ->select('users.id','users.name','users.email','users.phone_number','users.referral_code','users.user_referral_code','users.referral_wallet','users.refund_wallet','users.wallet_avl_balance','users.wallet_active','users.referral_wallet','user_addresses.country_id','user_addresses.address','user_addresses.postal_code','user_addresses.city_id','user_addresses.state_id','user_addresses.shipping_address','user_addresses.landmark','countries.sortname','countries.code','countries.name as country_name')
                    ->leftJoin('user_addresses', 'user_addresses.user_id', '=', 'users.id')
                    ->leftJoin('countries', 'user_addresses.country_id', '=', 'countries.id')
                    ->first();
              
                $state = State::where('id', $userData['state_id'] ?? '')->first();
                
                $city = City::where('id', $userData['city_id'] ?? '')->first();
                // dd($state);
                // Get cart items from DB
                $cartRecords = Cart::with(['product', 'productVariantCombination'])
                    ->where('user_id', $userId)
                    ->get();
                    
                if(!empty($cartRecords)){
                   
                    foreach ($cartRecords as $cart) {
                        $product = $cart->product;
                        if ($product) {
                            $combination = $cart->productVariantCombination;
                            $selectedVariants = $combination?->variantSelections() ?? [];

                            $cartItems[] = [
                                'product' => $product,
                                'combination' => $combination,
                                'selectedVariants' => $selectedVariants,
                                'selling_price' => $combination?->selling_price ?? $product->selling_price,
                                'quantity' => $cart->quantity,
                            ];
                        }
                    }
                }
                
            }

            return view('products.checkout', compact('cartItems', 'countryList', 'userData', 'state', 'city','userBillingAddress','usershippingAddress'));
        
        /*
        } catch (\Exception $e) {
            Log::error($e);
            // dd($e->getMessage());
            return redirect()->back()->with(['error' => 'Unable to load cart', 'error_msg' => $e->getMessage()]);
        }
        */
    }

    public function getUserAddress(Request $request, $addressId) {
        
        if (empty($addressId)) {
            return response()->json(['error' => 'Address ID is required.'], 400);
        }
        if(!is_numeric($addressId)){
            $addressId = base64_decode($addressId);
        }

        $address = UserAddress::where('id', $addressId)->first();           
        
        if (!$address) {
            return response()->json(['error' => 'Address not found.'], 404);
        }
        
        $name = $address->name;
        $parts = explode(' ', $name, 2);
        $firstname = $parts[0];
        $lastname = isset($parts[1]) ? $parts[1] : '';

        $states = State::where('country_id', $address->country_id)->get();
        $cities = City::where('state_id', $address->state_id)->get();

        return response()->json([
            'country' => $address->country_id,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'address' => $address->address,
            'addressSecond' => $address->landmark,
            'state' => $address->state_id,
            'city' => $address->city_id,
            'city_name' => $address->city->name ?? '',
            'postal_code' => $address->postal_code,
            'phone' => $address->phone_number,
            //'address_place_type' => ($address->address_type ==1 ? 'Home' : ($address->address_type ==2? 'Office': 'Others') ),
            'address_place_type' => $address->address_type,
            'address_id' => $addressId,
            'states' => $states,
            'cities' => $cities,
        ]);
        
        //echo "<pre>@@".$addressId; print_r($userAddresses); exit;
    }

    
    public function updateAddress(Request $request){
        $postData = $request->all();
        $address = UserAddress::where('id', $postData['addressId'])->firstOrFail();
        $address->name = $postData['firstname'] . ' ' . $postData['lastname'];
        if(!empty($postData['phone_number'])) {
            $address->phone_number = $postData['phone_number'];
            $address->alternate_number = $postData['phone_number'];
        }
        $address->country_id = $request->country ?? $request->country_id;
        $address->state_id = $request->state ?? $request->state_id;
        $address->city_id = $request->city ?? $request->city_id;
        $address->postal_code = $postData['postal_code'];
        $address->landmark = $postData['addressSecond'] ?? null;
        $address->address = $postData['address'];
        $address->address_type = $postData['address_place_type'];
        $address->save();
    
        return response()->json(['success' => true, 'message' => 'Address updated successfully.']);
    }

    public function setPrimaryAddress(Request $request){
        $userId = Auth::user()->id;
        DB::beginTransaction();
        try {
            UserAddress::where('user_id', $userId)->where('type', $request->type)->update(['is_primary' => 0]);
            $address = UserAddress::where('id', $request->addressId)->where('user_id', $userId)->where('type', $request->type)->first();
            if (!$address) {
                return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
            }
            $address->is_primary = 1;
            $address->save();
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Address successfully set as primary.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error setting primary address: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to set primary address.'], 500);
        }        
    }

    private function createOrUpdateGuestCustomer(array $guestData): User
    {
        $email = Str::lower(trim($guestData['email']));
        $name = trim($guestData['name']);
        $customerRoleId = config('constant.ROLE_ID.CUSTOMER_ROLE_ID');

        return DB::transaction(function () use ($email, $name, $guestData, $customerRoleId) {
            $user = User::whereRaw('LOWER(email) = ?', [$email])
                ->lockForUpdate()
                ->first();

            if ($user) {
                if (
                    (int) $user->user_role_id !== (int) $customerRoleId
                    || ! $user->is_guest_account
                    || $user->is_active
                ) {
                    throw ValidationException::withMessages([
                        'guest.email' => 'This email is already registered. Please log in or use another email address.',
                    ]);
                }

                $user->name = $name;
                $user->phone_number = $guestData['phone_number'];
                $user->save();

                return $user;
            }

            $baseSlug = Str::slug(Str::lower($name)) ?: 'guest-customer';
            $slug = $baseSlug;
            $suffix = 1;
            while (User::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $suffix++;
            }

            $user = new User();
            $user->user_role_id = $customerRoleId;
            $user->slug = $slug;
            $user->name = $name;
            $user->email = $email;
            $user->phone_number = $guestData['phone_number'];
            $user->password = Hash::make(Str::random(64));
            $user->email_verified_at = null;
            $user->wallet_avl_balance = 0;
            $user->is_verified = 0;
            $user->is_active = 0;
            $user->is_approved = 1;
            $user->is_guest_account = true;
            $user->save();

            return $user;
        });
    }

    private function createGuestOrderAddress(User $user, string $type, array $addressData): UserAddress
    {
        return UserAddress::create([
            'user_id' => $user->id,
            'type' => $type,
            'name' => $addressData['name'],
            'email' => $addressData['email'],
            'phone_number' => $addressData['phone_number'],
            'alternate_number' => $addressData['phone_number'],
            'country_id' => $addressData['country_id'],
            'state_id' => $addressData['state_id'],
            'city_id' => $addressData['city_id'],
            'postal_code' => $addressData['postal_code'],
            'address' => $addressData['address'],
            'address_type' => $addressData['address_type'],
            'landmark' => $addressData['landmark'] ?? null,
        ]);
    }

    public function getuserWallet($userId)
    {
        $userwallet = 0;
        $userwalletArr = User::where('id', $userId)->first();
        if(!empty($userwalletArr)){
            $userwallet = $userwalletArr->wallet_avl_balance;
        }
        return $userwallet;
    }
    
    public function placeOrder(Request $request)
    {
        $request->validate([
            'cartItems' => ['required', 'array', 'min:1'],
            'cartItems.*.productId' => ['required', 'integer'],
            'cartItems.*.quantity' => ['required', 'integer', 'min:1'],
            'cartItems.*.variantCombinationId' => ['nullable', 'integer', 'min:1'],
            'cartItems.*.selectedVariants' => ['nullable', 'array'],
            'payment_mode' => ['required', 'string'],
        ]);

        if (! Auth::check()) {
            $request->validate([
                'guest' => ['required', 'array'],
                'guest.name' => ['required', 'string', 'max:255'],
                'guest.email' => ['required', 'email', 'max:255'],
                'guest.phone_number' => ['required', 'string', 'max:30'],
                'guest.shipping_address' => ['required', 'array'],
                'guest.shipping_address.name' => ['required', 'string', 'max:255'],
                'guest.shipping_address.email' => ['required', 'email', 'max:255'],
                'guest.shipping_address.phone_number' => ['required', 'string', 'max:30'],
                'guest.shipping_address.country_id' => ['required', 'integer', 'exists:countries,id'],
                'guest.shipping_address.state_id' => ['required', 'integer', 'exists:states,id'],
                'guest.shipping_address.city_id' => ['required', 'integer', 'exists:cities,id'],
                'guest.shipping_address.postal_code' => ['required', 'string', 'max:30'],
                'guest.shipping_address.address' => ['required', 'string', 'max:2000'],
                'guest.shipping_address.address_type' => ['required', 'in:1,2,3'],
                'guest.shipping_address.landmark' => ['nullable', 'string', 'max:255'],
                'guest.billing_address' => ['required', 'array'],
                'guest.billing_address.name' => ['required', 'string', 'max:255'],
                'guest.billing_address.email' => ['required', 'email', 'max:255'],
                'guest.billing_address.phone_number' => ['required', 'string', 'max:30'],
                'guest.billing_address.country_id' => ['required', 'integer', 'exists:countries,id'],
                'guest.billing_address.state_id' => ['required', 'integer', 'exists:states,id'],
                'guest.billing_address.city_id' => ['required', 'integer', 'exists:cities,id'],
                'guest.billing_address.postal_code' => ['required', 'string', 'max:30'],
                'guest.billing_address.address' => ['required', 'string', 'max:2000'],
                'guest.billing_address.address_type' => ['required', 'in:1,2,3'],
                'guest.billing_address.landmark' => ['nullable', 'string', 'max:255'],
            ]);

            if (in_array($request->payment_mode, ['wallet', 'user_wallet', 'razorpay_with_wallet', 'paypal_with_wallet', 'cod_with_wallet'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wallet payment is available only to signed-in customers.',
                ], 422);
            }

            if (
                Str::lower(trim($request->input('guest.email'))) !==
                Str::lower(trim($request->input('guest.shipping_address.email')))
            ) {
                throw ValidationException::withMessages([
                    'guest.email' => 'Use the shipping contact email for the guest order.',
                ]);
            }

            if ($request->filled('shipping_id') || $request->filled('billing_id')) {
                throw ValidationException::withMessages([
                    'shipping_id' => 'Guest checkout must provide shipping details directly.',
                ]);
            }
        }

        $currency = getUserCurrency('currency');
        $wallet_amount = (float) auth()?->user()?->wallet_avl_balance ?? 0;
        $resp = [];

        // Backend Order validation 
        $login_user_id =  auth()?->user()?->id;
        $userAvailableWalletAmount = $this->getuserWallet($login_user_id);

        $codMaxLimit = 5000;
        $invoiceSetting = InvoiceSetting::where('prefix', 'site')->first();
        if(!empty($invoiceSetting)){
            $codMaxLimit = $invoiceSetting->cash_on_limit;
        }

        $validation_error = '';
        $normalizedCartItems = [];
        $totalQuantity = collect($request->cartItems)->sum(fn ($item) => (int) $item['quantity']);
        $couponDiscount = max(0, (float) $request->input('coupon_discount', 0));
        $lineSubtotal = 0;
        $exclusiveTaxTotal = 0;
        $quantitiesByCombination = [];

        foreach ($request->cartItems as $cart) {
            $productId = (int) $cart['productId'];
            $quantity = (int) $cart['quantity'];
            $product = Product::active()->find($productId);

            if (! $product) {
                $validation_error .= ' </br> Your order contains an inactive product.';
                continue;
            }

            $productVariantCount = ProductVariant::where('product_id', $productId)->count();
            $combinationId = (int) ($cart['variantCombinationId'] ?? $cart['product_variant_combination_id'] ?? 0);
            $combination = $combinationId
                ? ProductVariantCombination::where('product_id', $productId)->find($combinationId)
                : null;

            if (! $combination && ! empty($cart['selectedVariants'])) {
                $combination = ProductVariantCombination::findForProductAndSelections(
                    $productId,
                    $cart['selectedVariants']
                );
            }

            if ($productVariantCount > 0 && ! $combination) {
                $validation_error .= ' </br> Please select a valid option combination for each product.';
                continue;
            }

            if ($combination) {
                $variantValueIds = $combination->variantValueIds();
                if (
                    count($variantValueIds) !== $productVariantCount
                    || count($combination->variantSelections()) !== $productVariantCount
                ) {
                    $validation_error .= ' </br> The selected product option combination is invalid.';
                    continue;
                }
            }

            $maximumQuantity = (int) ($product->max_selling_units ?? 0);
            $stockQuantity = $combination
                ? ($product->in_stock ? max(0, (int) $combination->qty) : 0)
                : ($product->in_stock
                    ? ($product->qty !== null
                        ? max(0, (int) $product->qty)
                        : 10)
                    : 0);
            $combinationKey = $productId . ':' . ($combination?->id ?? 0);
            $quantitiesByCombination[$combinationKey] = ($quantitiesByCombination[$combinationKey] ?? 0) + $quantity;

            if ($quantity < 1) {
                $validation_error .= ' </br> Quantity must be at least 1.';
                continue;
            }
            if ($maximumQuantity > 0 && $quantitiesByCombination[$combinationKey] > $maximumQuantity) {
                $validation_error .= " </br> Maximum limit per user is {$maximumQuantity} for this option. You cannot add more than this.";
                continue;
            }
            if ($quantitiesByCombination[$combinationKey] > $stockQuantity) {
                $validation_error .= " </br> Only {$stockQuantity} unit(s) are currently available in stock.";
                continue;
            }

            $price = productDisplayPrice(
                $combination?->price ?? $product->buying_price ?? $product->price
            )['raw_amount'];
            $sellingPrice = productDisplayPrice(
                $combination?->selling_price ?? $product->selling_price
            )['raw_amount'];
            $netSellingPrice = max(0, $sellingPrice - ($totalQuantity > 0 ? $couponDiscount / $totalQuantity : 0));
            $taxPricePerUnit = 0;
            $taxOption = 'inclusive';
            $taxType = 'flat';
            $taxId = null;
            $taxRate = 0;

            $taxes = CategoryTax::where('category_taxes.category_id', $product->main_category_id ?? 0)
                ->leftJoin('taxes', 'taxes.id', '=', 'category_taxes.tax_id')
                ->get([
                    'category_taxes.id',
                    'taxes.tax_type',
                    'taxes.tax_option',
                    'taxes.tax_from',
                    'taxes.tax_to',
                    'taxes.tax_rate',
                ]);

            foreach ($taxes as $tax) {
                $rate = is_numeric($tax->tax_rate) ? (float) $tax->tax_rate : 0;
                if ($tax->tax_type === 'floating') {
                    if ($netSellingPrice < (float) $tax->tax_from || $netSellingPrice > (float) $tax->tax_to) {
                        continue;
                    }
                    $taxPricePerUnit = $tax->tax_option === 'inclusive'
                        ? $netSellingPrice - ($netSellingPrice / (1 + ($rate / 100)))
                        : ($netSellingPrice * $rate / 100);
                    $taxOption = $tax->tax_option ?? 'inclusive';
                    $taxType = 'floating';
                    $taxId = $tax->id;
                    $taxRate = $rate;
                    break;
                }

                if ($tax->tax_type === 'flat') {
                    $taxPricePerUnit += $tax->tax_option === 'inclusive'
                        ? $netSellingPrice - ($netSellingPrice / (1 + ($rate / 100)))
                        : ($netSellingPrice * $rate / 100);
                    $taxOption = $tax->tax_option ?? 'inclusive';
                    $taxType = 'flat';
                    $taxId = $tax->id;
                    $taxRate = $rate;
                }
            }

            $cart['variantCombinationId'] = $combination?->id;
            $cart['selectedVariants'] = $combination?->variantSelections() ?? [];
            $cart['price'] = $price;
            $cart['sellingPrice'] = $sellingPrice;
            $cart['tax_option'] = $taxOption;
            $cart['tax_type'] = $taxType;
            $cart['tax_id'] = $taxId;
            $cart['tax_rate'] = $taxRate;
            $cart['tax_price'] = $taxPricePerUnit * $quantity;
            $normalizedCartItems[] = $cart;

            $lineSubtotal += $sellingPrice * $quantity;
            if ($taxOption === 'exclusive') {
                $exclusiveTaxTotal += $taxPricePerUnit * $quantity;
            }
        }

        $request->merge([
            'cartItems' => $normalizedCartItems,
            'cart_items' => $normalizedCartItems,
            'sub_total' => max(
                0,
                $lineSubtotal - min($couponDiscount, $lineSubtotal) + $exclusiveTaxTotal
                    + (float) $request->input('shippingcharge', 0)
            ),
        ]);

        if($request->sub_total < 0){
            $validation_error .= " </br>Your order amount should be greater than zero";
        }
        if($request->sub_total == 0){
            $validation_error .= " </br> Your order amount cant be zero";
        }
        if($request->wallet_amount > $userAvailableWalletAmount){
            $validation_error .= " </br> You dont have exact amount in wallet";
        } 
        if($request->payment_mode =='cod' && $request->sub_total > $codMaxLimit){
            $validation_error .= " </br> You have reached maximum amount for COD order.";
        } 

        // Apply Coupon Validation 
        if(!empty($request->coupon_id)){
            $couponDetail = Coupon::where('id', $request->coupon_id)->where('is_active', 1)->first();
            if(empty($couponDetail)){
                    $validation_error .= ' </br> Your coupon does not activated';
            } else {
                $couponStatus = $this->applyCoupon($couponDetail->coupon_code, $request->sub_total, $request->cart_items);
                if($couponStatus->original['status']==false){
                    $validation_error .=   " </br> " . $couponStatus->original['message'];
                }
                // Apply Coupon VAlidation 
            }
        }

        if (!empty($validation_error)) {
            $responseError['success'] = false;
            $responseError['data'] = [];
            $responseError['product_order_id'] = false;
            $responseError['message'] = $validation_error;
            return response()->json($responseError);
        }

        if (! Auth::check()) {
            $guestData = $request->input('guest');
            $guestData['email'] = Str::lower(trim($guestData['email']));
            $guestUser = $this->createOrUpdateGuestCustomer($guestData);

            session()->put('guest_order_user_id', $guestUser->id);
            session()->put('guest_checkout_addresses', [
                'shipping' => $guestData['shipping_address'],
                'billing' => $guestData['billing_address'],
            ]);
        }

        // Backend Order validation 

        // $subTotalAmountInINR = 500;
        $subTotalAmountInINR = $request->sub_total;
        
        if ($request->payment_mode == 'cod') {
            $order_id = $this->createOrder(
                'cod',
                $request->sub_total,
                'unpaid',
                $request->coupon_id,
                $request->coupon_discount,
                0,
                $request->shippingcharge,
                $request->billing_id,
                $request->shipping_id,
                $request->cartItems
            );
            $resp['success'] = true;
            $resp['message'] = "Success";
            $resp['url'] = route('order.success', ['order_id' => encrypt($order_id)]);
            return response()->json($resp);
        } 
        elseif ($request->payment_mode == 'razor_pay') {
            $cartNotes = $request->cartItems;
            session()->put('cart_items', $cartNotes);
            $post_fields = [
                "amount" =>  (int) ( $subTotalAmountInINR * 100),
                "currency" => "INR",
                "receipt" => "Receipt",
                "partial_payment" => false,
                "first_payment_min_amount" => 200,
                "notes" => [
                    "coupon_id"         => $request->coupon_id,
                    "coupon_discount"   => $request->coupon_discount,
                    "shippingcharge"    => $request->shippingcharge,
                    "billing_id"        => $request->billing_id,
                    "shipping_id"       => $request->shipping_id,
                    "payment_method"    => 'razorpay',
                    "wallet_amount"     => 0,
                ]
            ];
            $order_url = env('RAZORPAY_DEFAULT_URL') . "orders";
            $order = $this->callApi($order_url, $post_fields, 'razorpay');
            if ((!empty($order['status']) && $order['status'] == 'error') || isset($order['data']['error'])) {
                $resp['success'] = false;
                $resp['data'] = [];
                $resp['product_order_id'] = false;
                $resp['payment_type'] = 'razor_pay';
                $resp['type'] = 'razorpay';
                $resp['message'] = !empty($order['data']['error']) ? $order['data']['error'] : 'Something went wrong';
            } else {
                $resp['success'] = true;
                $resp['data'] = $order['data'];
                $resp['product_order_id'] = false;
                $resp['message'] = "Success";
                $resp['post_fields'] = $post_fields;
                $resp['payment_type'] = 'razor_pay';
                $resp['type'] = 'razorpay';
            }

            return response()->json($resp);
        }

        elseif ($request->payment_mode == 'razorpay_with_wallet') {
            $cartNotes = $request->cartItems;
            session()->put('cart_items', $cartNotes);
            $paidAmount = (float)  $subTotalAmountInINR - $wallet_amount;

            // If wallet amount covers the total amount
            if ($wallet_amount >= $subTotalAmountInINR) {
                $order_number = $this->random_strings(8);
                $order_id = $this->createOrder('wallet', $subTotalAmountInINR, 'paid', $request->coupon_id, $request->coupon_discount, $subTotalAmountInINR, $request->shippingcharge, $request->billing_id, $request->shipping_id, $request->cartItems);
                
                $resp['success'] = true;
                $resp['url'] = route('order.success', ['order_id' => encrypt($order_id)]);
                $resp['message'] = "Success";
                return response()->json($resp);
            }

            // If wallet amount is less than total amount
            if ($paidAmount < 0) {
                return response()->json(['success' => false, 'message' => 'Invalid wallet amount.']);
            }
            $post_fields = [
                "amount" => (int) ($paidAmount * 100),
                "currency" => "INR",
                "receipt" => "Receipt",
                "partial_payment" => false,
                "first_payment_min_amount" => 200,
                "notes" => [
                    "coupon_id"         => $request->coupon_id,
                    "coupon_discount"   => $request->coupon_discount,
                    "shippingcharge"    => $request->shippingcharge,
                    "billing_id"        => $request->billing_id,
                    "shipping_id"       => $request->shipping_id,
                    "payment_method"    => 'razorpay_with_wallet',
                    "wallet_amount"     => $wallet_amount,
                ]
            ];

            $order_url = env('RAZORPAY_DEFAULT_URL') . "orders";
            $order = $this->callApi($order_url, $post_fields, 'razorpay');
            if ((!empty($order['status']) && $order['status'] == 'error') || isset($order['data']['error'])) {
                $resp['success'] = false;
                $resp['data'] = [];
                $resp['product_order_id'] = false;
                $resp['message'] = !empty($order['error']['description']) ? $order['error']['description'] : 'Something went wrong';
                $resp['error'] = $order;
                $resp['post_fields'] = $post_fields;
            } else {
                $resp['success'] = true;
                $resp['data'] = $order['data'];
                $resp['product_order_id'] = false;
                $resp['message'] = "Success";
                $resp['post_fields'] = $post_fields;
            }

            return response()->json($resp);
        }

        elseif ($request->payment_mode == 'paypal') {
            $cartNotes = $request->cartItems;
            session()->put('cart_items', $cartNotes);
            session()->put('paypal_request', $request->all());
            $note = json_encode([
                    "coupon_id"         => $request->coupon_id,
                    "coupon_discount"   => $request->coupon_discount,
                    "shippingcharge"    => $request->shippingcharge,
                    "billing_id"        => $request->billing_id,
                    "shipping_id"       => $request->shipping_id,
                    "payment_method"    => 'paypal',
                    "wallet_amount"     => $wallet_amount,
            ]);
            $response = $this->paypalService->createOrder($request->sub_total, $note);
            if (!empty($response['error'])) {
                $resp['success'] = false;
                $resp['data'] = [];
                $resp['product_order_id'] = false;
                $resp['message'] = $response['message'] ?? 'Something went wrong';
            } else {
                $approvalUrl = $this->paypalService->getApprovalLink($response);            
                if (empty($approvalUrl)) {
                    $resp['success'] = false;
                    $resp['data'] = [];
                    $resp['product_order_id'] = false;
                    $resp['message'] = 'Something went wrong';
                } else {
                    $resp['success'] = true;
                    $resp['data'] = [];
                    $resp['url'] = $approvalUrl;
                    $resp['currency'] = $currency;
                    $resp['product_order_id'] = false;
                    $resp['message'] = "Success";
                }
            }            
            return response()->json($resp);
        }
        elseif ($request->payment_mode == 'paypal_with_wallet') {
            $cartNotes = $request->cartItems;
            session()->put('cart_items', $cartNotes);
            session()->put('paypal_request', $request->all());
            $note = json_encode([
                    "coupon_id"         => $request->coupon_id,
                    "coupon_discount"   => $request->coupon_discount,
                    "shippingcharge"    => $request->shippingcharge,
                    "billing_id"        => $request->billing_id,
                    "shipping_id"       => $request->shipping_id,
                    "payment_method"    => 'paypal_with_wallet',
                    "wallet_amount"     => $wallet_amount,
            ]);
            $paidAmount = $request->sub_total - $wallet_amount;

            // If wallet amount covers the total amount
            if ($wallet_amount >= $request->sub_total) {
                $order_number = $this->random_strings(8);
                $order_id = $this->createOrder('wallet', $request->sub_total, 'paid', $request->coupon_id, $request->coupon_discount, $request->sub_total, $request->shippingcharge, $request->billing_id, $request->shipping_id, $request->cartItems);
                
                $resp['success'] = true;
                $resp['url'] = route('order.success', ['order_id' => encrypt($order_id)]);
                $resp['message'] = "Success";
                return response()->json($resp);
            }

            // If wallet amount is less than total amount
            if ($paidAmount < 0) {
                return response()->json(['success' => false, 'message' => 'Invalid wallet amount.']);
            }

            $response = $this->paypalService->createOrder($paidAmount, $note);
            if (!empty($response['error'])) {
                $resp['success'] = false;
                $resp['data'] = [];
                $resp['product_order_id'] = false;
                $resp['message'] = $response['message'] ?? 'Something went wrong';
            } else {
                $approvalUrl = $this->paypalService->getApprovalLink($response);            
                if (empty($approvalUrl)) {
                    $resp['success'] = false;
                    $resp['data'] = [];
                    $resp['product_order_id'] = false;
                    $resp['message'] = 'Something went wrong';
                } else {
                    $resp['success'] = true;
                    $resp['data'] = [];
                    $resp['url'] = $approvalUrl;
                    $resp['currency'] = $currency;
                    $resp['product_order_id'] = false;
                    $resp['message'] = "Success";
                }
                return response()->json($resp);
            }  
           
        } elseif ($request->payment_mode == 'wallet' || $request->payment_mode == 'user_wallet') {
            
            if ($wallet_amount < $subTotalAmountInINR) {
                $resp['success'] = false;
                $resp['message'] = "Insufficient wallet balance.";
                return response()->json($resp);
            }
            $order_number = $this->random_strings(8);

            $order_id = $this->createOrder('wallet', $request->sub_total, 'paid', $request->coupon_id, $request->coupon_discount, $subTotalAmountInINR, $request->shippingcharge, $request->billing_id, $request->shipping_id, $request->cartItems);
            
            $resp['success'] = true;
            $resp['url'] = route('order.success', ['order_id' => encrypt($order_id)]);
            $resp['message'] = "Success";
            return response()->json($resp);
        }
    }

    private function callApi($url, $postFields = [], $type = 'razorpay')
    {       
        // Razorpay or paypal credentials (put your actual keys here or load from env)
        if ($type == 'razorpay') {
            $key = env('RAZORPAY_MODE','live');
            if ($key == 'live') {
                $key = env('RAZORPAY_LIVE_KEY');
                $secret = env('RAZORPAY_LIVE_SECRET');
            } else {
                $key = env('RAZORPAY_TEST_KEY');
                $secret = env('RAZORPAY_TEST_SECRET');
            }
        } else {
            return ['status'=>'error','message'=>'Invalid typ. Accept only razorpay.'];
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);        
        if (!empty($postFields)) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postFields));
        }

        // Razorpay authentication
        if ($type == 'razorpay') {
            curl_setopt($ch, CURLOPT_USERPWD, $key . ":" . $secret);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            //throw new \Exception('cURL Error: ' . curl_error($ch));
            return ['status'=>'error','message'=>'cURL Error: ' . curl_error($ch)];
        }
        curl_close($ch);
        $respArr = json_decode($response, true);

        return ['status'=>'success','data'=>$respArr];
    } 

    public function checkout_callback(Request $request)
    {
        $razorpayOrderId = $request->razorpay_order_id;

        // Call Razorpay to get all payments for this order
        $paymentsResponse = $this->callApi(
            "https://api.razorpay.com/v1/orders/{$razorpayOrderId}/payments",
            [],
            'razorpay'
        );

        Log::info('Payment Response');
        Log::info($paymentsResponse);

        $latestPayment = $paymentsResponse['data']['items'][0];
        if ($latestPayment['status'] === 'authorized' && !$latestPayment['captured']) {
            $$paymentsResponse = $this->callApi(
                "https://api.razorpay.com/v1/payments/{$latestPayment['id']}/capture",
                [
                    'amount' => $latestPayment['amount'],
                    'currency' => $latestPayment['currency']
                ],
                'razorpay',
                'POST'
            );
        }

        if (!empty($paymentsResponse['data']['items'])) {
            // Filter only successful payments
            $successfulPayments = array_filter($paymentsResponse['data']['items'], function ($payment) {
                return $payment['status'] === 'captured' && $payment['captured'] === true;
            });
            // Get the latest successful payment
            $latestPayment = null;
            if (!empty($successfulPayments)) {
                usort($successfulPayments, function ($a, $b) {
                    return $b['created_at'] <=> $a['created_at'];
                });
                $latestPayment = $successfulPayments[0];
            }

            if ($latestPayment) {
                $wAmount = $latestPayment['notes']['wallet_amount'] ?? 0;
                $payAmount = $latestPayment['amount'] / 100;
                $totalAmt = $payAmount + $wAmount;
                // Create the order in Laravel
                $order_id = $this->createOrder(
                    'razorpay',
                    $totalAmt,
                    'paid',
                    $latestPayment['notes']['coupon_id'] ?? null,
                    $latestPayment['notes']['coupon_discount'] ?? 0,
                    $wAmount,
                    $latestPayment['notes']['shippingcharge'] ?? 0,
                    $latestPayment['notes']['billing_id'] ?? null,
                    $latestPayment['notes']['shipping_id'] ?? null,
                    session()->get('cart_items')
                );


                // Save payment ID
                Order::find($order_id)->update([
                    'razorpay_payment_id' => $latestPayment['id'],
                    'payment_status'      => 'paid',
                ]);

                session()->forget('cart_items');

                return redirect()->route('order.success', ['order_id' => encrypt($order_id)]);
            }
        }

        return redirect()->back();
    }
    
    // public function checkout_callback(Request $request)
    // {
    //     $razorpayOrderId = !empty($request?->razorpay_order_id) ? $request->razorpay_order_id : '';        
    //     if (empty($razorpayOrderId)) {
    //         Session::flash('error', 'Invalid Request from Razorpay.');
    //         return redirect()->route('checkout.index')->with('error', 'Invalid Request from Razorpay.');
    //     }

    //     // Call Razorpay to get all payments for this order
    //     $paymentsResponse = $this->callApi(
    //         "https://api.razorpay.com/v1/orders/{$razorpayOrderId}/payments",
    //         [],
    //         'razorpay'
    //     );
    //     //prx($paymentsResponse);
    //     $latestPayment = !empty($paymentsResponse['data']['items'][0]) ?  $paymentsResponse['data']['items'][0] : [];
    //     if (!empty($latestPayment['status']) && $latestPayment['status'] === 'authorized' && !$latestPayment['captured']) {
    //         $$paymentsResponse = $this->callApi(
    //             "https://api.razorpay.com/v1/payments/{$latestPayment['id']}/capture",
    //             [
    //                 'amount' => $latestPayment['amount'],
    //                 'currency' => $latestPayment['currency']
    //             ],
    //             'razorpay',
    //             'POST'
    //         );
    //     }

    //     if (!empty($paymentsResponse['data']['items'])) {
    //         // Filter only successful payments
    //         $successfulPayments = array_filter($paymentsResponse['data']['items'], function ($payment) {
    //             return $payment['status'] === 'captured' && $payment['captured'] === true;
    //         });
    //         // Get the latest successful payment
    //         $latestPayment = null;
    //         if (!empty($successfulPayments)) {
    //             usort($successfulPayments, function ($a, $b) {
    //                 return $b['created_at'] <=> $a['created_at'];
    //             });
    //             $latestPayment = $successfulPayments[0];
    //         }

    //         if ($latestPayment) {
    //             $payment_method = $latestPayment['notes']['payment_method'] ?? 'razorpay';
    //             if($payment_method == 'razorpay_with_wallet'){
    //                 $wAmount = auth()?->guard('customer')?->user()?->wallet_avl_balance ?? 0;
    //             } else {
    //                 $wAmount = 0;
    //             }

    //             //$wAmount = $latestPayment['notes']['wallet_amount'] ?? 0;
    //             $payAmount = $latestPayment['amount'] / 100;
    //             $totalAmt = $payAmount + $wAmount;
    //             // Create the order in Laravel
    //             $order_id = $this->createOrder(
    //                 $payment_method,
    //                 $totalAmt,
    //                 'paid',
    //                 $latestPayment['notes']['coupon_id'] ?? null,
    //                 $latestPayment['notes']['coupon_discount'] ?? 0,
    //                 $wAmount,
    //                 $latestPayment['notes']['shippingcharge'] ?? 0,
    //                 $latestPayment['notes']['billing_id'] ?? null,
    //                 $latestPayment['notes']['shipping_id'] ?? null,
    //                 session()->get('cart_items'),
    //                 $latestPayment['id']
    //             );


    //             // Save payment ID
    //             Order::find($order_id)->update([
    //                 'razorpay_payment_id' => $latestPayment['id'],
    //                 'payment_status'      => 'paid',
    //             ]);

    //             session()->forget('cart_items');

    //             return redirect()->route('order.success', ['order_id' => encrypt($order_id)]);
    //         }
    //     }

    //     return redirect()->back();
    // }

    private function random_strings($length = 8)
    {
        return substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);
    }

    public function createOrder($payment_method, $amount, $order_status, $coupon_id, $coupon_discount, $wallet_amount = 0, $shippingcharge, $billingId, $shippingId, $checkout_data, $transaction_id = null)
    {

        //     DB::beginTransaction();
        //   try {

        $debitFromWallet = 0;
        $orderUser = Auth::user();
        if (! $orderUser) {
            $orderUser = User::find(session('guest_order_user_id'));
        }
        abort_unless($orderUser, 401, 'Customer details are missing. Please restart checkout.');

        $user_id = $orderUser->id;
        $customerName = $orderUser->name ?? 'Customer';
        $customerEmail = $orderUser->email ?? 'Customer';

        $shipping_id = $billing_id = null;
        $shippingItems = [];
        $total_discount = 0;

        $billAddress = '';
        if (isset($billingId)) {
            $billing_id = $billingId;
            $billAddress = UserAddress::getShippingAddress('billing', $billing_id);
        } elseif (! Auth::check() && session()->has('guest_checkout_addresses.billing')) {
            $billingAddress = $this->createGuestOrderAddress(
                $orderUser,
                'billing',
                session('guest_checkout_addresses.billing')
            );
            $billing_id = $billingAddress->id;
            $billAddress = UserAddress::getShippingAddress('billing', $billing_id);
        }

        $shipAddress = '';
        if (isset($shippingId)) {
            $shipping_id = $shippingId;
            $shipAddress = UserAddress::getShippingAddress('shipping', $shipping_id);
        } elseif (! Auth::check() && session()->has('guest_checkout_addresses.shipping')) {
            $shippingAddress = $this->createGuestOrderAddress(
                $orderUser,
                'shipping',
                session('guest_checkout_addresses.shipping')
            );
            $shipping_id = $shippingAddress->id;
            $shipAddress = UserAddress::getShippingAddress('shipping', $shipping_id);
        }

        $taxPrice = 0;
        foreach ($checkout_data as $item) {
            $taxPrice += $item['tax_price'];
        }

        $order = new Order;

        $discount = 0;

        $coupon = Coupon::find($coupon_id);
        $couponCategoryId = 0;
        $couponSubCategoryIds = null;

        if (!empty($coupon)) {
            $couponCategoryId = $coupon->category_id ?? 0; // 0 for all
            $couponSubCategoryIds = !empty($coupon->sub_categories) ? array_filter(json_decode($coupon->sub_categories, true)) : null;
            $couponChildCategoryIds = !empty($coupon->child_category) ? array_filter(json_decode($coupon->child_category, true)) : null;
            $order->coupon_name = $coupon->coupon_code;
            $order->coupon_discount = round($coupon_discount, 2);
            $discount  = round($coupon_discount, 2);
        }

        // $order->order_number = $this->random_strings(8);
        $order->order_number = generateOrderNumber();
        $ordernumber = $order->order_number;
        $order->user_id = $user_id;
        $order->transaction_id = !empty($transaction_id)?$transaction_id:null;
        $order->billing_address_id = $billing_id;
        $order->shipping_address_id = $shipping_id;
        $order->billing_address = json_encode($billAddress);
        $order->shipping_address = json_encode($shipAddress);
        $order->shippingcharge = round($shippingcharge, 2);
        //$order->sub_total = floor($amount + $discount - ($taxPrice + $coupon_discount)); 
        $order->sub_total = round($amount + $discount, 2);

        $order->total = round($amount, 2);
        $order->payment_method = $payment_method;
        $order->payment_status = $order_status;
       //$order->currency_code = (string) getUserCurrency('currency');

        /**
         * We need to save amount_inr, multiplier, currency_rate and country_code.
        */
        //$currencyData = getUserCurrency('all');
        $currencyData = Config::get('data_from_ip', []);

        $order->currency_symbol = $currencyData['currency_symbol'] ?? '₹';
        $order->currency_code = $currencyData['currency'] ?? 'INR';
        $order->country_code = $currencyData['country'] ?? 'IN';
        $order->country_name = $currencyData['country_name'] ?? 'India';   
        $order->currency_rate = !empty($currencyData['currency_amount']) ? $currencyData['currency_amount'] : 1;
        $order->amount_inr = round($amount / ($currencyData['currency_amount'] ?? 1), 2);
        $order->multiplier = !empty($currencyData['currency_multiplier']) ? $currencyData['currency_multiplier'] : 1;
        


        $order->save();
        $this->mailService->orderAccepted($order, $checkout_data, $orderUser);
        $order_id = $order->id;
        if (!empty($coupon)) {
            CouponUse::create([
                'user_id' => $user_id,
                'coupon_id' => $coupon_id,
                'order_id' => $order->id,
            ]);
            if ($coupon->available_coupons) {
                $coupon->decrement('available_coupons');
                $coupon->save();
            }
        }

        $productIds = collect($checkout_data ?? [])->pluck('productId')?->toArray();
        $productQty = collect($checkout_data ?? [])->pluck('quantity', 'productId')?->toArray();

        if (!empty($productIds)) {
            $allProducts = Product::query()
                ->whereIn('id', $productIds)
                ->select('id', 'main_category_id', 'main_sub_category_id')->get()
                ->map(function ($product) {
                    return $product->only(['id', 'main_category_id', 'main_sub_category_id']);
                })->keyBy('id')->toArray();
        } else {
            $allProducts = [];
        }

        // check eligibile items quantity for coupon/discount
        $couponAppliedQty = 0;
        foreach ($checkout_data as $item) {
            $applyDiscount = false;
            $productCategoryId = $allProducts[$item['productId']]['main_category_id'] ?? 0;
            $productSubCategoryId = $allProducts[$item['productId']]['main_sub_category_id'] ?? 0;
            $productChildCategoryId = $allProducts[$item['productId']]['main_child_category_id'] ?? 0;
            if ($couponCategoryId == 0) {
                $applyDiscount = true;
            } elseif ($productCategoryId == $couponCategoryId) {
                if (empty($couponSubCategoryIds)) {
                    $applyDiscount = true;
                } elseif (in_array($productSubCategoryId, $couponSubCategoryIds)) {
                    if(empty($couponChildCategoryIds)){
                        $applyDiscount = true;
                    } elseif (in_array($productChildCategoryId, $couponChildCategoryIds)){
                        $applyDiscount = true;
                    }
                }
            }
            if ($applyDiscount) {
                $couponAppliedQty += $productQty[$item['productId']] ?? 0;
            }
        }

        foreach ($checkout_data as $item) {

            $applyDiscount = false;
            $productCategoryId = $allProducts[$item['productId']]['main_category_id'] ?? 0;
            $productSubCategoryId = $allProducts[$item['productId']]['main_sub_category_id'] ?? 0;
            if ($couponCategoryId == 0) {
                $applyDiscount = true;
            } elseif ($productCategoryId == $couponCategoryId) {
                if (empty($couponSubCategoryIds)) {
                    $applyDiscount = true;
                } elseif (in_array($productSubCategoryId, $couponSubCategoryIds)) {
                    if(empty($couponChildCategoryIds)){
                        $applyDiscount = true;
                    } elseif (in_array($productChildCategoryId, $couponChildCategoryIds)){
                        $applyDiscount = true;
                    }
                }
            }
            $discountAmt = ($applyDiscount && $couponAppliedQty) ? round($coupon_discount / $couponAppliedQty, 2) : 0;
            $total_discount = $discountAmt * $item['quantity'];

            $order_items = new OrderItem;
            $order_items->order_id = $order_id;
            $order_items->product_id = $item['productId'];
            $order_items->qty = $item['quantity'];
            $order_items->mrp = $item['price'];
            $order_items->selling_price = $item['sellingPrice'];
            $order_items->discount_amount = $total_discount;
            $order_items->tax_amount = $item['tax_price'];
            $order_items->tax_option = $item['tax_option'];
            
            if($item['tax_option'] =='exclusive'){
                $order_items->sub_total = (($item['quantity'] * $item['sellingPrice']) + $item['tax_price'] - $total_discount);
                 $order_items->total = (($item['quantity'] * $item['sellingPrice']) + $item['tax_price'] - $total_discount);
            }
            else if($item['tax_option'] =='inclusive'){
                $order_items->sub_total = (($item['quantity'] * $item['sellingPrice']) - $total_discount);
                $order_items->total = (($item['quantity'] * $item['sellingPrice']) - $total_discount);
            }
            
           
            $order_items->combination = json_encode($item['selectedVariants'] ?? []);
            $order_items->order_status_id = 1; // Pending
            
            
            /**
             * We need to save amount_inr, multiplier, currency_rate and country_code.
            */
            //$currencyData = getUserCurrency('all');
            //$currencyData = getCurrencyByIP();

            $currencyData = Config::get('data_from_ip', []);

            $order_items->currency_code = $currencyData['currency'] ?? 'INR';
            $order_items->country_code = $currencyData['country'] ?? 'IN';
            $order_items->currency_rate = !empty($currencyData['currency_amount']) ? $currencyData['currency_amount'] : 1;
            $order_items->amount_inr = round($order_items->total / ($currencyData['currency_amount'] ?? 1), 2);
            $order_items->multiplier = !empty($currencyData['currency_multiplier']) ? $currencyData['currency_multiplier'] : 1;
            
            
            $order_items->save();

            if(!empty($item['tax_id'])) {
                $order_items_tax = new OrderItemTax;
                // $order_items_tax->order_item_id = $order_id;
                $order_items_tax->order_item_id = $order_items->id;
                $order_items_tax->category_tax_id = $item['tax_id'];
                $order_items_tax->tax_val = $item['tax_rate'];
                $order_items_tax->tax_price = $item['tax_price'];
                $order_items_tax->save();
            }

            $orderStatusHistory = new OrderStatusHistory();
            $orderStatusHistory->user_id = $user_id;
            $orderStatusHistory->order_id = $order_id;
            $orderStatusHistory->order_status_id = 2;
            $orderStatusHistory->order_item_id = $order_items->id;
            $orderStatusHistory->order_status = 'pending';
            $orderStatusHistory->save();

            $productids = $order_items->product_id;
            $combinationId = (int) ($item['variantCombinationId'] ?? 0);
            $productcomb = $combinationId
                ? ProductVariantCombination::where('product_id', $productids)->find($combinationId)
                : null;
            if ($productcomb) {
                $productcomb->decrement('qty', $order_items->qty);
                $order_items->product_variant_combination_id = $productcomb->id;
                $order_items->save();
            }
            $product = Product::where('id', $productids)->first();
            $product->qty = $product->qty - $order_items->qty;
            $product->save();
        }
        $allowedWalletMethods = ['razorpay_with_wallet', 'paypal_with_wallet', 'user_wallet', 'wallet'];

        if ($wallet_amount > 0 && in_array($payment_method, $allowedWalletMethods)) {
            $walletHistory = new WalletHistory();
            $walletHistory->user_id = $user_id;
            $walletHistory->order_id = $order_id;
            $walletHistory->amount = $wallet_amount;
            $walletHistory->type = 'debit';
            $walletHistory->transaction_id = $ordernumber;
            $walletHistory->save();

            $userwallet = User::where('id', $user_id)->first();
            $userwallet->wallet_avl_balance = $userwallet->wallet_avl_balance - $wallet_amount;
            $userwallet->save();
        }

        // Notification bell
        $orderNotifications = new OrderNotifications();
        $orderNotifications->user_id = '1';
        $orderNotifications->order_id = $order_id;
        $orderNotifications->title = 'New Order Created';
        $orderNotifications->message = 'A new order has been placed with Order ID: ' . $order_id;
        $orderNotifications->save();

        Cart::where('user_id', $user_id)->delete();
        $browserId = request()->cookie('browser_id');
        if (! Auth::check() && $browserId) {
            Cart::whereNull('user_id')
                ->where('browser_id', $browserId)
                ->delete();
        }
        session()->forget(['guest_order_user_id', 'guest_checkout_addresses']);

        //Generating Invoice
        //$invoicePath = $this->generateInvoiceAmit($checkout_data, $order_id);

        //Order::where('id', $order_id)->update(['invoice_path' => $invoicePath]);

        $orderDetails = '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse:collapse;">
                            <tr>
                                <th>Product Image</th>
                                <th>Product Name</th>
                                <th>Qty</th>
                                <th>Total Price</th>
                                <th>Combination</th>
                            </tr>';

        foreach ($checkout_data as $item) {
            $applyDiscount = false;
            $productCategoryId = $allProducts[$item['productId']]['main_category_id'] ?? 0;
            $productSubCategoryId = $allProducts[$item['productId']]['main_sub_category_id'] ?? 0;
            if ($couponCategoryId == 0) {
                $applyDiscount = true;
            } elseif ($productCategoryId == $couponCategoryId) {
                if (empty($couponSubCategoryIds)) {
                    $applyDiscount = true;
                } elseif (in_array($productSubCategoryId, $couponSubCategoryIds)) {
                    $applyDiscount = true;
                }
            }
            $discountAmt = ($applyDiscount && $couponAppliedQty) ? round($coupon_discount / $couponAppliedQty, 2) : 0;
            $total_discount = $discountAmt * $item['quantity'];
            $variants = [];
            foreach ($item['selectedVariants'] as $key => $val) {
                $variants[] = ucfirst($key) . ': ' . $val;
            }
            $product = Product::with('frontProductImage')->where('id', $item['productId'])->first();
            $frontProductImage = $product->frontProductImage->first();

            $product_fron_image_url =$frontProductImage->graphic;

            $orderDetails .= '<tr>
                                <td><img src="' . asset('uploads/products/' . $product_fron_image_url) . '" width="90" alt="' . $product->name . '"></td>
                                <td>' . $product->name . '</td>
                                <td>' . $item['quantity'] . '</td>
                                <td>' . (($item['quantity'] * $item['sellingPrice']) - $total_discount) . '</td>
                               <td>' . implode(', ', $variants) . '</td>
                            </tr>';
        }
        $orderDetails .= '</table>';

        /**Send Email to customer */
        // Auth::user()->notify(new orderSuccessEmail($order_id, $orderDetails));
        

        /**Send Email to admin */

        $adminEmail = config('Site.order_receive_email');
        // Notification::route('mail', $adminEmail)->notify(new orderSuccessEmail($order_id, $orderDetails, 'Admin'));


        /*
        // 3. Placeholder Data
        $data = [
            'CUSTOMER_NAME' => $customerName,
            'ORDER_ID'      => $ordernumber,
            'ORDER_DETAILS' => $orderDetails,
        ];

        // 4. Get Processed Template
        //$template = EmailHelper::getProcessedTemplate('order-success', $data);

        // 5. Send Email
        //Mail::to($customerEmail)->send(new orderSuccessEmail($template['subject'], $template['body']));
        */
        return $order_id;
        // } catch (\Exception $e) {
        //     DB::rollback();
        //     return response()->json(['error' => $e->getMessage()], 500); // Return error response
        // }
    }
    

     /**
     * Handle paypal success payment
     */
    public function paymentSuccess(Request $request)
    {
        $token = $request->token ?? null;
        $payment = (!empty($token)) ? $this->paypalService->getOrder($token) : [];
        if(!empty($payment['status'])){
            if(strtoupper($payment['status']) == 'APPROVED'){
                $result = $this->paypalService->captureOrder($token);
                if(!empty($result['status']) && strtoupper($result['status']) == 'COMPLETED') {
                    $captureData = !empty($result['purchase_units'][0]['payments']['captures'][0])?$result['purchase_units'][0]['payments']['captures'][0]:[];
                    $captureDataId = $captureData['id'] ?? null;

                    $cart_items = session('cart_items');
                    $requestData = (object) session('paypal_request');
                    if(empty($requestData) || empty($cart_items)){
                        return redirect()->route('front-product.checkoutBag')->with('error', 'Your session has expired. Please try again.');
                    }
                    $payment_method = $requestData->payment_mode ?? 'paypal';
                    if($payment_method == 'paypal_with_wallet'){
                        $wallet_amount = auth()?->guard('customer')?->user()?->wallet_avl_balance ?? 0;
                    } else {
                        $wallet_amount = 0;
                    }
                    $order_id = $this->createOrder(
                        $payment_method,
                        $requestData->sub_total,
                        'paid', 
                        $requestData->coupon_id, 
                        $requestData->coupon_discount, 
                        $wallet_amount, 
                        $requestData->shippingcharge, 
                        $requestData->billing_id, 
                        $requestData->shipping_id, 
                        $cart_items,
                        $captureDataId
                    );
                    session()->forget('cart_items');
                    session()->forget('paypal_request');                    
                    return redirect()->route('order.success', ['order_id' => encrypt($order_id)]);
                }                
            }
            else if(strtoupper($payment['status']) == 'COMPLETED'){
                $captureData = !empty($payment['purchase_units'][0]['payments']['captures'][0])?$payment['purchase_units'][0]['payments']['captures'][0]:[];
                $captureDataId = $captureData['id'] ?? null;
                $order = Order::where('transaction_id', $captureDataId)->first();
                if(!empty($order)){
                    return redirect()->route('order.success', ['order_id' => encrypt($order->id)]);
                } else {
                    return redirect()->route('checkout.index')->with('error', 'Order not found for this payment.');
                }
            } else{
                return redirect()->route('checkout.index')->with('error', 'Payment not approved.');                
            }
        }        
    }

    /**
     * Handle cancelled payment
     */
    public function paymentCancel(Request $request)
    {
        return redirect()->route('checkout.index')->with('error', 'Payment was cancelled.');
    }


    public function getShippingData(Request $request)
    {
        $addressId = $request->shippingId;
        $totalAmountcart = $request->totalAmount;

        $address = UserAddress::getShippingAddress('shipping', $addressId);
        $pincode = $address['shipping_pincode'];

        $productIds = array_column($request->productData, 'productId');
        $product = Product::whereIn('id', $productIds)->select('weight', 'weight_type')->get();
        $totalWeight = 0;
        foreach ($product as $products) {
            $weight = $products->weight;
            if ($products->weight_type == 'kg') {
                $weight = $products->weight * 1000;
            }
            $totalWeight += $weight;
        }
        $productweight = $totalWeight ?? 250;
        $shippingPrice =  getShippingCharge($pincode, $productweight, $totalAmountcart);
        return response()->json([
            'success' => true,
            'message' => 'Shipping Price fetched successfully.',
            'shippingPrice' => $shippingPrice,
            'data' => [
                $pincode,
                $productweight,
                $totalAmountcart
            ]
        ]);
    }

    public function saveShipping(Request $request)
    {
        $data = $request->validate([
            'shipping_id' => 'nullable|integer',
            'shipping_name' => 'required',
            'shipping_email' => 'nullable|email',
            'shipping_phone_number' => 'required',
            'shipping_country_id' => 'required',
            'shipping_state_id' => 'required',
            'shipping_city_id' => 'required',
            'shipping_postal_code' => 'required',
            'shipping_address' => 'required',
            'shipping_address_type' => 'required',
            'shipping_landmark' => 'nullable',
        ]);

        $address = UserAddress::updateOrCreate(
            [
                'id' => $request->shipping_id
            ],
            [
                'user_id' => auth()->id(),
                'name' => $data['shipping_name'],
                'type' => 'shipping',
                'email' => $data['shipping_email'],
                'phone_number' => $data['shipping_phone_number'],
                'country_id' => $data['shipping_country_id'],
                'state_id' => $data['shipping_state_id'],
                'city_id' => $data['shipping_city_id'],
                'postal_code' => $data['shipping_postal_code'],
                'address' => $data['shipping_address'],
                'address_type' => $data['shipping_address_type'],
                'landmark' => $data['shipping_landmark'],
            ]
        );

        return response()->json([
            'status' => true,
            'address' => $address
        ]);
    }

    /* ---------------- BILLING ---------------- */

    public function saveBilling(Request $request)
    {
        $data = $request->validate([
            'billing_id' => 'nullable|integer',
            'billing_name' => 'required',
            'billing_email' => 'nullable|email',
            'billing_phone_number' => 'required',
            'billing_country_id' => 'required',
            'billing_state_id' => 'required',
            'billing_city_id' => 'required',
            'billing_postal_code' => 'required',
            'billing_address' => 'required',
            'billing_address_type' => 'required',
            'billing_landmark' => 'nullable',
        ]);

        $address = UserAddress::updateOrCreate(
            [
                'id' => $request->billing_id
            ],
            [
                'user_id' => auth()->id(),
                'type' => 'billing',
                'name' => $data['billing_name'],
                'email' => $data['billing_email'],
                'phone_number' => $data['billing_phone_number'],
                'country_id' => $data['billing_country_id'],
                'state_id' => $data['billing_state_id'],
                'city_id' => $data['billing_city_id'],
                'postal_code' => $data['billing_postal_code'],
                'address' => $data['billing_address'],
                'address_type' => $data['billing_address_type'],
                'landmark' => $data['billing_landmark'],
            ]
        );

        return response()->json([
            'status' => true,
            'address' => $address
        ]);
    }
    
    public function orderCancelled(Request $request){
        
        $request->validate([
            'orderId' => 'required|integer|exists:orders,id',
        ]);

        $orderStatusArray = ['Shipped','out-for-delivery','in-transit','Delivered']; 
        $order = OrderItem::with('order')->where('order_id', $request->orderId)->firstOrFail();
        if(in_array($order->order->status,$orderStatusArray)){
            return response()->json([
                'status'=>true, 
                'message'=>'Your Order is in '.$order->status.' So You can not cancel this order Now' 
            ]); 
        }
        else{
            if($order->order->payment_method == "cod" && $order->order->payment_status == "unpaid"){
                Order::where('id',$request->orderId)->update([
                    'status'=>'cancelled'
                ]); 

                OrderItem::where('order_id',$request->orderId)->update([
                    'status'=>'cancelled'
                ]); 
                $userData = User::where('id',$order->order->user_id)->first(); 
                $orderData = OrderItem::with('order')->where('order_id', $request->orderId)->get();
                info("----userData-----",["UserData:",$userData, "orderData:",$orderData]); 
                $this->mailService->orderCancelled($userData,$orderData); 
                return response()->json([
                    'status'=>true,
                    'message'=>"Your Order is successfully Cancelled"
                ]);
            }
            else{
                if(($order->order->payment_method == "wallet" || $order->order->payment_method == "razorpay") && $order->order->payment_status == "paid"){

                    $userData = User::where('id',$order->order->user_id)->first();
                    $newAmount = $order->order->total + $userData->wallet_avl_balance; 
                    
                    User::where('id',$userData->id)->update([
                        'wallet_avl_balance'=>$newAmount
                    ]);
                     $orderData = OrderItem::with('order')->where('order_id', $request->orderId)->get();
                    $this->mailService->orderCancelled($userData,$orderData);
                    
                    $history = new WalletHistory ; 
                    $history->user_id = $userData->id; 
                    $history->order_id = $order->order->id; 
                    $history->amount = $order->total;  
                    $history->gst_amount = 0.00 ; 
                    $history->type = "credit"; 
                    $history->transaction_id = null; 
                    $history->save(); 

                    DB::Transaction(function() use ($order){
                        Order::where('id',$order->order->id)->update([
                            'status'=>'cancelled'
                        ]); 

                        OrderItem::where('order_id',$order->order->id)->update([
                            'status'=>'cancelled'
                        ]);
                    });
                }
                
            }
        }
    }

}
