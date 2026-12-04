@extends('layouts.app')

@section('content')

    @php
    $frontImages = $product->product_main_images->where('is_front', 1);
    $backImages  = $product->product_main_images->where('is_back', 1);
    $otherImages = $product->product_main_images->where('is_front', '!=', 1)->where('is_back', '!=', 1);
    $orderedImages = $frontImages->merge($backImages)->merge($otherImages);

    @endphp

    <div class="breadcrumb_main">
        <div class="container">
            <div class="breadcrumb_inner">
                <ul>
                    <li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
                    @if(!empty($product->mainCategory->name))
                    <li><a href="/category/{{ $product->mainCategory->slug }}">{{ $product->mainCategory->name ?? '' }}</a>
                    </li>
                    @endif

                    @if(!empty($product->mainSubCategory->name))
                    <li><a href="/category/{{ $product->mainCategory->slug }}">{{ $product->mainSubCategory->name ?? '' }}</a>
                    </li>
                    @endif

                    @if(!empty($product->mainChildCategory->name))
                    <li><a href="/category/{{ $product->mainCategory->slug }}">{{ $product->mainChildCategory->name ?? '' }}</a>
                    </li>
                    @endif

                    <li><a href="javascript:void(0);">{{ $product->name }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="product_detail_main">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="product_left_slide">
                        <!-- Swiper and EasyZoom plugins start -->
                        <div class="swiper-container gallery-top" id="gallery">
                            <div class="swiper-wrapper" >    
                                @foreach($orderedImages as $image)
                                    @if(!empty($productvariants[0]['variant_values']))
                                        @foreach($productvariants[0]['variant_values'] as $variantData)
                                            @if($variantData['variant_value_id'] == $image['variant_id'] && $variantData['is_main'])
                                                @if($image['graphic_type'] == 'image')
                                                    <div class="swiper-slide main-slider">

                                                        <a href="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                        > <div class="product-zoom-container">
                                                            <img id="product-image" src="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                            data-zoom-image="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                                alt="{{ $product->name }}"
                                                                class="product-zoom-image">
                                                            </div>
                                                        </a>

                                                    </div>
                                                @else
                                                    <div class="swiper-slide main-slider">
                                                        <video width="100%" height="350" controls>
                                                            <source src="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                                    type="video/mp4">
                                                        </video>
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        @if($image['graphic_type'] == 'image')
                                            <div class="swiper-slide main-slider">
                                                <a href="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                data-pswp-width="1200"
                                                data-pswp-height="1200"
                                                >
                                                    <img src="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                        alt="{{ $product->name }}"
                                                        class="default-image">
                                                </a>
                                            </div>
                                        @else
                                            <div class="swiper-slide main-slider">
                                                <video width="100%" height="350" controls>
                                                    <source src="{{ asset('uploads/products/'.$image['graphic']) }}"
                                                            type="video/mp4">
                                                </video>
                                            </div>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="swiper-container gallery-thumbs">
                            <div class="swiper-wrapper thumb-slider">
                                @foreach($orderedImages as $image)
                                    @if(!empty($productvariants[0]['variant_values']))
                                        @foreach($productvariants[0]['variant_values'] as $variantData)
                                            @if($variantData['variant_value_id'] == $image['variant_id'] && $variantData['is_main'])
                                                @if($image['graphic_type'] == 'image')
                                                    <div class="swiper-slide">
                                                        <img src="{{ asset('uploads/products/'.$image['graphic']) }}" alt="thumb">
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach
                                    @else
                                        @if($image['graphic_type'] == 'image')
                                            <div class="swiper-slide">
                                                <img src="{{ asset('uploads/products/'.$image['graphic']) }}" alt="thumb">
                                            </div>
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                            <div class="swiper-button-next swiper-button-white"></div>
                            <div class="swiper-button-prev swiper-button-white"></div>
                        </div>
                        <!-- Swiper and EasyZoom plugins end -->
                    </div>
                </div>

                @php
                $initialPrice = $initialCombination?->price ?? $product->buying_price ?? $product->price;
                $initialSellingPrice = $initialCombination?->selling_price ?? $product->selling_price;
                $convertedBuyingPriceArr = productDisplayPrice($initialPrice);
                $convertedBuyingPrice = $convertedBuyingPriceArr['raw_amount'];

                $convertedSellingPriceArr = productDisplayPrice($initialSellingPrice);
                $convertedSellingPrice = $convertedSellingPriceArr['raw_amount'];

                $savings = $convertedBuyingPrice - $convertedSellingPrice;


                $discountType = $initialCombination?->discount_type ?? $product->discount_type;
                $initialDiscount = $initialCombination?->discount ?? $product->discount ?? 0;
                $buyingPrice = (float) $initialPrice;
                $initialStockQuantity = $initialCombination
                    ? ($product->in_stock ? max(0, (int) $initialCombination->qty) : 0)
                    : ($product->in_stock && empty($productvariants)
                        ? ($product->qty !== null
                            ? max(0, (int) $product->qty)
                            : 10)
                        : 0);
                $initialMaxQuantity = $initialStockQuantity;
                $minimumQuantity = 1;

                $discountPercentage = $buyingPrice > 0 && $savings > 0 ? ($savings / $buyingPrice) * 100 : 0;

                @endphp
                <div class="col-md-6">
                    <div class="product_right_content">
                        <h2 class="pro_head_tit">{{ $product->name }}</h2>
                        
                        <div class="pro_fav">
                            <div class="pro_rating_txt">
                                <span class="rating_val">5.0</span>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <span class="rating_val">(100)</span>
                            </div>
                            
                            <button
                                type="button"
                                class="btn_add_cart btn_heart data-product-{{ $product->id }} {{ in_array($product->id, $isWishlisteddata) ? 'active' : '' }}"
                                data-product-id="{{ $product->id }}"
                                aria-label="Toggle wishlist for {{ $product->name }}"
                                aria-pressed="{{ in_array($product->id, $isWishlisteddata) ? 'true' : 'false' }}">
                                <span class="material-symbols-outlined"> favorite</span>
                            </button>
                        </div>

                        <div class="pro_price_main">
                            <span id="productPrice" class="price_sale_val">{{$convertedSellingPriceArr['amount']}}</span>
                            <span class="price_regular" id="pdpStrikedMrp" {!! $savings > 0 ? '' : 'style="display:none;"' !!} >{{$convertedBuyingPriceArr['amount']}}</span>
                            <span class="pro_offer_sing discount_off"
                                  {!! $savings > 0 ? '' : 'style="display:none;"' !!}>
                                @if($savings > 0)
                                    Save {{ productDisplayPrice($savings, true)['amount'] }}
                                    @if($discountType === 'percentage' && $initialDiscount > 0)
                                        ({{ round($initialDiscount, 2) }}% OFF)
                                    @endif
                                @endif
                            </span>
                        </div>
                        <div class="pri_dia_txt">Price inclusive of Diamond and Setting</div>
                        <input type="hidden" id="productIdData" value="{{$product->id}}">
                        <div class="inner_sku_code"> <strong>SKU:</strong> 
                            <span id="productSku" data-base-sku="{{ $product->sku }}">{{ !empty($initialCombination?->sku) ? $product->sku.'_'.$initialCombination->sku : $product->sku}}</span>
                        </div>

                        @if(!empty($productvariants))
                            <div class="product-variants" id="productVariants">
                                @foreach ($productvariants as $variant)
                                    @if(!empty($variant['variant_values']))
                                        @php
                                            $activeValueId = collect($initialVariantValueIds)
                                                ->first(fn ($id) => collect($variant['variant_values'])->contains('variant_value_id', $id));
                                            $activeValue = collect($variant['variant_values'])->firstWhere('variant_value_id', $activeValueId);
                                        @endphp
                                        <div class="select_option_wrapper product-variant-group"
                                             data-variant-group="{{ $variant['id'] }}">
                                            <h5>
                                                {{ ucfirst($variant['variant_name']) }}:
                                                <span id="selected-value-{{ $variant['id'] }}">{{ $activeValue['name'] ?? '' }}</span>
                                            </h5>
                                            <ul class="variant-list">
                                                @foreach ($variant['variant_values'] as $value)
                                                    @php
                                                        $isActive = in_array((int) $value['variant_value_id'], $initialVariantValueIds, true);
                                                        $isAvailable = $product->in_stock && $productVarientCom->contains(
                                                            fn ($combination) => (int) $combination->qty > 0
                                                                && in_array((int) $value['variant_value_id'], $combination->variantValueIds(), true)
                                                        );
                                                        $variantType = (int) $variant['variant_type'];
                                                    @endphp
                                                    <li
                                                        data-product-id="{{ $product->id }}"
                                                        data-variant-group="{{ $variant['id'] }}"
                                                        data-type="{{ $variant['variant_name'] }}"
                                                        data-value="{{ $value['name'] }}"
                                                        data-vid="{{ $value['variant_value_id'] }}"
                                                        data-available="{{ $isAvailable ? 1 : 0 }}"
                                                        onclick="selectVariant(this)"
                                                        class="variant_option s-variant
                                                            {{ in_array($variantType, [1, 3, 4]) ? 's-variant-round' : '' }}
                                                            {{ $variantType === 7 ? 's-variant-rectangle' : '' }}
                                                            {{ $isActive ? 'active' : '' }}
                                                            {{ $isAvailable ? '' : 'unavailable' }} mx-1">
                                                        <label>
                                                            @if($variantType === 3 && !empty($value['color_code']))
                                                                <span class="variant-color-swatch" style="background-color: {{ $value['color_code'] }}"></span>
                                                            @endif
                                                            {{ $value['name'] }}
                                                        </label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                                <div class="text-danger mt-2" id="availableStockLabel"
                                     @if($initialStockQuantity > 0) style="display:none" @endif>
                                    {{ $initialStockQuantity > 0 ? '' : 'Out of Stock' }}
                                </div>
                            </div>
                        @endif


                            <div class="qty-btn-container">
                                <div class="qty-box">
                                    <h6>Quantity</h6>
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn minus quantityDecQtyBtn" aria-label="Decrease quantity">−</button>
                                        <input type="number" value="{{ $minimumQuantity }}" min="{{ $minimumQuantity }}" max="{{ $initialMaxQuantity }}" class="qty-input">
                                        <button type="button" class="qty-btn plus quantityNewQtyBtn" aria-label="Increase quantity">+</button>
                                    </div>
                                </div>
                                <div class="divider"></div>
                                <div class="product_box_cart">
                                    @if($initialCombination || $product->product_type == 2)
                                        @php
                                            $buyingPrice = productDisplayPrice($initialCombination?->price ?? $product->buying_price ?? $product->price)['raw_amount'];

                                            $sellingPrice = productDisplayPrice($initialCombination?->selling_price ?? $product->selling_price)['raw_amount'];

                                            $savings = $buyingPrice - $sellingPrice;
                                            $discountType = $initialCombination?->discount_type ?? $product->discount_type;

                                            $discount = 0;
                                            if($savings > 0) {
                                                if($discountType == "percentage") {
                                                $discount = $initialCombination?->discount ?? $product->discount;
                                                } else {
                                                $discount = $savings;
                                                }
                                            }
                                        @endphp
                                        <button type="button" name="add"
                                            class="add-to-cart-btn solid-btn addToCartBtn addToCartText pdp-add-to-cart btn_add_to_cart"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ round($buyingPrice,2) ?? 0 }}"
                                            data-variant-combination-id="{{ $initialCombination?->id }}"
                                            data-min-selling-unit="{{ $minimumQuantity }}"
                                            data-max-selling-unit="{{ $initialMaxQuantity }}"
                                            data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
                                            data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" data-discountType="{{ $discountType }}"
                                            data-discount="{{ round($discount,2) }}"
                                            data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
                                            @if($initialStockQuantity <= 0) disabled @endif>
                                            ADD TO CART
                                        </button>
                                    @else
                                        @php
                                        $buyingPrice = productDisplayPrice($product->buying_price)['raw_amount'] ?? 0;
                                        $sellingPrice = productDisplayPrice($product->selling_price)['raw_amount'];
                                        $savings = $buyingPrice - $sellingPrice;
                                        $discountType = $product?->discount_type ?? '';
                                        $discount = 0;
                                        if($savings > 0) {
                                        if($discountType == "percentage") {
                                        $discount = $product->discount;
                                        } else {
                                        $discount = $savings;
                                        }
                                        }
                                        @endphp
                                        <button type="button" name="add"
                                            class="add-to-cart-btn solid-btn addToCartBtn addToCartText pdp-add-to-cart btn_add_to_cart"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-is-buy-now="no"
                                            data-price="{{ round($buyingPrice,2) ?? 0 }}"
                                            data-min-selling-unit="{{ $minimumQuantity }}"
                                            data-max-selling-unit="{{ $initialMaxQuantity }}"
                                            data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
                                            data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" 
											data-discountType="{{ $discountType }}"
                                            data-discount="{{ round($discount,2) }}"
                                            data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
                                            @if($initialStockQuantity <= 0) disabled @endif>
                                            ADD TO CART
                                        </button>
                                    @endif
                                </div>
                                <button class="btn_custom_order addToCartBtn" 
                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                    data-is-buy-now="yes"
                                    data-price="{{ round($buyingPrice,2) ?? 0 }}"
                                    data-variant-combination-id="{{ $initialCombination?->id }}"
                                    data-min-selling-unit="{{ $minimumQuantity }}"
                                    data-max-selling-unit="{{ $initialMaxQuantity }}"
                                    data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
                                    data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" data-discountType="{{ $discountType }}"
                                    data-discount="{{ round($discount,2) }}"
                                    data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
                                    @if($initialStockQuantity <= 0) disabled @endif
                                    >Buy Now</button>
                            </div>

                            <!-- MORE CUPONS ------------------------------->
                            <div class="dj-coupon-section">
                                <div class="dj-coupon-header">
                                    <div class="dj-price-info">
                                        <div class="dj-discount-icon">%</div>
                                        <div class="dj-price-text">
                                            Get this for <strong>₹1,037</strong>
                                        </div>
                                        <div class="dj-save-badge">
                                            Save ₹112
                                        </div>
                                    </div>
                                    <button class="dj-hide-coupon">
                                        Show More Coupons
                                        <span class="count">2</span>
                                    </button>
                                </div>

                                <div class="dj-coupon-grid collapsed">
                                    <!-- Left Coupon -->
                                    <div class="coupon-card coupon-green">
                                        <div class="coupon-content">
                                            <h4>Get 5% Off <span>✔</span></h4>
                                            <p>Extra 5% OFF on all Online Payments</p>
                                        </div>

                                        <div class="coupon-footer">
                                            <img src="{{asset('assets/front/image/g-pay.png')}}" alt="GPay">
                                            <img src="{{asset('assets/front/image/paytm.png')}}" alt="Paytm">
                                            <img src="{{asset('assets/front/image/phonepe.png')}}" alt="PhonePe">
                                        </div>
                                    </div>

                                    <!-- Right Coupon -->
                                    <div class="coupon-card coupon-orange">
                                        <span class="coupon-badge">NEW CUSTOMERS</span>
                                        <div class="coupon-content">
                                            <h4>Get 5% Off</h4>
                                            <p>5% OFF on Your First Order Only</p>
                                        </div>
                                        <div class="coupon-footer">
                                            <div class="coupon-code">
                                                CODE: <strong>WELCOME5</strong>
                                            </div>
                                            <button class="copy-btn">
                                                <span class="material-symbols-outlined">content_copy</span>
                                                Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="coupon-wrapper">
                                <!-- Left Coupon -->
                                <div class="coupon-card coupon-green">
                                    <div class="coupon-content">
                                        <h4>Get 5% Off <span>✔</span></h4>
                                        <p>Extra 5% OFF on all Online Payments</p>
                                    </div>

                                    <div class="coupon-footer">
                                        <img src="{{asset('assets/front/image/g-pay.png')}}" alt="GPay">
                                        <img src="{{asset('assets/front/image/paytm.png')}}" alt="Paytm">
                                        <img src="{{asset('assets/front/image/phonepe.png')}}" alt="PhonePe">
                                    </div>
                                </div>

                                <!-- Right Coupon -->
                                <div class="coupon-card coupon-orange">
                                    <span class="coupon-badge">NEW CUSTOMERS</span>
                                    <div class="coupon-content">
                                        <h4>Get 5% Off</h4>
                                        <p>5% OFF on Your First Order Only</p>
                                    </div>
                                    <div class="coupon-footer">
                                        <div class="coupon-code">
                                            CODE: <strong>WELCOME5</strong>
                                        </div>
                                        <button class="copy-btn">
                                            <span class="material-symbols-outlined">content_copy</span>
                                            Copy
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="bulk_qty_box">
                                <div class="heading">
                                    <div class="icon">
                                        <span class="material-symbols-outlined">
                                        package_2
                                        </span>
                                    </div>
                                    <h4>Bulk Pricing <span> (30+QTY)</span> ?</h4>
                                </div>
                                <a href="" class="customize-btn">Customize Your order <span class="material-symbols-outlined">
                                    arrow_right_alt
                                    </span>
                                </a>
                            </div>                            

                            <!-- enquiry now -->
                            
                            <div class="enquiry_now">
                                <a href="javascript:void(0)">Enquiry Now</a>
                                <a href="javascript:void(0)"><img src="{{asset('assets/front/image/whatsapp_rig.png')}}" alt="whatsapp"> Enquiry on Whatsapp</a>

                                <?php
                                // 1. Define your product details dynamically
                                $product_title = $product->name;
                                $product_url   = env('WEBSITE_URL') ."product/".$product->slug;

                                // 2. Combine them into a single message
                                $message = $product_title . " " . $product_url;

                                // 3. CRUCIAL: URL encode the message so WhatsApp can read it safely
                                $encoded_message = urlencode($message);

                                // 4. Create the final WhatsApp share link
                                // (Leave the phone number out so the user can choose who to send it to)
                                $whatsapp_share_url = "https://wa.me/?text=" . $encoded_message;
                                ?>
                                <a href="<?php echo $whatsapp_share_url; ?>" target="_blank"><img src="{{asset('assets/front/image/whatsapp_rig.png')}}" alt="whatsapp"> Share on Whatsapp</a>
                            </div>

         
         

                        <div class="description_right">
                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                @if($product_specifications)
                                    @foreach($product_specifications as $key => $specification)
                                        @php
                                            $collapseId = 'flush-collapse-' . $key;
                                            $headingId = 'flush-heading-' . $key;
                                        @endphp

                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="{{ $headingId }}">
                                                <button class="accordion-button collapsed"
                                                        type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#{{ $collapseId }}"
                                                        aria-expanded="false"
                                                        aria-controls="{{ $collapseId }}">
                                                    
                                                    <img src="{{ $specification->specification->icon ?? '' }}"
                                                        alt="Tag"
                                                        class="icon icon-tag icon-lg me-2"
                                                        width="20"
                                                        height="20">

                                                    {{ $specification->specification->name }}
                                                </button>
                                            </h2>

                                            <div id="{{ $collapseId }}"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="{{ $headingId }}"
                                                data-bs-parent="#accordionFlushExample">
                                                <div class="accordion-body">
                                                    {!! $specification->value !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Product detail -->
     <section class="product_info_container">
         <div class="container">
             <div class="product-info-tabs">
                 <button class="info-tab active" data-tab="about">
                     About Product
                 </button>
         
                 <button class="info-tab" data-tab="size">
                     Size & Weight
                 </button>
         
                 <button class="info-tab" data-tab="material">
                     Material
                 </button>
         
                 <button class="info-tab" data-tab="faq">
                     FAQs
                 </button>
                 <button class="info-tab" data-tab="reviews">
                    Ratings & Reviews
                </button>
             </div>
         
             <div class="product-info-content">
                    <div class="tab-panel" id="reviews">

                    <div class="review-summary">

                        <div class="rating-score">
                            <h2>4.8</h2>
                            <div class="stars">★★★★★</div>
                            <span>Based on 128 Reviews</span>
                        </div>

                        <div class="rating-actions">
                            <div class="rating-bars">
                                <div class="rating-row">
                                    <span>5 ★</span>
                                    <div class="bar"><span style="width:85%"></span></div>
                                    <small>85%</small>
                                </div>
                                <div class="rating-row">
                                    <span>4 ★</span>
                                    <div class="bar"><span style="width:10%"></span></div>
                                    <small>10%</small>
                                </div>
                                <div class="rating-row">
                                    <span>3 ★</span>
                                    <div class="bar"><span style="width:3%"></span></div>
                                    <small>3%</small>
                                </div>
                                <div class="rating-row">
                                    <span>2 ★</span>
                                    <div class="bar"><span style="width:1%"></span></div>
                                    <small>1%</small>
                                </div>
                                <div class="rating-row">
                                    <span>1 ★</span>
                                    <div class="bar"><span style="width:1%"></span></div>
                                    <small>1%</small>
                                </div>
                            </div>
                             <button class="write-review-btn">
                                Write a Review
                            </button>
                        </div>

                    </div>

                    <div class="review-list">

                        <div class="review-item">
                            <div class="review-top">
                                <strong>Rahul Sharma</strong>
                                <span>★★★★★</span>
                            </div>

                            <p>
                                Beautiful finishing and premium quality. The idol looks exactly
                                as shown in the images.
                            </p>
                        </div>

                        <div class="review-item">
                            <div class="review-top">
                                <strong>Priya Gupta</strong>
                                <span>★★★★★</span>
                            </div>

                            <p>
                                Packaging was excellent and delivery was quick. Highly recommended.
                            </p>
                        </div>

                        <div class="review-item">
                            <div class="review-top">
                                <strong>Amit Verma</strong>
                                <span>★★★★☆</span>
                            </div>

                            <p>
                                Perfect for gifting. The detailing is impressive.
                            </p>
                        </div>

                    </div>

                </div>
                <div class="tab-panel active" id="about">
                     <h3>About The Product</h3>
                     <p>
                         Beautifully crafted Laddu Gopal idol designed to bring
                         divine blessings and timeless elegance to your home.
                     </p>
                 </div>
                 <div class="tab-panel" id="size">
                     <h3>Size & Weight</h3>
                     <ul>
                         <li>2.5 Inch - 35 Grams</li>
                         <li>3.5 Inch - 65 Grams</li>
                     </ul>
                 </div>
                 <div class="tab-panel" id="material">
                     <h3>Material</h3>
                     <p>Premium Resin with Luxury Finish</p>
                 </div>
                 <div class="tab-panel" id="faq">
                     <h3>Frequently Asked Questions</h3>
                     <div class="faq-section">

                        <div class="faq-item active">
                            <div class="faq-question">
                                <span>What material is used in this product?</span>
                                <span class="faq-icon">−</span>
                            </div>
                            <div class="faq-answer">
                                This product is crafted using premium-quality resin and finished with
                                high-quality plating to ensure durability, elegance, and long-lasting shine.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Is this suitable for daily pooja?</span>
                                <span class="faq-icon">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes, the product is designed for daily worship, festive occasions,
                                home mandirs, office spaces, and spiritual décor.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Will the color or finish fade over time?</span>
                                <span class="faq-icon">+</span>
                            </div>
                            <div class="faq-answer">
                                With proper care and indoor usage, the finish remains beautiful for
                                years. Avoid direct exposure to water, harsh chemicals, or abrasive cleaning materials.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Is it a good gifting option?</span>
                                <span class="faq-icon">+</span>
                            </div>
                            <div class="faq-answer">
                                Absolutely. It makes a thoughtful gift for housewarming ceremonies,
                                weddings, Diwali, Janmashtami, return gifts, and other auspicious occasions.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span>How should I clean the product?</span>
                                <span class="faq-icon">+</span>
                            </div>
                            <div class="faq-answer">
                                Simply wipe the surface gently using a soft dry microfiber cloth.
                                Avoid water, chemical cleaners, and rough scrubbing.
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <span>Will I receive exactly the same product as shown?</span>
                                <span class="faq-icon">+</span>
                            </div>
                            <div class="faq-answer">
                                Yes. We strive to ensure product images accurately represent the item.
                                Minor variations may occur due to lighting and handcrafted detailing.
                            </div>
                        </div>

                    </div>
                 </div>
         
             </div>
         </div>
     </section>



    @include('includes.you_may_like')


<!-- why choose us -->

<section class="dj-process-section">
    <div class="dj-section-heading">
        <h2>Why Choose Divinity Jewels</h2>
        <span class="dj-badge">
            PREMIUM CRAFTSMANSHIP • DIVINE QUALITY
        </span>
        <p>
            Every creation is crafted with precision, premium materials,
            and a deep respect for tradition, ensuring elegance that lasts for years.
        </p>
    </div>
    <div class="container">
        <div class="dj-process-grid">
            <div class="dj-process-card">
                <div class="dj-card-image">
                    <img src="{{asset('assets/front/image/best1.jpg')}}" alt="image">
                </div>
                <span class="step">STEP 01</span>
                <h3>Thoughtful Design</h3>
                <p>
                    Each product is carefully conceptualized to reflect
                    spiritual significance while maintaining a luxurious appearance.
                </p>
                <div class="highlight">
                    Exclusive designs crafted for modern homes and gifting.
                </div>
            </div>
            <div class="dj-process-card">
                <div class="dj-card-image">
                    <img src="{{asset('assets/front/image/best2.jpg')}}" alt="image">
                </div>
                <span class="step">STEP 02</span>
                <h3>Expert Craftsmanship</h3>
                <p>
                    Skilled artisans bring every detail to life with precision,
                    ensuring superior finishing and exceptional quality.
                </p>
                <div class="highlight">
                    Hand-finished detailing for a premium look.
                </div>
            </div>
            <div class="dj-process-card">
                <div class="dj-card-image">
                    <img src="{{asset('assets/front/image/best3.jpg')}}" alt="image">
                </div>
                <span class="step">STEP 03</span>
                <h3>Premium Materials</h3>
                <p>
                    Only carefully selected materials are used to create
                    products that remain beautiful and durable.
                </p>
                <div class="highlight">
                    Built for lasting elegance and durability.
                </div>
            </div>
            <div class="dj-process-card">
                <div class="dj-card-image">
                    <img src="{{asset('assets/front/image/best4.jpg')}}" alt="image">
                </div>
                <span class="step">STEP 04</span>
                <h3>Luxury Finishing</h3>
                <p>
                    Every piece undergoes detailed inspection and finishing
                    to achieve a refined and sophisticated appearance.
                </p>
                <div class="highlight">
                    Quality checked before every dispatch.
                </div>
            </div>
        </div>
    </div>
</section>





    @include('includes.related_products')

    <!-- FIXED ADD TO CART SECTION -->
     <div class="fw-product-bar">

     <div class="container">
         <div class="fw-product-info">
             <div class="fw-product-thumb">
                 @if($orderedImages->isNotEmpty())
                     <img src="{{ asset('uploads/products/'.$orderedImages->first()->graphic) }}" alt="{{ $product->name }}">
                 @endif
 
             <div class="fw-product-name">
                 {{ $product->name }}
             </div>
         </div>
 
         <div class="fw-product-actions">
 
			 <!-- Quantity -->
			<div class="fw-qty-box qty-control">
				<button type="button" class="qty-btn minus quantityDecQtyBtn" aria-label="Decrease quantity">−</button>
				<input type="number" value="{{ $minimumQuantity }}" min="{{ $minimumQuantity }}" max="{{ $initialMaxQuantity }}" class="qty-input">
				<button type="button" class="qty-btn plus quantityNewQtyBtn" aria-label="Increase quantity">+</button>
			</div>
 
             <!-- Add To Cart -->
             <div class="product_box_cart">
				@if($initialCombination || $product->product_type == 2)
					@php
						$buyingPrice = productDisplayPrice($initialCombination?->price ?? $product->buying_price ?? $product->price)['raw_amount'];

						$sellingPrice = productDisplayPrice($initialCombination?->selling_price ?? $product->selling_price)['raw_amount'];

						$savings = $buyingPrice - $sellingPrice;
						$discountType = $initialCombination?->discount_type ?? $product->discount_type;

						$discount = 0;
						if($savings > 0) {
							if($discountType == "percentage") {
							$discount = $initialCombination?->discount ?? $product->discount;
							} else {
							$discount = $savings;
							}
						}
					@endphp
					<button type="button" name="add"
						class="add-to-cart-btn solid-btn addToCartBtn addToCartText pdp-add-to-cart btn_add_to_cart fw-btn-outline"
						data-id="{{ $product->id }}" data-name="{{ $product->name }}"
						data-price="{{ round($buyingPrice,2) ?? 0 }}"
						data-variant-combination-id="{{ $initialCombination?->id }}"
						data-min-selling-unit="{{ $minimumQuantity }}"
						data-max-selling-unit="{{ $initialMaxQuantity }}"
						data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
						data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" data-discountType="{{ $discountType }}"
						data-discount="{{ round($discount,2) }}"
						data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
						@if($initialStockQuantity <= 0) disabled @endif>
						ADD TO CART
					</button>
				@else
					@php
					$buyingPrice = productDisplayPrice($product->buying_price)['raw_amount'] ?? 0;
					$sellingPrice = productDisplayPrice($product->selling_price)['raw_amount'];
					$savings = $buyingPrice - $sellingPrice;
					$discountType = $product?->discount_type ?? '';
					$discount = 0;
					if($savings > 0) {
					if($discountType == "percentage") {
					$discount = $product->discount;
					} else {
					$discount = $savings;
					}
					}
					@endphp
					<button type="button" name="add"
						class="add-to-cart-btn solid-btn addToCartBtn addToCartText pdp-add-to-cart btn_add_to_cart fw-btn-outline"
						data-id="{{ $product->id }}" data-name="{{ $product->name }}"
						data-is-buy-now="no"
						data-price="{{ round($buyingPrice,2) ?? 0 }}"
						data-min-selling-unit="{{ $minimumQuantity }}"
						data-max-selling-unit="{{ $initialMaxQuantity }}"
						data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
						data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" 
						data-discountType="{{ $discountType }}"
						data-discount="{{ round($discount,2) }}"
						data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
						@if($initialStockQuantity <= 0) disabled @endif>
						ADD TO CART
					</button>
				@endif
			</div>
			<button class="btn_custom_order addToCartBtn fw-btn-primary" 
				data-id="{{ $product->id }}" data-name="{{ $product->name }}"
				data-is-buy-now="yes"
				data-price="{{ round($buyingPrice,2) ?? 0 }}"
				data-variant-combination-id="{{ $initialCombination?->id }}"
				data-min-selling-unit="{{ $minimumQuantity }}"
				data-max-selling-unit="{{ $initialMaxQuantity }}"
				data-user-max-selling-unit="{{ (int) ($product->max_selling_units ?? 0) }}"
				data-salePrice="{{ round($sellingPrice,2) ?? 0 }}" data-discountType="{{ $discountType }}"
				data-discount="{{ round($discount,2) }}"
				data-tax-arr="{{ e(json_encode($categoryTaxes)) }}"
				@if($initialStockQuantity <= 0) disabled @endif
				>BUY NOW
                 <span class="material-symbols-outlined">
                     chevron_right
                 </span>
			</button>
		</div>
 
         </div>
     </div>

</div>



<!-- REVIEW MODAL----------------------------------- -->
 <div class="review-modal">
    <div class="review-modal-content">
        <button class="close-review">&times;</button>
        <h3>Write a Review</h3>
        <form>
            <div class="rating-select">
                <label>Your Rating</label>
                <div class="star-rating">
                    <span data-rating="1">★</span>
                    <span data-rating="2">★</span>
                    <span data-rating="3">★</span>
                    <span data-rating="4">★</span>
                    <span data-rating="5">★</span>
                </div>
            </div>
            <input type="text"
                   placeholder="Your Name"
                   required>
            <textarea rows="5"
                      placeholder="Share your experience..."
                      required></textarea>

            <button type="submit" class="submit-review">
                Submit Review
            </button>
        </form>
    </div>

</div>

@endsection

@push('stylesheet')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@5.2.0/css/swiper.min.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@5.2.0/js/swiper.min.js"></script>
    <script src="http://brokensquare.com/Code/jquery-flipster/dist/jquery.flipster.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>
    <script>
        var getVarient = "{{ route('variant.combination.prices') }}";
        window.viewCartUrl = @json(route('product.viewBag'));
        window.csrfToken = "{{ csrf_token() }}";
        window.currentVariantCombinationId = @json($initialCombination?->id);
        window.variantGroupCount = document.querySelectorAll('.product-variant-group').length;
        const minSellingUnit = {{ $minimumQuantity }};
        let maxQtyLimit = {{ $initialMaxQuantity }};
    </script>



    <script src="{{ asset('assets/front/js/product_detail.js') }}?v={{ filemtime(public_path('assets/front/js/product_detail.js')) }}"></script>

    <!-- coupan script -->
    <script>
        $(document).on('click', '.copy-btn', function () {
            let couponCode = $(this).siblings('.coupon-code').find('strong').text();

            navigator.clipboard.writeText(couponCode).then(() => {
                $(this).text('Copied!');
                
                setTimeout(() => {
                    $(this).html('<span class="material-symbols-outlined">content_copy</span> Copy');
                }, 2000);
            });
        });

        const toggleBtn = document.querySelector('.dj-hide-coupon');
        const couponGrid = document.querySelector('.dj-coupon-grid');

        toggleBtn.addEventListener('click', function () {

            couponGrid.classList.toggle('collapsed');

            if (couponGrid.classList.contains('collapsed')) {
                couponGrid.style.display = 'none';
                this.innerHTML = `
                    Show More Coupons
                    <span class="count">2</span>
                `;
            } else {
                couponGrid.style.display = 'grid';
                this.innerHTML = `
                    Hide More Coupons
                    <span class="count">2</span>
                `;
            }

        });
    </script>

    <!-- sticky footer -->
     <script>
        const productBar = document.querySelector('.fw-product-bar');
            window.addEventListener('scroll', () => {
                if(window.scrollY > 300){
                    productBar.classList.add('show');
                }else{
                    productBar.classList.remove('show');
                }
            });
     </script>

     <!-- Tabs  -->
      <script>
        document.querySelectorAll('.info-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document
                .querySelectorAll('.info-tab')
                .forEach(btn => btn.classList.remove('active'));
            document
                .querySelectorAll('.tab-panel')
                .forEach(panel => panel.classList.remove('active'));
            tab.classList.add('active');
            document
                .getElementById(tab.dataset.tab)
                .classList.add('active');
            });
        });
      </script>

      <!-- FAQ -->
       <script>
        document.querySelectorAll('.faq-question').forEach(question => {

            question.addEventListener('click', () => {

                const item = question.parentElement;

                document.querySelectorAll('.faq-item').forEach(faq => {

                    if(faq !== item){
                        faq.classList.remove('active');
                        faq.querySelector('.faq-icon').textContent = '+';
                    }

                });

                item.classList.toggle('active');

                item.querySelector('.faq-icon').textContent =
                    item.classList.contains('active') ? '−' : '+';

            });

        });
       </script>

       <script>
        document.querySelectorAll('.product-zoom-container').forEach(container => {
            const image = container.querySelector('.product-zoom-image');
            container.addEventListener('mousemove', function(e){
                const rect = this.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                image.style.transformOrigin = `${x}% ${y}%`;
            });

            container.addEventListener('mouseleave', function(){
                image.style.transformOrigin = 'center center';
            });
        });
       </script>

       <script>
        const reviewBtn = document.querySelector('.write-review-btn');
            const reviewModal = document.querySelector('.review-modal');
            const closeBtn = document.querySelector('.close-review');

            reviewBtn.addEventListener('click', () => {
                reviewModal.classList.add('active');
            });

            closeBtn.addEventListener('click', () => {
                reviewModal.classList.remove('active');
            });

            document.querySelectorAll('.star-rating span').forEach(star => {

                star.addEventListener('click', function(){

                    const rating = this.dataset.rating;

                    document.querySelectorAll('.star-rating span').forEach(item => {

                        item.classList.toggle(
                            'active',
                            item.dataset.rating <= rating
                        );

                    });

                });

            });
       </script>

       <style>
        .product-zoom-container{
                position:relative;
                overflow:hidden;
                cursor:zoom-in;
                border-radius:12px;
            }

            .product-zoom-image{
                width:100%;
                display:block;
                transition:transform .12s ease-out;
                transform-origin:center center;
                will-change:transform;
            }

            .product-zoom-container:hover .product-zoom-image{
                transform:scale(2);
            }

            /* MODAL */
            .review-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.5);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

.review-modal.active{
    display:flex;
}

.review-modal-content{
    width:100%;
    max-width:550px;
    background:#fff;
    border-radius:18px;
    padding:30px;
    position:relative;
}

.review-modal-content h3{
    margin-bottom:20px;
    color:#a71b3e;
}

.review-modal input,
.review-modal textarea{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:10px;
    margin-bottom:15px;
    font-family:inherit;
}

.submit-review{
    border:none;
    background:#a71b3e;
    color:#fff;
    padding:14px 25px;
    border-radius:10px;
    cursor:pointer;
}

.close-review{
    position:absolute;
    top:12px;
    right:12px;
    background:none;
    border:none;
    font-size:28px;
    cursor:pointer;
}

.star-rating{
    display:flex;
    gap:5px;
    margin:10px 0 20px;
}

.star-rating span{
    font-size:30px;
    cursor:pointer;
    color:#ddd;
}

.star-rating span.active{
    color:#f4b400;
}
       </style>
@endpush