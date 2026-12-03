@extends('layouts.app')

@section('content')


<div id="carouselExampleIndicators" class="carousel slide home_main_slider active" data-bs-ride="carousel">
    <div class="carousel-inner">
      @if(!empty($banners))
        @php $i=1; @endphp
        @foreach($banners as $banner)
        <?php $banner_image_url = asset('uploads/banners/'.$banner->media_url);  ?>
          <div class="carousel-item {{ $i === 1 ? 'active' : '' }}">
            <div class="inner_slide_item">
              <img src="<?php echo $banner_image_url; ?>" alt="{{ $banner->title }}">
            </div>
          </div>
          @php $i++; @endphp
        @endforeach
      @endif
    </div>
    <div class="carousel-thumbnails">
      <button class="thumb-nav-btn thumb-prev" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="prev">
        <span class="material-symbols-outlined">chevron_left</span>
      </button>
      <div class="thumb-list">
        @if(!empty($banners))
          @php $i=1; @endphp
          @foreach($banners as $banner)
          <?php $banner_image_url = asset('uploads/banners/'.$banner->media_url);  ?>
          <button type="button" class="thumb {{ $i === 1 ? 'active' : '' }}" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $i - 1 }}"
            aria-label="Slide {{ $i }}">
            <img src="<?php echo $banner_image_url; ?>" alt="{{ $banner->title }}">
          </button>
          @php $i++; @endphp
          @endforeach
        @endif
      </div>
      <button class="thumb-nav-btn thumb-next" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="next">
        <span class="material-symbols-outlined">chevron_right</span>
      </button>
    </div>
  </div>

  

  
 @if(!empty($collectionCategory))
  <!-- our collection -->
  <div class="best_seller_main">
    <div class="container">
      <div class="gifts_sec_main_head">
        <h2>Our Collection</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
    </div>
    <div class="container" style="position: relative;">
      <div class="showcase-slider swiper">
        <div class="swiper-wrapper">
       
        @foreach($collectionCategory as $collection)
        <?php $collection_image_url = $collection->image;  ?>
          <div class="swiper-slide">
            <a href="{{ route('category.show', $collection->slug) }}">
              <img src="<?php echo $collection_image_url; ?>" alt="{{ $collection->name }}">
            </a>
            <div class="content">
              <h2 style="font-family:sans-serif;font-size:28px;">{{ $collection->name }}</h2>
              <!--<p>{{ substr($collection->description, 0, 100) }}</p>-->
            </div>
          </div>
        @endforeach 
       
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
 @endif
   
 <!-- Newly Launch -->

  <div class="home_sale_main newly-launch-slider-box"  style="display: none;">
    <div class="container">
      <div class="gifts_sec_main_head">
        <h2>Newly Launch</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
        <p>Special discount upto 20% Off</p>
      </div>
    </div>
    <div class="slider-containeraa">
      <div class="home_sale_main_inneraa newly-launch-slider-top">
        
      </div>
    </div>
  </div>

  
@if(!empty($shopbyCategory))
  <!-- SHOP BY CATEGORY -->
  <section class="shop-category">
    <!-- Heading -->
    <div class="section-title">
      <div class="gifts_sec_main_head">
        <h2>Shop By Category</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
      <p style="margin-top: 30px;">So that you don't run out of options to choose from!</p>
    </div>
    <!-- Grid -->
    <div class="category-grid">
          @foreach($shopbyCategory as $shopby)
            <?php $cate_image_url = $shopby->image;  ?>
              <!-- Card 1 -->
              <div class="category-grid-row">
              <div class="home-category-card">
                <div class="category-image">
                  <a href="{{ route('category.show', $shopby->slug) }}">
                      <img src="<?php echo $cate_image_url; ?>" alt="{{  $shopby->name }}">
                  </a>
                </div>
                <div class="category-content">
                  <h3><a href="{{ route('category.show', $shopby->slug) }}" style="font-family: sans-serif">{{  $shopby->name }}</a></h3>
                </div>
              </div>
              </div>
          @endforeach     
    </div>
  </section>
