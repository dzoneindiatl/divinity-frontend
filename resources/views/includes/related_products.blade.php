@if(!empty($related_products) && $related_products->count() > 0)
<div class="best_seller_pro_main">
    <div class="gifts_sec_main_head">
        <h2>Related Product</h2>
    </div>
    <div class="product_collection_items">
        <div class="slider_best_item">
            
             @foreach ($related_products as $related)
            <div class="slider_best_item_inner">
                <div class="slider_best_item_inner_img">

                     @php
                        $img = str_replace('/public', '', $related->image);
                        
                        $frontImg = $related->product_main_images->where('is_front', 1)->first()?->graphic ?  asset('uploads/products/' . $related->product_main_images->where('is_front', 1)->first()?->graphic) :  asset('img/no-image.jpg');
                        
                        $backImages  = $related->product_main_images->where('is_back', 1)->first()?->graphic ? asset('uploads/products/' .  $related->product_main_images->where('is_back', 1)->first()?->graphic) :  asset('img/no-image.jpg');
                    @endphp
                
                    <img class="normal_img" src="{{ $frontImg }}" alt="img">
                    <img class="hover_img" src="{{ $backImages }}" alt="img">
                    <div class="collection_arrival_seller">
                        <a href="javascript:void(0);">New Arrival</a>
                    </div>
                </div>  
                <div class="slider_best_item_title"><a href="{{ env('WEBSITE_URL') .'product/'. productSlug($related->name) . '.html/' . productSlug($related->sku) }}">{{ $related->name }}</a>
                </div>
                <div class="slider_best_item_price">
                    <span class="dynamic-price">
                        {{ productDisplayPrice($related->selling_price)['amount'] }}
                        @if ($related->buying_price && $related->buying_price > $related->selling_price)
                            <del>{{ productDisplayPrice($related->buying_price)['amount'] }}</del>
                        @endif
                    </span>
                </div>

                <div class="wishlist-container no-background">
                    @if(in_array($product->id, $isWishlisteddata))
                    <button class="btn_heart data-product-{{ $product->id }} active" data-product-id = "{{ $product->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                    @else
                    <button class="btn_heart data-product-{{ $product->id }}" data-product-id = "{{ $product->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                    @endif
                </div>

                <div class="explore-text-container">
                    <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($related->name) . '.html/' . productSlug($related->sku) }}" class="explore-text">Add To Cart</a>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
@endif