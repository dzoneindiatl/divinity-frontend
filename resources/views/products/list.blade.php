<style>
    .btn_back_category {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 10px 24px;
        background: #5c13ab;
        color: #faf8f8;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn_back_category:hover {
        background: #6264b1;
        color: #faf8f8;
    }
</style>
@if($products->count() > 0)
    @foreach($products as $product)

        @php
            $mainImages = $product->product_main_images->take(2);
            $firstImage = $product->product_main_images->where('is_front', 1)->first();
            $secondImage = $product->product_main_images->where('is_back', 1)->first();

            $discountedPrice = (float) $product->selling_price;
            $buyingPrice = (float) $product->buying_price;
            $savings = $buyingPrice - $discountedPrice;

            // Calculate discount percentage
            $discountPercentage = ($buyingPrice > 0 && $savings > 0) ? (($savings / $buyingPrice) * 100) : 0;


            $priceInINR = (float) $product->selling_price;
            $convertedPriceArr = productDisplayPrice($priceInINR);
            $convertedPrice = $convertedPriceArr['raw_amount'];

            $originalPriceINR = (float) $product->buying_price;
            $convertedOriginalPriceArr = productDisplayPrice($originalPriceINR);
            $convertedOriginalPrice = $convertedOriginalPriceArr['raw_amount'];
            $convertedSavings = $convertedOriginalPrice - $convertedPrice;

        @endphp

        <div class="col-md-3">
            <div class="collection_main_box">
                <div class="collec_img_top">
                    <a
                        href="{{ env('WEBSITE_URL') . 'product/' . productSlug($product->name) . '.html/' . productSlug($product->sku) }}">
                        <img src="{{ $firstImage ? asset('uploads/products/' . $firstImage->graphic) : asset('img/no-image.jpg') }}"
                            alt="img">
                    </a>

                    <!-- @if(in_array($product->id, $wishlistData))
                        <button class="btn_heart data-product-{{ $product->id }} active" data-product-id="{{ $product->id }}"><img
                                src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                    @else
                        <button class="btn_heart data-product-{{ $product->id }}" data-product-id="{{ $product->id }}"><img
                                src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                    @endif -->

                    @if($product->best_seller)
                        <div class="collection_best_seller"><a href="javascript:void(0);">Best Seller</a></div>
                    @endif
                    <div class="col-text-main">
                        <h5>{{ $product->name }}</h5>
                        <span class="price_inner_txt">
                            <span class="price_sale_val">
                                {{ $convertedPriceArr['amount'] }}

                                @php /* @endphp
                                @if($convertedSavings > 0)
                                    Save {{ productDisplayPrice($convertedSavings,true)['amount'] }}
                                @endif
                                @php */ @endphp
                            </span>

                            @if($originalPriceINR > $priceInINR)
                                <span class="price_regular"><del>{{ $convertedOriginalPriceArr['amount'] }}</del></span>
                            @endif

                        </span>


                        <div class="collec_action">

                            <a class="btn_add_to_cart"
                                href="{{ env('WEBSITE_URL') . 'product/' . productSlug($product->name) . '.html/' . productSlug($product->sku) }}">Add
                                To Cart</a>

                            @if(in_array($product->id, $wishlistData))
                                <button class="btn_heart data-product-{{ $product->id }} active"
                                    data-product-id="{{ $product->id }}">
                                    <span class="material-symbols-outlined"> favorite</span>
                                </button>
                            @else
                                <button class="btn_heart data-product-{{ $product->id }}" data-product-id="{{ $product->id }}">
                                    <span class="material-symbols-outlined"> favorite</span>
                                </button>
                            @endif

                        </div>
                    </div>

                </div>

                <div class="collec_txt_bottom">
                    <div class="collec_img_top">
                        <a
                            href="{{ env('WEBSITE_URL') . 'product/' . productSlug($product->name) . '.html/' . productSlug($product->sku) }}">
                            <img class="img_coll" src="{{ $secondImage
                    ? asset('uploads/products/' . $secondImage->graphic)
                    : ($firstImage
                        ? asset('uploads/products/' . $firstImage->graphic)
                        : asset('img/no-image.jpg')) }}" alt="img">
                        </a>
                    </div>

                    <div class="col-text-main">
                        <h5>{{ $product->name }}</h5>
                        <span class="price_inner_txt">
                            <span class="price_sale_val">
                                {{ $convertedPriceArr['amount'] }}
    
                                @php /* @endphp
                                @if($convertedSavings > 0)
                                    Save {{ productDisplayPrice($convertedSavings,true)['amount'] }}
                                @endif
                                @php */ @endphp
                            </span>
    
                            @if($originalPriceINR > $priceInINR)
                                <span class="price_regular"><del>{{ $convertedOriginalPriceArr['amount'] }}</del></span>
                            @endif
    
                        </span>
    
                        <div class="collec_action">
    
                            <a class="btn_add_to_cart"
                                href="{{ env('WEBSITE_URL') . 'product/' . productSlug($product->name) . '.html/' . productSlug($product->sku) }}">Add
                                To Cart</a>
    
                            @if(in_array($product->id, $wishlistData))
                                <button class="btn_heart data-product-{{ $product->id }} active"
                                    data-product-id="{{ $product->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}"
                                        alt="img"></button>
                            @else
                                <button class="btn_heart data-product-{{ $product->id }}" data-product-id="{{ $product->id }}">
                                    <span class="material-symbols-outlined"> favorite</span>
                                </button>
                            @endif
    
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endforeach

    @if($products->hasPages())
        <div class="pagignation-box mt-5 mb-5">
            <ul class="pagination pagination-lg">
                {{-- Previous Page Link --}}
                @if ($products->onFirstPage())
                    <li class="page-item disabled"><span class="page-link"><i
                                class="fa-solid fa-angle-left"></i></span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}"><i
                                class="fa-solid fa-angle-left"></i></a></li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($products->links()->elements[0] as $page => $url)
                    <li class="page-item {{ $products->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- Next Page Link --}}
                @if ($products->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}"><i
                                class="fa-solid fa-angle-right"></i></a></li>
                @else
                    <li class="page-item disabled"><span class="page-link"><i
                                class="fa-solid fa-angle-right"></i></span></li>
                @endif
            </ul>
        </div>
    @endif
@else
    <div class="no_category_box">
        <p class="text-center w-100">No products available @if(empty(request()->q)) in this category @endif.</p>

        <a href="{{ route('home.index') }}" class="btn_back_category">
            <i class="fa-solid fa-angle-left"></i>
            Back to Home
        </a>
    </div>
@endif