@endif


 <!-- Gifting & More -->
	@if($gifftingCategory)
	<div class="gifts_sec_main">
		<div class="container">
		  <div class="gifts_sec_main_head">
			<h2>Gifting & More</h2>
			<div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
			<!-- <p>Gifts that mark a moment</p> -->
		  </div>
		</div>
		<div class="container">
		  <div class="row">
			@if(!empty($gifftingCategory))
				<div class="col-md-3 aos-init aos-animate 1" data-aos="fade-up" data-aos-duration="1000">
					<div class="gift-left-column">
						@foreach($gifftingCategory as $gifftingSubCategory)
						<?php $cate_image_url = $gifftingSubCategory->image;  ?>
						<div style="margin-bottom: 10px;">
							<figure>
								<a href="{{ route('category.show', $gifftingSubCategory->slug) }}"><img class="img-responsive" alt="{{ $gifftingSubCategory->name }}"
									src="<?php echo $cate_image_url; ?>"></a>
								<h3>{{ $gifftingSubCategory->name }}</h3>
							</figure>
						</div>
						@endforeach
					</div>
				</div>
			@endif

      @if(!empty($gifftingCategory2))
				<div class="col-md-3 aos-init aos-animate 2" data-aos="fade-up" data-aos-duration="1000">
					<div class="gift-right-column">
						@foreach($gifftingCategory2 as $gifftingSubCategory2)
						<?php $cate_image_url = $gifftingSubCategory2->image;  ?>
						<div style="margin-bottom: 10px;">
							<figure>
								<a href="{{ route('category.show', $gifftingSubCategory2->slug) }}"><img class="img-responsive" alt="{{ $gifftingSubCategory2->name }}"
									src="<?php echo $cate_image_url; ?>"></a>
								<h3>{{ $gifftingSubCategory2->name }}</h3>
							</figure>
						</div>
						@endforeach
					</div>
				</div>
			@endif

      @if(!empty($gifftingCategory3))
				<div class="col-md-3 aos-init aos-animate 3" data-aos="fade-up" data-aos-duration="1000">
					<div class="gift-left-column">
						@foreach($gifftingCategory3 as $gifftingSubCategory3)
						<?php $cate_image_url = $gifftingSubCategory3->image;  ?>
						<div style="margin-bottom: 10px;">
							<figure>
								<a href="{{ route('category.show', $gifftingSubCategory3->slug) }}"><img class="img-responsive" alt="{{ $gifftingSubCategory3->name }}"
									src="<?php echo $cate_image_url; ?>"></a>
								<h3>{{ $gifftingSubCategory3->name }}</h3>
							</figure>
						</div>
						@endforeach
					</div>
				</div>
			@endif
			
			@if(!empty($gifftingCategory4))
				<div class="col-md-3 aos-init aos-animate 4" data-aos="fade-up" data-aos-duration="1000">
					<div class="gift-right-column">
						@foreach($gifftingCategory4 as $gifftingSubCategory4)
						<?php $cate_image_url = $gifftingSubCategory4->image2;  ?>
						<div style="margin-bottom: 10px;">
							<figure>
								<a href="{{ route('category.show', $gifftingSubCategory4->slug) }}"><img class="img-responsive" alt="{{ $gifftingSubCategory4->name }}"
									src="<?php echo $cate_image_url; ?>"></a>
								<h3>{{ $gifftingSubCategory4->name }}</h3>
							</figure>
						</div>
						@endforeach
					</div>
				</div>
			@endif

      
			
		  </div>  
		</div>
	  </div>
	@endif


  
    <!-- Divine Idols By Divinity -->
  <div class="home_explore_collection_main">
    <div class="container">
      <div class="gifts_sec_main_head">
        <h2>Divine Idols By Divinity</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
    </div>
    <section class="collection">
      <!-- Slider -->
      <div class="slider">
		<!-- Slide -->
        @if(!empty($idolSubCategory))
        @foreach($idolSubCategory as $idolSubCategory)
        <?php $idolsubcat_image_url = $idolSubCategory->image;  ?>
        <div class="slide" style="background-image:url('<?php echo $idolsubcat_image_url; ?>')">
          <a href="{{ route('category.show',['idols', $idolSubCategory->slug]) }}" >
          <div class="content">
            <h2>{{ $idolSubCategory->name }}</h2>
            <p>
              <?php 
                  $string = substr($idolSubCategory->description,0,100);
                  $string = substr($string,0,strrpos($string," "));
                  echo  trim($string);
                ?>
              </p>
          </div>
          </a>
        </div>
        @endforeach
        @endif
		<!-- Slide -->
      </div>
      <!-- Navigation -->
      <section class="collection-nav">
        <div class="nav-btn prev">
          <span class="material-symbols-outlined">
            arrow_back_ios
          </span>
        </div>
        <!-- Button -->
        <div class="shop-btn">
          <a href="#">SHOP NOW!</a>
        </div>
        <div class="nav-btn next">
          <span class="material-symbols-outlined">
            arrow_forward_ios
          </span>
        </div>
      </section>
    </section>
  </div>


  <!-- Divinity Luxe Article -->
  @if(!empty($divinityLuxeArticleProduct))
  <section class="category-wrapper">
    <div class="container">
      <div class="gifts_sec_main_head">
        <h2>Divinity Luxe Article</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
    </div>
    <div class="category-grid ">

    
        @foreach($divinityLuxeArticleProduct as $divinityLuxe)
        <?php 
        $frontProductImage = $divinityLuxe->frontProductImage->first();
        $product_fron_image_url = @$frontProductImage->graphic ?? 'assets/front/images/default-product.webp';
        ?>
          <div class="category-card tw-translate-plus">
            <a href="{{ route('product-detail', ['product',$divinityLuxe->name, $divinityLuxe->sku]) }}">
              <img src="{{ asset('uploads/products/' . $product_fron_image_url) }}" alt="{{ $divinityLuxe->name }}">
              <div class="category-title">{{ $divinityLuxe->name }}</div>
            </a>
          </div>
        @endforeach 
     
      
    </div>
  </section>
 @endif


    <!-- For Every You -->
    <section class="collection-section">
      <!-- Heading -->
      <div class="gifts_sec_main_head">
        <h2>For Every You</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
      <!-- Collection Cards -->
      <div class="collection-grid">
        <!-- Him -->
        <div class="collection-card him">
          <div class="card-content">
            <div class="icon">♔</div>
            <h3>For Him</h3>
            <p>Elegant silver styles crafted for modern men.</p>
            <a href="#" class="card-btn">
              Explore Now
              <span class="material-symbols-outlined">
                arrow_forward
              </span>
            </a>
          </div>
          <div class="card-image">
            <img src="{{ asset('assets/front/images/he-image.png') }}" alt="">
          </div>
        </div>
        <!-- Her -->
        <div class="collection-card her">
          <div class="card-content">
            <div class="icon">❀</div>
            <h3>For Her</h3>
            <p>Timeless jewellery designed to celebrate elegance.</p>
            <a href="#" class="card-btn">
              Explore Now
              <span class="material-symbols-outlined">
                arrow_forward
              </span>
            </a>
          </div>
          <div class="card-image">
            <img src="{{ asset('assets/front/images/she-image.png') }}" alt="">
          </div>
        </div>
        <!-- Kids -->
        <div class="collection-card kids">
          <div class="card-content">
            <div class="icon">🧸</div>
            <h3>For Kids</h3>
            <p>Little sparkling treasures made with love & care.</p>
            <a href="#" class="card-btn">
              Explore Now
              <span class="material-symbols-outlined">
                arrow_forward
              </span>
            </a>
          </div>
          <div class="card-image">
            <img src="{{ asset('assets/front/images/kid-image.png') }}" alt="">
          </div>
        </div>
      </div>
      <!-- Features -->
      <div class="feature-grid">
        <!-- Feature -->
        <div class="feature-card">
          <div class="feature-icon">
            <span class="material-symbols-outlined">
              workspace_premium
            </span>
          </div>
          <div>
            <h4>925 Fine Silver</h4>
            <p>Pure authentic jewellery crafted with timeless perfection.</p>
          </div>
        </div>
        <!-- Feature -->
        <div class="feature-card">
          <div class="feature-icon">
            <span class="material-symbols-outlined">
              verified_user
            </span>
          </div>
          <div>
            <h4>6-Month Warranty</h4>
            <p>Assurance you can trust with every sparkling purchase.</p>
          </div>
        </div>
        <!-- Feature -->
        <div class="feature-card">
          <div class="feature-icon">
            <span class="material-symbols-outlined">
              diamond
            </span>
          </div>
          <div>
            <h4>Lifetime Plating</h4>
            <p>Luxury shine that lasts beautifully for years to come.</p>
          </div>
        </div>
        <!-- Feature -->
        <div class="feature-card">
          <div class="feature-icon">
            <span class="material-symbols-outlined">
              local_shipping
            </span>
          </div>
          <div>
            <h4>Easy Returns</h4>
            <p>Hassle-free return experience for stress-free shopping.</p>
          </div>
        </div>
      </div>
    </section>

  
  <!-- Our Best Selling -->
  <div class="caratlane_collection_main our-best-selling-slider-box" style="display: none;">
    <div class="gifts_sec_main_head">
      <h2>Our Best Selling</h2>
      <div class="heading-border">
	  <img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt="">
	  </div>
    </div>
    <div class="our-best-selling-slider-bottem">      

      </div>
    </div>
  </div>

 <!-- Explore by Category -->
 @if(!empty($expolreByCategory))
  <div class="home_category_main">
    <div class="container">
      <div class="gifts_sec_main_head">
        <h2>Explore by Category</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
      </div>
    </div>
    <div class="container">
      <div class="home_category_main_inner">

        <div class="home_category_main_inner_img">
          @if(!empty($expolreByCategory))
          <?php $i=0; ?>
          @foreach($expolreByCategory as $exploreBy)
          <?php $exploreby_image_url = $exploreBy->image;  $i++; ?>
          <div class="home_category_hover" data-content="{{ $exploreBy->slug }}" <?php if($i > 1) { echo 'style="display: none;"'; } ?>>
            <div class="background-transparent">
              <a href="{{ route('category.show', $exploreBy->slug) }}" class="img-box">
                <img class="img" src="{{ $exploreby_image_url }}" alt="{{ $exploreBy->name }}">
                <img class="img2" src="{{ $exploreby_image_url }}" alt="{{ $exploreBy->name }}">
                <span class="btn">Explore Now</span>
              </a>
            </div>
          </div>
          @endforeach 
          @endif
        </div>

        <div class="home_category_middle_txt">
          @if(!empty($expolreByCategory))
          <?php $i=0; ?>
          @foreach($expolreByCategory as $exploreBy)
          <?php $exploreby_thumb_image_url = $exploreBy->thumbnail_image;  $i++; ?>
          <div class="rings_wrapper items <?php if($i==1) { echo 'active'; } ?>" data-tab="{{ $exploreBy->slug  }}" >
            <h2>
              <a href="javascript:void(0);">
                <span class="menu-thumbnail"><img src="{{ $exploreby_thumb_image_url }}" alt="{{ $exploreBy->name }}" /></span>
                {{ $exploreBy->name; }}
              </a>
            </h2>
          </div>
          @endforeach 
          @endif
        </div>

        <div class="home_category_main_inner_img2">
          @if(!empty($expolreByCategory))
          <?php $i=0; ?>
          @foreach($expolreByCategory as $exploreBy)
          <?php $exploreby_image_url = $exploreBy->image;  $i++; ?>
          <div class="home_category_hover" data-content="{{ $exploreBy->slug }}" <?php if($i > 1) { echo 'style="display: none;"'; } ?>>
            <div class="background-transparent">
              <a href="{{ route('category.show', $exploreBy->slug) }}" class="img-box">
                <img class="img" src="{{ $exploreby_image_url }}" alt="{{ $exploreBy->name }}">
                <img class="img2" src="{{ $exploreby_image_url }}" alt="{{ $exploreBy->name }}">
                <span class="btn">Explore Now</span>
              </a>
            </div>
          </div>
          @endforeach 
          @endif
        </div>

      </div>
    </div>
  </div>
 @endif


  <!-- Shop By Purpose -->
    @if(!empty($shopByPurposeCategory))
  <section class="shop-bond-section">
    <div class="container">
      <div class="section-heading">
        <div class="gifts_sec_main_head">
          <h2>Shop By Purpose</h2>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
          <p style="margin-top: 30px;">Celebrate the beautiful relationships that make life special.</p>
        </div>
      </div>
      <div class="bond-grid">
        <!-- Card -->
       
        @foreach($shopByPurposeCategory as $shopByPurpose)
        <?php $subcategory_image_url = $shopByPurpose->image;  ?>
        <a href="{{ route('category.show', $shopByPurpose->slug) }}" class="bond-card">
          <div class="bond-image">
            <img src="<?php echo $subcategory_image_url; ?>" alt="{{ $shopByPurpose->name }}">
          </div>
          <div class="bond-content">
            <div class="bond-icon">♡</div>
            <div class="d-flex align-items-center gap-4 justify-content-center">
              <h3>{{ $shopByPurpose->name }}</h3>
              <span class="arrow">→</span>
            </div>
          </div>
        </a>
        @endforeach
       
        <!-- Card -->
        
      </div>
    </div>
  </section>
   @endif
  
  <!-- SHOP BY Range ----------------------------------------->
    <section class="shop-color-section">
      <!-- Top Pills -->
      <section class="gift-card-section">
        <div class="gift-card-wrapper">
            
        <!--CARD -->
          <div class="gift-card-item active">
              <div class="gift-icon">
                <i class="fa-solid fa-gift"></i>
              </div>
              <span class="gift-divider"></span>
              <h3>Under ₹999</h3>
              <span class="gift-divider"></span>
              <p>Stylish beauties under ₹999</p>
              <a href="{{ route('home.pricerange', 999) }}">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
          </div>        
          <!-- CARD -->
          <div class="gift-card-item">
              <div class="gift-icon">
                <i class="fa-solid fa-gift"></i>
              </div>
              <span class="gift-divider"></span>
              <h3>Under ₹1999</h3>
              <span class="gift-divider"></span>
              <p>Stylish beauties under ₹1999</p>
              <a href="{{ route('home.pricerange', 1999) }}">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
          </div>
          <!-- CARD -->
          <div class="gift-card-item">
              <div class="gift-icon">
                <i class="fa-solid fa-tag"></i>
              </div>
              <span class="gift-divider"></span>
              <h3>Under ₹4999</h3>
              <span class="gift-divider"></span>
              <p>Curated picks under ₹4999</p>
              <a href="{{ route('home.pricerange', 4999) }}">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
          </div>
          <!-- ACTIVE CARD -->
          <div class="gift-card-item">
              <div class="gift-icon">
                <i class="fa-solid fa-gift"></i>
              </div>
              <span class="gift-divider"></span>
              <h3>Under ₹9999</h3>
              <span class="gift-divider"></span>
              <p>Designed picks under ₹9999</p>
              <a href="{{ route('home.pricerange', 9999) }}">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
          </div>
        
        <!-- CARD -->
        {{-- <div class="gift-card-item">
            <div class="gift-icon">
              <i class="fa-solid fa-gift"></i>
            </div>
            <span class="gift-divider"></span>
            <h3>Under ₹19999</h3>
            <span class="gift-divider"></span>
            <p>Elegant gifts for your special ones</p>
            <a href="{{ route('home.pricerange', 19999) }}">
              <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>--}}
		  </div>
        <!-- CARD -->
    </section>
