@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">My Wishlist</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="profile_inner_main">
	<div class="container">
		<div class="profile_inner_main_inner">

            @include('includes.user_left_menu', ['current_tab' => 'my_wishlist'])

            <div class="profile_right_sec">


                <div class="profile_right_sec_wishlist">
                    <h5>My Wishlist</h5>
                    <div class="wishlist_inner_tab">
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">My Wishlist</button>
                        <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Recently Viewed</button>
                    </div>
                    
                        <div class="tab-content" id="nav-tabContent">
                            
                            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab" tabindex="0">
                                <div class="wishlist_inner_txt">
                                
                                    @foreach($wishlistData as $wishlist)

                                    @php
                                    $product = $wishlist->getProduct;
                                    if(empty($product?->sku)){
                                        continue;
                                    }
                                    @endphp
                                    
                                    <div class="wishlist_inner_txt_box">
                                        <div class="wishlist_des">
                                            <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}" class="wishlist_title_pro">{{ $product?->name }}</a>
                                            <span style="float:right;">
                                                <a class="wishlist-list wish" href="javascript:void(0);" title="" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path><use xlink:href="#wish"></use></svg></a>
                                            </span> 
                                        </div>

                                        <div class="wishlist_img">
                                            <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}">
                                            <img src="{{ $product?->images['first']}}" alt="product image">
                                            </a>
                                        </div>
                                        <div class="wishlist_price_box">
                                            <span class="regular-price">{{ productDisplayPrice($product->selling_price)['amount']}}</span>
                                            <span class="old-price">
                                                @if ($product->discount_type == 'flat' || $product->discount_type == 'percentage')
                                                    <del>{{ productDisplayPrice($product->buying_price)['amount'] }}</del>
                                                @endif
                                            </span>
                                            <span style="float:right;">
                                                <a href="javascript:void(0);" data-product-id = "{{ $product->id }}" class="del-wishlist text-center">
                                                    <svg class="product-list-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20.9997 6.72998C20.9797 6.72998 20.9497 6.72998 20.9197 6.72998C15.6297 6.19998 10.3497 5.99998 5.11967 6.52998L3.07967 6.72998C2.65967 6.76998 2.28967 6.46998 2.24967 6.04998C2.20967 5.62998 2.50967 5.26998 2.91967 5.22998L4.95967 5.02998C10.2797 4.48998 15.6697 4.69998 21.0697 5.22998C21.4797 5.26998 21.7797 5.63998 21.7397 6.04998C21.7097 6.43998 21.3797 6.72998 20.9997 6.72998Z" fill="#FF0505"></path>
                                                        <path d="M8.49977 5.72C8.45977 5.72 8.41977 5.72 8.36977 5.71C7.96977 5.64 7.68977 5.25 7.75977 4.85L7.97977 3.54C8.13977 2.58 8.35977 1.25 10.6898 1.25H13.3098C15.6498 1.25 15.8698 2.63 16.0198 3.55L16.2398 4.85C16.3098 5.26 16.0298 5.65 15.6298 5.71C15.2198 5.78 14.8298 5.5 14.7698 5.1L14.5498 3.8C14.4098 2.93 14.3798 2.76 13.3198 2.76H10.6998C9.63977 2.76 9.61977 2.9 9.46977 3.79L9.23977 5.09C9.17977 5.46 8.85977 5.72 8.49977 5.72Z" fill="#FF0505"></path>
                                                        <path d="M15.2104 22.7501H8.79039C5.30039 22.7501 5.16039 20.8201 5.05039 19.2601L4.40039 9.19007C4.37039 8.78007 4.69039 8.42008 5.10039 8.39008C5.52039 8.37008 5.87039 8.68008 5.90039 9.09008L6.55039 19.1601C6.66039 20.6801 6.70039 21.2501 8.79039 21.2501H15.2104C17.3104 21.2501 17.3504 20.6801 17.4504 19.1601L18.1004 9.09008C18.1304 8.68008 18.4904 8.37008 18.9004 8.39008C19.3104 8.42008 19.6304 8.77007 19.6004 9.19007L18.9504 19.2601C18.8404 20.8201 18.7004 22.7501 15.2104 22.7501Z" fill="#FF0505"></path>
                                                        <path d="M13.6601 17.25H10.3301C9.92008 17.25 9.58008 16.91 9.58008 16.5C9.58008 16.09 9.92008 15.75 10.3301 15.75H13.6601C14.0701 15.75 14.4101 16.09 14.4101 16.5C14.4101 16.91 14.0701 17.25 13.6601 17.25Z" fill="#FF0505"></path>
                                                        <path d="M14.5 13.25H9.5C9.09 13.25 8.75 12.91 8.75 12.5C8.75 12.09 9.09 11.75 9.5 11.75H14.5C14.91 11.75 15.25 12.09 15.25 12.5C15.25 12.91 14.91 13.25 14.5 13.25Z" fill="#FF0505"></path>
                                                    </svg>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab" tabindex="0">
                                <div class="wishlist_inner_txt">
                                    
                                    @foreach($recentlyViewedData as $recentlyViewed)

                                        @php
                                        $product = $recentlyViewed->getProduct;
                                        if(empty($product?->sku)){
                                            continue;
                                        }
                                        @endphp
                                        
                                        <div class="wishlist_inner_txt_box">
                                            <div class="wishlist_des">
                                                <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}" class="wishlist_title_pro">{{ $product?->name }}</a>
                                                <span style="float:right;">
                                                    <a class="wishlist-list wish" href="javascript:void(0);" title="" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path><use xlink:href="#wish"></use></svg></a>
                                                </span> 
                                            </div>

                                            <div class="wishlist_img">
                                                <a href="{{ env('WEBSITE_URL') .'product/'. productSlug($product->name) . '.html/' . productSlug($product->sku) }}">
                                                <img src="{{ $product?->images['first']}}" alt="product image">
                                                </a>
                                            </div>
                                            <div class="wishlist_price_box">
                                                <span class="regular-price">{{ productDisplayPrice($product->selling_price)['amount']}}</span>
                                                <span class="old-price">
                                                    @if ($product->discount_type == 'flat' || $product->discount_type == 'percentage')
                                                        <del>{{ productDisplayPrice($product->buying_price)['amount'] }}</del>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection