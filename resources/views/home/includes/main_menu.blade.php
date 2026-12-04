<div class="main_menu">
    <ul>
        <li class="sub_menu_main">
            <a href="{{ route('home.index') }}" class="menu_item_main">Home</a>
        </li>
        @if(!empty($all_categories))
            @foreach ($all_categories as $category)
                @php
                    $subcategories = $category->subcategories;
                @endphp
                @if($category->style_type == 1)
                    <!--<li class="sub_menu_main step_first_menu">-->
					<li class="sub_menu_main new_step_img1">
                        <a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                            {{ $category->name }}
                        </a>
                        @if($category->name == 'Idols')
                            <div class="btn_sil_top">999 Silver</div>
                        @endif
                        @if ($subcategories->isNotEmpty())
                            <div class="header_mega_menu">
                                <ul>
                                    {{-- LEFT COLUMN --}}
                                    <!--<li class="left_bg_col">
                                        <ul class="sub-menu-container">
                                            @foreach ($subcategories as $sub)
												<li class="show-nested-sub-menu">
                                                    <a href="{{ route('category.show', $sub->slug) }}"
                                                    class="megamenu-title">
														<img src="{{ $sub->image ?? asset('assets/front/image/pro_img2.jpeg') }}" alt="img" style="width:10%;radius:10%">
                                                        <span>{{ $sub->name }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
										</ul>
                                    </li>-->
									<li class="left_bg_col">
										<div class="megamenu-row" style="display: flex;">
											@foreach ($subcategories->chunk(6) as $chunk)
												<ul class="sub-menu-container">
													@foreach ($chunk as $sub)
														<li class="show-nested-sub-menu">
															<a href="{{ route('category.show', $sub->slug) }}" class="megamenu-title">
																<img src="{{ $sub->image ?? asset('assets/front/image/pro_img2.jpeg') }}" 
																	 alt="img" style="width:10%; border-radius:10%">
																<span>{{ $sub->name }}</span>
															</a>
														</li>
													@endforeach
												</ul>
											@endforeach
										</div>
									</li>
									<li class="left_middle_col">
										<ul class="sub-menu-container">
											<h3>Metals<hr></h3>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Diamond</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Gold</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Silver</a></li>
										</ul>
									</li>
									<li class="left_middle_col">
										<ul class="sub-menu-container">
											<h3>Special <hr></h3>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Weeding</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Festival</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Professional</a></li>
										</ul>
									</li>
									
									<li class="left_middle_col">
										<ul class="sub-menu-container">
											<h3>Range<hr></h3>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Under ₹20K</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Under ₹50K</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Under ₹100K</a></li>
											<li class="show-nested-sub-menu"><a href="" class="megamenu-title">Above ₹100K</a></li>
										</ul>
									</li>
									

                                    {{-- RIGHT COLUMN (OPTIONAL BANNER / IMAGE) --}}
                                    <li class="right_bg_col">
                                        <div class="banner_img-container">
                                            <div class="banner_img">
                                                <img src="{{ $category->image ?? asset('assets/front/image/pro_img1.jpeg') }}" alt="img">
												<p>{{ $category->description }}</p>
												<a href="{{ route('category.show', $category->slug) }}"><div class="gifts_sec_main_head btn btn-primary mt-2"><h6>View More</h6></div></a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    </li>
                @elseif($category->style_type == 2)
                    <li class="sub_menu_main new_step_img1">
                        <a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                            {{ $category->name }}
                        </a>
                        @if($category->name == 'Idols')
                            <div class="btn_sil_top">999 Silver</div>
                        @endif
                        @if ($subcategories->isNotEmpty())
                            <div class="header_mega_menu">
                                <div class="mega_header_menu">
                                    <div class="menu_right_box">
                                        <div class="menu_right_box_inner">
                                            <ul class="menu_right_box_list">
                                                @foreach ($subcategories as $sub)
                                                    <li class="menu_right_box_inner_list">
														<img src="{{ $sub->image ?? asset('assets/front/image/pro_img2.jpeg') }}" 
																	 alt="img" style="width:50%;">
                                                        <a href="{{ route('category.show', $sub->slug) }}">{{ $sub->name }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                            <div class="sub_category_img">
                                                <a href="#"><img src="{{ $category->image ?? asset('assets/front/image/pro_img2.jpeg') }}" alt="img"></a>
                                            </div>
                                            <div class="sub_category_img">
                                                <a href="#"><img src="{{ $category->image2 ?? asset('assets/front/image/pro_img3.jpeg') }}" alt="img"></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </li>
                @elseif($category->style_type == 3)
                    <li class="sub_menu_main new_step_img3">
						<a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                            {{ $category->name }}
                        </a>
                        @if($category->name == 'Idols')
                            <div class="btn_sil_top">999 Silver</div>
                        @endif
                        @if ($subcategories->isNotEmpty())
                            <div class="sub_menu_step_three">
                                <ul>
                                    @foreach ($subcategories as $sub)
                                        <li>
                                            <a href="{{ route('category.show', $sub->slug) }}">
                                            <img class="category-thumbnail" src="{{ $sub->image }}" alt="img"> 
                                            <span class="gift_name">{{ $sub->name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif    
                    </li>
                @elseif($category->style_type == 4)
                    <li class="sub_menu_main new_step_img2">
                        <a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                            {{ $category->name }}
                        </a>
                        @if ($subcategories->isNotEmpty())
                            <div class="sub_menu_step_last">
                                <ul>
                                    @foreach ($subcategories as $sub)
                                        <li class="sub_menu_step_last_menu"><a href="{{ route('category.show', $sub->slug) }}">{{ $sub->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif    
                    </li>
                @else 
                    <li class="sub_menu_main">
                        <a href="{{ route('category.show', $category->slug) }}" class="menu_item_main">
                            {{ $category->name }}
                        </a>
                        @if($category->name == 'Idols')
                            <div class="btn_sil_top">999 Silver</div>
                        @endif
                    </li>
                @endif     
            @endforeach

        @endif
    </ul>
    <div class="menu_mobile_icon_close">
        <img src="{{ asset('assets/front/image/close_icon.svg') }}" alt="img">
    </div>
</div>

<div class="top-navbar-right">
    <div class="menu pb-header">
        <a class="px-0" href="javascript:void(0);">
            <div class="custom-img">
                <img src="{{ asset('assets/front/image/search_di.png') }}" alt="Find-Store" class="find-store-icon search-icon">
            </div>
        </a>
    </div>

    <div class="menu wishlist-nav-icon">
        <a class="px-0 whishlist-login" href="{{route('user.wishlist')}}">
            <div class="custom-img display-lg">
                <img src="{{ asset('assets/front/image/heart_di.png') }}" alt="wishlist" class="wishlistmenu-icon">
            </div>
            <div class="wishlist-count">0</div>
        </a>
    </div>

    <div class="menu account display-lg">
        <a class="px-0 login-menu" href="{{route('login')}}">
            <div class="custom-img">
                <img class="pf-user" src="{{ asset('assets/front/image/user_di.png') }}" alt="Login Icon">
            </div>
        </a>
    </div>

    <div class="search p-0">
        <div class="minicart display-lg">
            <div class="minicart-total hide-link-med menu cart-icon" data-name="MiniCart">
                <a class="minicart-link px-0" id="cartButton" href="javascript:void(0);">
                    <div class="custom-img display-lg">
                        <img src="{{ asset('assets/front/image/cart_di.png') }}" class="cart-icon-img" alt="cart">
                    </div>
                    <div class="cart-count minicart-quantity cart_list_top">0</div>
                </a>
            </div>
        </div>
    </div>
</div>