<!-- SHOP BY Range ----------------------------------------->

      <!-- Heading -->
 @if(!empty($jewellerySubCategory))
      <div class="section-heading">
        <div class="mini-title">
          <span></span>
          SHOP BY PRICE
          <span></span>
        </div>
        <h2>Crafted In Every Tone</h2>
        <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
        <p>Timeless finishes. Unmatched beauty.</p>
      </div>
      <!-- Cards -->
      <div class="gift-card-wrapper">
        <!-- Card -->
       
        @foreach($jewellerySubCategory as $subcategory)
        <?php $subcategory_image_url = $subcategory->image;  ?>
        <div class="color-card silver">
          <div class="card-badge">
            ✦ PURE 999 SILVER
          </div>
          <div class="card-image">
            <a href="{{ route('category.show', ['jewellery',$subcategory->slug]) }}" >
              <img src="<?php echo $subcategory_image_url; ?>" alt="{{ $subcategory->name }}">
            </a>
          </div>
          <div class="card-content">
            <div class="bottom-icon"></div>
            <h3 style="font-family: sans-serif">{{ $subcategory->name }}</h3>
            <p>{{ substr($subcategory->description, 0, 100) }}...</p>
          </div>
        </div>
        <!-- Card -->
        @endforeach
      
      </div>
        @endif
    </section>

    
    <div class="instagram_inner_sec">
      <div class="container">
        <div class="gifts_sec_main_head">
          <h2>Our Instagram Feed</h2>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
        </div>
      </div>
      <div class="container">
        <div class="instagram_layout_inner">
          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_01.jpeg') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>
          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_02.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>
          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_03.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>


          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_04.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>


                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_07.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_08.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_09.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_010.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_011.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_012.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_013.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_014.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_015.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>

                    <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_016.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>



          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_05.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>
          <!-- Instagram Card -->
          <div class="insta-card">
            <!-- Header -->
            <div class="insta-header">
              <div class="profile-icon">
                <span class="material-symbols-outlined">
                  account_circle
                </span>
              </div>
              <div class="profile-name">
                DivinityJewels
              </div>
            </div>
            <!-- Image -->
            <div class="insta-image">
              <a href="">
                <div class="icon"><img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""></div>
              </a>
              <img src="{{ asset('assets/front/images/insta_06.png') }}" alt="Jewellery">
            </div>
            <!-- Footer -->
            <div class="insta-footer">
              <div class="left-icons">
                <span class="material-symbols-outlined icon-btn favorite">
                  favorite
                </span>
                <span class="material-symbols-outlined icon-btn">
                  chat_bubble
                </span>
                <span class="material-symbols-outlined icon-btn">
                  send
                </span>
              </div>
              <img src="{{ asset('assets/front/images/instagram.png') }}" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- BLOG SECTION -->
     @if(count($blogs) > 0)
    <section class="media-blog-section">
      <div class="container">
        <div class="gifts_sec_main_head">
          <h2>Blog Posts</h2>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
        </div>
      </div>
      <div class="media-blog-wrapper">
        
        @foreach($blogs as $blog)
        <?php $blog_image_url = asset('uploads/banners/'.$blog->media);  ?>
        <!-- CARD -->
        <div class="media-blog-card">
          <div class="media-blog-image">
            <img src="<?php echo $blog_image_url; ?>" alt="{{ $blog->title }}">
          </div>
          <div class="media-blog-content">
            <span>{{ date('M j, Y', strtotime($blog->created_at)) }}</span>
            <h3>{{ $blog->title }}</h3>
            <p><?php echo substr($blog->short_description, 0, 100); ?>...</p>
            <a href="{{ route('blog.detail', $blog->blog_slug) }}">
              Read More
              <i class="fa fa-arrow-right"></i>
            </a>
          </div>
        </div>
        @endforeach
       
      <!-- CARD  -->
        
      </div>
    </section>
     @endif


    <!-- What Our Customers Say -->
      @if(!empty($testimonials))
    <section class="testimonial-section">
      <div class="container">
        <div class="gifts_sec_main_head">
          <h2>What Our Customers Say</h2>
          <div class="heading-border"><img src="{{ asset('assets/front/images/PLP-Flower-Icon.svg') }}" alt=""></div>
        </div>
        <div class="testimonial-grid">
          <!-- CARD  -->
         
          @foreach($testimonials as $testimonial)
          <?php $testimonial_image_url = asset('uploads/testimonials/'.$testimonial->image);  ?>
            <div class="testimonial-card">
              <div class="quote-icon">“</div>
              <p class="review">
                <?php 
                  $string = substr($testimonial->description,0,300);
                  $string = substr($string,0,strrpos($string," "));
                  echo  trim($string);
                ?>
              </p>
              <div class="divider"></div>
              <div class="customer">
                <div class="customer-img">
                  <img src="<?php echo $testimonial_image_url; ?>"
                    alt="<?php echo $testimonial->name; ?>">
                </div>
                <div class="customer-info">
                  <h4><?php echo $testimonial->name; ?></h4>
                  <span>Verified Buyer</span>
                  <div class="stars">
                    ★ ★ ★ ★ ★
                  </div>
                </div>
              </div>
            </div>
          @endforeach
          
          <!-- CARD  -->
        </div>
      </div>
    </section>
    @endif
  @endsection


