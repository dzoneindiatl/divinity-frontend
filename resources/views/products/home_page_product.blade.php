@foreach($bestproduct as $product)

    @php
    $convertedBuyingPriceArr = productDisplayPrice($product->buying_price);
    $convertedBuyingPrice = $convertedBuyingPriceArr['raw_amount'];

    $convertedSellingPriceArr = productDisplayPrice($product->selling_price);
    $convertedSellingPrice = $convertedSellingPriceArr['raw_amount'];
    
    $savings = $convertedBuyingPrice - $convertedSellingPrice;
    @endphp

    
<div class="slider_best_item_inner">
    <div class="slider_best_item_inner_img">
        <img class="normal_img" src="{{ $product->images['first'] }}" alt="img">
        <img class="hover_img" src="{{ $product->images['second']}}" alt="img">
            
        <div class="collection_arrival_seller">
            <a href="javascript:void(0);">New Arrival</a>
        </div>
    </div>
    <div class="slider_best_item_title"><a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}">{{$product->name}}</a></div>
    <div class="slider_best_item_price">
        <span class="dynamic-price">{{ $convertedSellingPriceArr['amount'] }}</span>
    </div>

    <div class="wishlist-container no-background">
        @if(in_array($product->id, $isWishlisted))
            <button class="btn_heart data-product-{{ $product->id }} active" data-product-id = "{{ $product->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
        @else
            <button class="btn_heart data-product-{{ $product->id }}" data-product-id = "{{ $product->id }}"><img src="{{ asset('assets/front/image/heartsmall.svg') }}" alt="img"></button>
        @endif
    </div>
    
    <div class="explore-text-container">
        <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}"> class="explore-text">Add To Cart</a>
    </div>
</div>
@endforeach