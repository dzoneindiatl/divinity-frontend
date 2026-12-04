<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\Slider;
use App\Models\Blog;
use App\Models\Category;
use App\Models\CategoryTax;
use App\Models\City;
use App\Models\ContactUser;
use App\Models\Currency;
use App\Models\Faq;
use App\Models\FooterSubcategory;
use App\Models\InstagramSliders;
use App\Models\NewsletterSubscription;
use App\Models\Product;
use App\Models\ProductGraphics;
use App\Models\ProductVariant;
use App\Models\ProductVariantValue;
use App\Models\ProductVariantCombination;
use App\Models\State;
use App\Models\Testimonial;
use App\Models\Variant;
use App\Models\Wishlist;
use App\Models\ProductSpecificationValues;
use Auth;
use Config;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Index function for home page
     *
     * @return void
     */
    public function index()
    {   
        $banners = Slider::where(['is_active' => 1, 'is_deleted' => 0])->orderBy('id', 'desc')->get();
        // $instagramSliders = InstagramSliders::where('is_active', 1)->where('is_deleted', 0)->get();
        $testimonials = Testimonial::where(['is_active' => 1])->get();
        // $bestproduct = Product::with(['frontProductImage', 'firstProductImage'])->where('is_featured', 1)->active()->limit(10)->get();
        // $bestSellerproduct = Product::with(['frontProductImage', 'firstProductImage'])->where('best_seller', 1)->active()->limit(10)->get();

        $idolSubCategory = Category::where(['parent_id' => 67, 'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'desc')->limit(50)->get(); // Idol category subcategories
        $collectionCategory = Category::where(['category_type_id' => 1,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'desc')->get(); // collection Sub category

        $gifftingCategory = Category::where(['parent_id' => 33,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->limit(2)->orderBy('category_order', 'desc')->get(); // gifting sub category
		$gifftingCategory2 = Category::where(['parent_id' => 33,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->skip(2)->limit(1)->orderBy('category_order', 'desc')->get(); // gifting sub category
        $gifftingCategory3 = Category::where(['parent_id' => 33,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->skip(3)->limit(2)->orderBy('category_order', 'desc')->get(); // gifting sub category
		$gifftingCategory4 = Category::where(['parent_id' => 33,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->skip(5)->limit(1)->orderBy('category_order', 'desc')->get(); // gifting sub category

        $shopbyCategory = Category::where(['parent_id' => NULL,'category_type_id'=>2,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'ASC')->limit(6)->get(); // Shop BY category
        $jewellerySubCategory = Category::where(['parent_id' => 135,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'desc')->limit(4)->get(); 
        $divinityLuxeArticleProduct = Product::with(['frontProductImage', 'backProductImage'])->where('best_seller', 1)->active()->limit(16)->get();
        $shopByPurposeCategory = Category::where(['parent_id' => NULL,'shop_by_purpose' => 1,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'ASC')->limit(6)->get(); // New
        //  Launch
        $expolreByCategory = Category::where(['explore_by_category' => 1,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'ASC')->limit(6)->get();
        // explore_by_category
        // jewellery sub category for Crafted in Every Tone section
        // $collectionCategory = Category::where(['category_type_id' => 1,'show_on_home' => 1, 'is_active' => 1, 'is_deleted' => 0])->orderBy('category_order', 'desc')->get();

        $blogs = Blog::where('is_active', 1)->where('show_home', 1)->get();

        // $bannerImageUrl = Config::get('constant.BANNER_IMAGE_URL');
        // $instaImageUrl = Config::get('constant.INSTAGRAM_SLIDERS_IMAGE_URL');

        $isWishlisted = [];
        if (Auth::check()) {
            $user = Auth::user();
            $isWishlisted = Wishlist::where('user_id', $user->id)->pluck('product_id')->toArray();
        }
            // , 'bestproduct', 'bestSellerproduct','bannerImageUrl', 'instaImageUrl'
        return view('home.index', compact('idolSubCategory','banners', 'isWishlisted', 'testimonials', 'blogs', 'collectionCategory','gifftingCategory','gifftingCategory2','gifftingCategory3','gifftingCategory4', 'shopbyCategory','jewellerySubCategory', 'divinityLuxeArticleProduct','shopByPurposeCategory','expolreByCategory'));
    }

    /**
     * Dynamic FAQ Pages
     *
     * @return void
     */
    public function dynamicfaqPages(Request $request)
    {
        $faqs = Faq::where('is_active', '1')->orderBy('id', 'asc')->get();

        return view('home.faq', compact('faqs'));
    }

    /**
     * dynamicPages function
     *
     * @param [type] $slug
     * @return void
     */
    public function dynamicPages(Request $request, $slug)
    {
        $page = FooterSubcategory::where('slug', $slug)->firstOrFail();
        if ($page->type === 'url' && ! empty($page->url)) {
            if (! str_starts_with($page->url, 'http://') && ! str_starts_with($page->url, 'https://')) {
                $page->url = 'http://'.$page->url;
            }

            return redirect()->away($page->url);
        }

        return view('pages.index', compact('page'));
    }

    /**
     * Contact Page
     *
     * @return void
     */
    public function contact()
    {
        return view('home.contact');
    }

    /* *
     * User Contact Submission
     *
     * @return void
     */
    public function saveContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'mobile_number' => 'string|max:20|required',
            'email' => 'email|max:255|required',
            'message' => 'required|string',
        ]);

        ContactUser::create($validated);

        return redirect()->back()->with('success', 'Thank you for contacting us, We will contact you as soon as possible.');
    }

    /**
     * newsletterSubscribe function
     *
     * @return void
     */
    public function newsletterSubscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletter_subscriptions,email',
        ],
        [
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already subscribed to our newsletter.',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $mobile = '';
        if(!empty($request->mobile)){
            $mobile = $request->mobile;
        }
        NewsletterSubscription::create([
            'email' => $request->email,
            'mobile' => $mobile,
            'subscribed_at' => now(),
            'status' => 'subscribed',
            'source' => 'website',
            'user_id' => auth()?->id() ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you for subscribing!',
        ]);
        // return redirect()->back()->with('success', 'Thank you for subscribing!!!, We will sent you updates.');
    }

    /**
     * productListing function
     *
     * @param [type] $parent
     * @param [type] $child
     * @param [type] $subchild
     * @return void
     */
    public function productListing(Request $request, $parent, $child = null, $subchild = null)
    {
        $wishlistData = [];
        $showingCategoryName = '';
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        $category = Category::active()->where('slug', $parent)->first();
        $subCategory = $child ? Category::where('slug', $child)->first() : null;
        $childCategory = $subchild ? Category::where('slug', $subchild)->first() : null;
        

        $attributes = Attribute::with('attribute_values')->active()->get();
        $variants = Variant::with('variant_values')->active()->get();

        $query = Product::with(['product_main_images', 'getProductVariantValue'])->active();
        
        if (!empty($request->q)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('sku', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('product_number', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('hsn', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('specification', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('product_details', 'LIKE' , '%'.$request->q.'%')
                    ->orWhere('description', 'LIKE' , '%'.$request->q.'%');
            });
        }

        if ($childCategory) {
            $query->where(function ($q) use ($childCategory) {
                $q->where('main_child_category_id', $childCategory->id)
                    ->orWhere('main_child_category_id', (string) $childCategory->id)
                    ->orWhereJsonContains("child_category_id", $childCategory->id)
                    ->orWhereJsonContains("child_category_id",(string) $childCategory->id)->get();
            });

            $showingCategoryName = $childCategory->name;

        } elseif ($subCategory) {
            $query->where(function ($q) use ($subCategory) {
                $q->where('main_sub_category_id', $subCategory->id)
                    ->orWhere('main_sub_category_id', (string) $subCategory->id)
                    ->orWhereJsonContains("sub_category_id", $subCategory->id)
                    ->orWhereJsonContains("sub_category_id",(string) $subCategory->id)->get();
            });

            $showingCategoryName = $subCategory->name;

        } else {
            if(!empty($category))
            {
                $query->where(function ($q) use ($category) {
                    $q->where('main_category_id', $category->id)
                    ->orWhere('main_category_id', (string) $category->id)
                    ->orWhereJsonContains("category_id", $category->id)
                    ->orWhereJsonContains("category_id", (string) $category->id)->get();
                });

                $showingCategoryName = $category->name;
            }
        }

        if ($minPrice !== null && $maxPrice !== null) {
            $query->where(function ($q) use ($request) {
                [$minPrice, $maxPrice] = [$request->input('min_price'), $request->input('max_price')];
                $q->orWhereBetween('selling_price', [(int) $minPrice, (int) $maxPrice]);
            });
        }

        if (! empty($request->variants)) {
            foreach ($request->variants as $variantId => $variantValues) {
                if (is_array($variantValues) && ! empty($variantValues)) {
                    $query->whereHas('getProductVariantValue', function ($query) use ($variantId, $variantValues) {
                        $query->whereIn('variant_value_id', $variantValues)
                            ->whereHas('variant_value', function ($q) use ($variantId) {
                                $q->where('variant_id', $variantId);
                            });
                    });
                }
            }
        }

        $allRequestAttributes = $request->input('attributes', []);
        if (! empty($allRequestAttributes)) {
            foreach ($allRequestAttributes as $attributeId => $attributeValues) {
                if (is_array($attributeValues) && ! empty($attributeValues)) {
                    $query->whereHas('getProductAttributeValue', function ($subQuery) use ($attributeId, $attributeValues) {
                        $subQuery->whereIn('attribute_value_id', $attributeValues)
                            ->where('attribute_id', $attributeId);
                    });
                }
            }
        }

        // Filter: Price Ranges
        if ($request->has('price_range')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->price_range as $range) {
                    [$min, $max] = explode('-', $range);
                    $q->orWhereBetween('selling_price', [(int) $min, (int) $max]);
                }
            });
        }

        switch ($request->sortBy) {
            case 'a_z':
                $query->orderBy('name', 'asc');
                break;
            case 'z_a':
                $query->orderBy('name', 'desc');
                break;
            case 'low_high':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'high_low':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'best-seller':
                $query->orderBy('best_seller', 'desc');
                break;
            case 'new-arrival':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        // dd($query->toRawSql());
        $products = $query->paginate(12);

        if (Auth::check()) {
            $wishlistData = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        if ($request->ajax()) {
            $selectedCurrency = getUserCurrency('currency');
            $currencySymbol = getUserCurrency('symbol');
            $currencyAmount = getUserCurrency('amount');

            return response()->json([
                'products' => view('products.list', compact('products', 'selectedCurrency', 'currencySymbol', 'currencyAmount', 'variants', 'wishlistData'))->render(),
            ]);
        }

        $prices = Product::active()->selectRaw('MIN(selling_price) AS min_price, MAX(selling_price) AS max_price')->first();

        $currencies = Currency::active()->get();

        return view('products.index', [
            'products' => $products,
            'currencies' => $currencies,
            'selectedCurrency' => getUserCurrency('currency'),
            'currencySymbol' => getUserCurrency('symbol'),
            'currencyAmount' => getUserCurrency('amount'),
            'attributes' => $attributes,
            'category' => $category,
            'subCategory' => $subCategory,
            'childCategory' => $childCategory,
            'variants' => $variants,
            'wishlistData' => $wishlistData,
            'parentSlug' => $parent,
            'childSlug' => $child,
            'subchildSlug' => $subchild,
            'prices' => $prices,
            'showingCategoryName' => $showingCategoryName,
        ]);

    }

    /**
     * productDetails
     */
    public function productDetail(Request $request, $product, $title, $sku)
    {
        $product = Product::active()->where('sku', $sku)->with([
            'reviews.user',
            'productVariants.variant',
            'productVariants.variantValues',
            'ProductVariantCombination',
        ])->first();
        if (! $product) {
            abort(404);
        }

        $product_id = $product->id;
        $reviews = $product->reviews;
        $related_product_ids = $product->related_products;
        $productVarientCom = $product->ProductVariantCombination;
        $initialCombination = $productVarientCom->first(
            fn ($combination) => $product->in_stock && (int) $combination->qty > 0
        ) ?? $productVarientCom->first();
        $initialVariantValueIds = $initialCombination?->variantValueIds() ?? [];

        $related_ids_array = array_filter(explode(',', $related_product_ids));
        $related_products = Product::active()->with('ProductGraphics')->whereIn('id', $related_ids_array)->get();

        $mainCategoryId = $product->main_category_id;
        $otherProducts = Product::active()->with('ProductGraphics')->whereNot('id', $product_id)->where('main_category_id', $mainCategoryId)->get();

        $productvariants = ProductVariant::with([
            'variant:id,name,type',
            'variantValues.variant_value:id,name,color_code',
            'variantValues.first_image' => function ($q) use ($product) {
                $q->where('product_id', $product->id);
            },
        ])
            ->select('id', 'variant_id', 'product_id')
            ->where('product_id', $product->id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'variant_id' => $item->variant_id,
                    'product_id' => $item->product_id,
                    'variant_name' => $item->variant->name ?? null,
                    'variant_type' => $item->variant->type ?? null,
                    'variant_values' => $item->variantValues->map(function ($v) {
                        return [
                            'id' => $v->id,
                            'product_variant_id' => $v->product_variant_id,
                            'is_main' => $v->is_main,
                            'variant_value_id' => $v->variant_value_id,
                            'name' => $v->variant_value->name ?? null,
                            'color_code' => $v->variant_value->color_code ?? null,
                            'image' => $v->first_image?->graphic ?? null,
                        ];
                    })->toArray(),
                ];
            })->toArray();

        $isWishlisteddata = [];

        if (Auth::check()) {
            $user = Auth::user();
            $isWishlisteddata = Wishlist::where('user_id', $user->id)
                ->pluck('product_id')
                ->toArray();

            // Save recently viewed product
            DB::table('recently_viewed')->updateOrInsert(
                [
                    'user_id' => Auth::id() ?? null,
                    'ip_address' => $request->ip(),
                    'product_id' => $product->id,
                ]
            );
        }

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
            ->get()->toArray();

        $product_specifications = ProductSpecificationValues::with('specification')->where('product_id', $product_id)->get(); 
        return view('products.detail', compact(
            'product',
            'productvariants',
            'related_products',
            'otherProducts',
            'productVarientCom',
            'initialCombination',
            'initialVariantValueIds',
            'isWishlisteddata',
            'reviews',
            'categoryTaxes',
            'product_specifications'
        ));

    }

    /**
     * variantCombinationPrices function
     *
     * @return void
     */
    public function variantCombinationPrices(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer'],
                'variant_value_ids' => ['required', 'array', 'min:1'],
                'variant_value_ids.*' => ['required', 'integer', 'distinct'],
            ]);

            $product = Product::active()->findOrFail($validated['product_id']);
            $variantValueIds = array_map('intval', $validated['variant_value_ids']);
            $productVariantIds = ProductVariant::where('product_id', $product->id)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();
            $selectedVariantIds = ProductVariantValue::where('product_id', $product->id)
                ->whereIn('variant_value_id', $variantValueIds)
                ->get(['product_variant_id', 'variant_value_id']);
            $selectedProductVariantIds = $selectedVariantIds->pluck('product_variant_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            if (
                count($variantValueIds) !== count($productVariantIds)
                || $selectedVariantIds->count() !== count($variantValueIds)
                || $selectedProductVariantIds !== $productVariantIds
            ) {
                return response()->json(['error' => 'Select one value for every product option.'], 422);
            }

            $combination = ProductVariantCombination::findForProductAndVariantValues($product->id, $variantValueIds);

            if (! $combination) {
                return response()->json(['error' => 'This option combination is unavailable.'], 404);
            }

            $availableQuantity = $product->in_stock ? max(0, (int) $combination->qty) : 0;
            $price = $combination->price ?? $product->buying_price ?? $product->price;
            $sellingPrice = $combination->selling_price ?? $product->selling_price;
            $discount = $combination->discount ?? $product->discount ?? 0;
            $discountType = $combination->discount_type ?? $product->discount_type;
            $images = ProductGraphics::where('product_id', $product->id)
                ->whereIn('variant_id', $variantValueIds)
                ->orderBy('is_front', 'desc')
                ->get(['graphic', 'graphic_type']);

            $savingAmount = round(
                productDisplayPrice($price)['raw_amount'] - productDisplayPrice($sellingPrice)['raw_amount'],
                2
            );
            $combination->qty = $availableQuantity;
            $combination->price = $price;
            $combination->selling_price = $sellingPrice;
            $combination->discount = $discount;
            $combination->discount_type = $discountType;

            return response()->json([
                'combination' => $combination,
                'discount' => round($discount, 2),
                'variant_combination_id' => $combination->id,
                'variant_value_ids' => $combination->variantValueIds(),
                'price_info' => productDisplayPrice($price),
                'selling_price_info' => productDisplayPrice($sellingPrice),
                'saving_amount' => $savingAmount,
                'saving_amount_info' => productDisplayPrice($savingAmount, true),
                'images' => $images->map(fn ($img) => [
                    'graphic' => asset('uploads/products/'.$img->graphic),
                    'graphic_type' => $img->graphic_type,
                ]),
            ]);

        } catch (\Throwable $e) {
            return response()->json(['error' => 'Something went wrong', 'message' => $e->getMessage()], 500);
        }
    }

    public function getStates($countryId)
    {
        $states = State::where('country_id', $countryId)->get(['id', 'name']);

        return response()->json($states);
    }

    public function getCities($stateId)
    {
        $cities = City::where('state_id', $stateId)->get(['id', 'name']);

        return response()->json($cities);
    }

    public function aboutUs(Request $request)
    {
        return view('home.about_us');
    }

    public function blog(Request $request)
    {
        $blogs = Blog::where('is_active', '1')->orderBy('id', 'desc')->paginate(20);

        return view('home.bloglist', compact('blogs'));
    }

    public function blogDetails(Request $request, $slug)
    {
        $blogs = Blog::where('is_active', '1')->orderBy('id', 'desc')->paginate(6);
        $details = Blog::where('blog_slug', $slug)->firstOrFail();
        $bestproduct = Product::where('best_seller', 1)->where("is_deleted",  0)->where(['best_seller' => true, 'draf' => false])->get();

        return view('home.blog', compact('details', 'bestproduct', 'blogs'));
    }

    public function getCategories(Request $request)
    {
        $isWishlisteddata = [];
        
        $DB = Product::where('is_deleted', 0)
            ->where('is_active', 1)
            ->where('draf', false);
        

        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', config('Reading.records_per_page'));

        $totalResults = (clone $DB)->count();
        $results = $DB->offset($offset)->limit($limit)->get();

        $variants = Variant::where("is_active", 1)->where("is_deleted", 0)->get();
        if (Auth::check()) {
            $isWishlisteddata = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }


        // First page full response
        return view("home.all_products", compact(
            'results',
            'totalResults',
            "variants",
            'limit',
            'isWishlisteddata',
        ));
    }

    public function productSearch(Request $request)
    {
        $query = '';
        if(!empty(trim($request->input('query')))){
            $query = $request->input('query');
        }
        
        $categoryId = '';
        if(!empty($request->input('category_id'))){
            $categoryId = $request->input('category_id');
        }

        $products = Product::query();
        if (!empty($query)) {
            $products->where('name', 'LIKE', "%{$query}%");
        }

        if (!empty($categoryId)) {
            $products->where(function ($q) use ($categoryId) {
                $q->where('main_category_id', $categoryId)
                    ->orWhere('main_sub_category_id', $categoryId)
                    ->orWhere('main_child_category_id', $categoryId);
            });
        }

        if (!empty($query)) {
            $categorys = Category::where('name', 'LIKE', "%{$query}%")
                // ->whereNotNull('parent_id')
                ->where('is_deleted', 0)
                ->where('is_active', 1)
                ->get();
        } else {
            $categorys = Category::whereNull('parent_id')
            ->where('is_deleted', 0)
            ->where('is_active', 1)
            ->get();
        }
        
        $products = $products->take(6)->orderBy('id', 'desc')->get();
      
        $html = view('home.product-search', compact('products', 'categorys', 'query'))->render();
        return response()->json(['html' => $html]);
    }

    public function newlyLaunchProducts(Request $request)
    {
        if(!empty($request->type) && $request->type == 'new')
        {
            $products = Product::with(['frontProductImage', 'backProductImage'])
                ->active()
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();
        }else{
            $products = Product::with(['frontProductImage', 'backProductImage'])->where('is_new_arrivals', 1)->active()->limit(40)->get();
        }

        return response()->json([
            'status' => true,
            'products' => $products
        ]);
    }

    public function priceRange(Request $request ,$pricerange)
    {
        $wishlistData = [];
        if (Auth::check()) {
            $wishlistData = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        $query = Product::with(['product_main_images', 'getProductVariantValue'])->active();
        
        // Filter: Price Ranges
        if ($pricerange) {
            $query->where(function ($q) use ($request) {
                switch ($request->pricerange) {
                case 999:
                    $q->WhereBetween('selling_price', [(int) 0, (int) $request->pricerange]);
                    break;
                case 1999:
                    $q->WhereBetween('selling_price', [(int) 0, (int) $request->pricerange]);
                    break;
                case 4999:
                    $q->WhereBetween('selling_price', [(int) 0, (int) $request->pricerange]);
                    break;
                case 9999:
                    $q->WhereBetween('selling_price', [(int) 0, (int) $request->pricerange]);
                    break;
                case 19999:
                    $q->WhereBetween('selling_price', [(int) 0, (int) $request->pricerange]);
                    break;
                default:
                    break;
                }
            });
        }

        $query->orderBy('selling_price', 'desc');
        $query->orderBy('created_at', 'desc');
        // dd($query->toRawSql());
        $products = $query->paginate(12);
        
        if ($request->ajax()) {
            return response()->json([
                'products' => view('products.list', compact('products','pricerange','wishlistData'))->render(),
            ]);
        }
        return view('products.pricerange', ['products' => $products,'pricerange' => $pricerange, 'wishlistData' => $wishlistData]);
    }


}
