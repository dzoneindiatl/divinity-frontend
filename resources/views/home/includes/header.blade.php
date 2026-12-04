<body data-aos-easing="ease" data-aos-duration="1200" data-aos-delay="0">

    <!-- HEADER -->

  <div class="main_header_top">
    <div class="header_main">
      <div class="head_logo">
         <div class="main_logo_icon">
            <img src="{{ asset('assets/front/images/favicon2.png') }}" alt="">
          </div>
        <a href="{{ url('') }}" title="Divinity Jewels India">
          <img class="main_logo" src="{{ asset('assets/front/images/divinity-main-logo.png') }}" alt="logo">
        </a>
      </div>


      <section class="display-mobile-only flex-grow-1">
        <div class="d-flex align-items-center">
          <div class="menu pb-header">
            <a class="px-0" href="javascript:void(0);">
              <div class="custom-img">
                <img src="{{ asset('assets/front/images/search_di.png') }}" alt="Find-Store" class="find-store-icon search-icon">
              </div>
            </a>
          </div>
          <!-- HAMBURGER -->
          <button class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </section>
      <div class="header-search d-xl-block d-none">
        <input class="search" placeholder="Search you query" type="text">
      </div>



      <div class="top-navbar-right">
        <div class="menu pb-header">
          <a class="px-0" href="javascript:void(0);">
            <div class="custom-img">
              <img src="{{ asset('assets/front/images/search_di.png') }}" alt="Find-Store" class="find-store-icon search-icon">
            </div>
          </a>
        </div>
        <div class="menu wishlist-nav-icon">
          <a class="px-0 whishlist-login" href="{{ url('') }}/wishlist">
            <div class="custom-img display-lg">
              <img src="{{ asset('assets/front/images/heart_di.png') }}" alt="wishlist" class="wishlistmenu-icon">
            </div>
            <div class="wishlist-count">0</div>
          </a>
        </div>

        <div class="menu account display-lg">
          <a class="px-0 login-menu" href="{{ url('') }}/login">
            <div class="custom-img">
              <img class="pf-user" src="{{ asset('assets/front/images/user_di.png') }}" alt="Login Icon">
            </div>
          </a>
        </div>

        <div class="search p-0">
          <div class="minicart display-lg">
            <div class="minicart-total hide-link-med menu cart-icon" data-name="MiniCart">
              <a class="minicart-link px-0" id="cartButton" href="javascript:void(0);">
                <div class="custom-img display-lg">
                  <img src="{{ asset('assets/front/images/cart_di.png') }}" class="cart-icon-img" alt="cart">
                </div>
                <div class="cart-count minicart-quantity cart_list_top">1</div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>


  <div id="carouselExampleIndicators" class="carousel slide home_main_slider active" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="inner_slide_item">
          <img src="{{ asset('assets/front/images/banner-1.png') }}" alt="slide 1">
        </div>
      </div>
      <div class="carousel-item">
        <div class="inner_slide_item">
          <img src="{{ asset('assets/front/images/banner-2.png') }}" alt="slide 2">
        </div>
      </div>
      <div class="carousel-item">
        <div class="inner_slide_item">
          <img src="{{ asset('assets/front/images/banner-1.png') }}" alt="slide 3">
        </div>
      </div>
      <div class="carousel-item">
        <div class="inner_slide_item">
          <img src="{{ asset('assets/front/images/banner-2.png') }}" alt="slide 4">
        </div>
      </div>

    </div>
    <div class="carousel-thumbnails">
      <button class="thumb-nav-btn thumb-prev" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="prev">
        <span class="material-symbols-outlined">chevron_left</span>
      </button>
      <div class="thumb-list">
        <button type="button" class="thumb active" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
          aria-label="Slide 1">
          <img src="{{ asset('assets/front/images/banner-1.png') }}" alt="Slide 1">
        </button>
        <button type="button" class="thumb" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
          aria-label="Slide 2">
          <img src="{{ asset('assets/front/images/banner-2.png') }}" alt="Slide 2">
        </button>
        <button type="button" class="thumb" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
          aria-label="Slide 3">
          <img src="{{ asset('assets/front/images/banner-1.png') }}" alt="Slide 3">
        </button>
        <button type="button" class="thumb" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3"
          aria-label="Slide 4">
          <img src="{{ asset('assets/front/images/banner-2.png') }}" alt="Slide 4">
        </button>
      </div>
      <button class="thumb-nav-btn thumb-next" type="button" data-bs-target="#carouselExampleIndicators"
        data-bs-slide="next">
        <span class="material-symbols-outlined">chevron_right</span>
      </button>
    </div>
  </div>

  <!--  -->