@push('scripts')
    <script src="{{ asset('assets/front/images/js/home_script.js') }}"></script>
    <script>
    var $sliderget = $.noConflict();
    $sliderget(document).ready(function () {

        loadNewInProductSlider('newly-launch-slider-box','newly-launch-slider-top','new')
        loadProductSlider('our-best-selling-slider-box','our-best-selling-slider-bottem')

    });

    function loadProductSlider(mainBox,sliderBox,type='')
    {
        $sliderget.ajax({
            url: '/newly-launch-products?type='+type,
            type: 'GET',
            success: function(response) {

                let html = '';

                response.products.forEach(function(product) {

                    let frontImage = product.front_product_image?.[0]?.graphic
                        ? '/uploads/products/' + product.front_product_image[0].graphic
                        : '/assets/front/images/default-product.webp';

                    let backImage = product.back_product_image?.[0]?.graphic
                        ? '/uploads/products/' + product.back_product_image[0].graphic
                        : '/assets/front/images/default-product.webp';

                    let discount = product.buying_price - product.selling_price;

                    html += `
                        <div class="collection_inner_box">
                            <div class="collection_inner_box_img">
                                <a href="/product/${product.name}/${product.sku}">
                                    <img class="img-one" src="${frontImage}" alt="">
                                    <img class="img-two" src="${backImage}" alt="">
                                </a>

                                <div class="collection_arrival_seller">
                                    ${
                                        discount > 0
                                        ? `<a href="javascript:void(0)" class="discount">${discount}₹ Off</a>`
                                        : `<a href="javascript:void(0)" class="new">New</a>`
                                    }
                                </div>
                            </div>

                            <div class="collection_inner_box_txt">
                                <h5>${product.name}</h5>

                                <div class="price">
                                    ${
                                        discount > 0
                                        ? `<span>₹${product.selling_price}</span>
                                          <span style="text-decoration:line-through;">₹${product.buying_price}</span>`
                                        : `<span>₹${product.selling_price}</span>`
                                    }
                                </div>

                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:15px;">
                                    <a href="#" class="cart-btn">Add to Cart</a>
                                    <a href="#" class="cart-icon">
                                        <span class="material-symbols-outlined">favorite</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                });

                $sliderget('.'+mainBox).show();
                $sliderget('.'+sliderBox).html(html);

                if ($sliderget('.'+sliderBox).hasClass('slick-initialized')) {
                    $sliderget('.'+sliderBox).slick('unslick');
                }

                $sliderget('.'+sliderBox).slick({
                    slidesToShow: 5,
                    slidesToScroll: 5,
                    autoplay: true,
                    autoplaySpeed: 4000,
                    arrows: true,
                    dots: false,
					responsive: [
						{
							breakpoint: 1400,
							settings: {
								slidesToShow: 4,
								slidesToScroll: 4
							}
						},
						{
							breakpoint: 991,
							settings: {
								slidesToShow: 3,
								slidesToScroll: 3
								
							}
						},
						{
							breakpoint: 600,
							settings: {
								slidesToShow: 2,
								slidesToScroll: 2
							}
						},
						{
							breakpoint: 500,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1
							}
						}
					]
                });
            }
        });
    }

    function loadNewInProductSlider(mainBox,sliderBox,type='')
    {
        $sliderget.ajax({
            url: '/newly-launch-products?type='+type,
            type: 'GET',
            success: function(response) {

                let html = '';

                response.products.forEach(function(product) {

                    let frontImage = product.front_product_image?.[0]?.graphic
                        ? '/uploads/products/' + product.front_product_image[0].graphic
                        : '/assets/front/images/default-product.webp';

                    let backImage = product.back_product_image?.[0]?.graphic
                        ? '/uploads/products/' + product.back_product_image[0].graphic
                        : '/assets/front/images/default-product.webp';

                    let discount = product.buying_price - product.selling_price;

                    html += `
                        <div class="home_sale_box">
                          <span class="newTag"><span>New</span></span>
                          <div class="home_sale_box_img">
                            <a href="/product/${product.name}/${product.sku}" >
                              <img src="${frontImage}" alt="${product.name}">
                            </a>
                          </div>
                          <div class="text-content">
                            <h4>${product.name}</h4>
                            <a href="/product/${product.name}/${product.sku}" >Explore Now
                              <span class="material-symbols-outlined">
                                arrow_right_alt
                              </span>
                            </a>
                          </div>
                        </div>
                    `;
                });

                $sliderget('.'+mainBox).show();
                $sliderget('.'+sliderBox).html(html);

                if ($sliderget('.'+sliderBox).hasClass('slick-initialized')) {
                    $sliderget('.'+sliderBox).slick('unslick');
                }

                $sliderget('.'+sliderBox).slick({
                    slidesToShow: 5,
                    slidesToScroll: 5,
                    autoplay: true,
                    autoplaySpeed: 4000,
                    arrows: true,
                    dots: false,
					responsive: [
						{
							breakpoint: 1400,
							settings: {
								slidesToShow: 4,
								slidesToScroll: 4
							}
						},
						{
							breakpoint: 991,
							settings: {
								slidesToShow: 3,
								slidesToScroll: 3
								
							}
						},
						{
							breakpoint: 600,
							settings: {
								slidesToShow: 2,
								slidesToScroll: 2
							}
						},
						{
							breakpoint: 500,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1
							}
						}
					]
                });
            }
        });
    }
</script>
@endpush