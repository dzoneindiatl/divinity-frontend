@if(!empty($otherProducts) && $otherProducts->count() > 0)
<div class="you_may_like_sec">
    <div class="container">
        <div class="you_may_like_head">
            <h5>You May Also Like</h5>
        </div>
        <div class="slider_may_like fdfd">
            @foreach ($otherProducts as $otherProduct)

                @php
                    $img = str_replace('/public', '', $otherProduct->image);
                    
                    $frontImg = $otherProduct->product_main_images->where('is_front', 1)->first()?->graphic ?  asset('uploads/products/' . $otherProduct->product_main_images->where('is_front', 1)->first()?->graphic) :  asset('img/no-image.jpg');
                    
                    $backImages  = $otherProduct->product_main_images->where('is_back', 1)->first()?->graphic ? asset('uploads/products/' .  $otherProduct->product_main_images->where('is_back', 1)->first()?->graphic) :  asset('img/no-image.jpg');
                @endphp
                <div class="item_may_txt">
                    <div class="collec_txt_bottom">
                        <div class="collec_img_top">
                            <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($otherProduct->name) . '.html/' . productSlug($otherProduct->sku) }}">
                                <img class="img_coll" src="{{ $frontImg }}" alt="img"></a>
                             
                            <div class="wishlist-container show-heart no-background">
                                @if(in_array($otherProduct->id, $isWishlisteddata))
                                    <button class="btn_heart data-product-{{ $otherProduct->id }} active" data-product-id = "{{ $otherProduct->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                                @else
                                    <button class="btn_heart data-product-{{ $otherProduct->id }}" data-product-id = "{{ $otherProduct->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
                                @endif
                            </div>
                            
                            <div class="collection_best_seller"><a href="javascript:void(0);">Best Seller</a></div>
                        </div>
                        <span class="price_inner_txt">
                            <span class="price_sale_val">
                                {{ productDisplayPrice($otherProduct->selling_price)['amount'] }}
                                @if ($otherProduct->buying_price && $otherProduct->buying_price > $otherProduct->selling_price)
                                    <del>{{ productDisplayPrice($otherProduct->buying_price)['amount'] }}</del>
                                @endif
                            </span>
                            <span class="price_regular"></span>
                        </span>
                        <h5>{{ $otherProduct->name }} .</h5>
                        <div class="collec_action">
                            <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($otherProduct->name) . '.html/' . productSlug($otherProduct->sku) }}" class="btn_add_to_cart">Add To Cart</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif