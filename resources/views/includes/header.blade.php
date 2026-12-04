<div class="main_header_top">
    <div class="header_main">
      <div class="head_logo">
        @php
            $siteLogo = \App\Models\Setting::where('key','Site.logo')->first();
        @endphp	
        <div class="main_logo_icon"> <img src="{{ asset('assets/front/images/favicon2.png') }}" alt=""> </div> <a
          href="{{ url('') }}" title="Divinity Jewels India"> 
          <img class="main_logo" src="{{ asset('assets/front/images/divinity-main-logo.png') }}" alt="logo">
          <!-- <img class="main_logo" src="{{ env('WEBSITE_URL').'uploads/settings/'.@$siteLogo->value }}" alt="logo"> -->
         </a>
      </div>
      <section class="display-mobile-only flex-grow-1">
        <div class="d-flex align-items-center">
          <div class="menu pb-header"> <a class="px-0" href="javascript:void(0);">
              <div class="custom-img"> <img src="{{ asset('assets/front/images/search_di.png') }}" alt="Find-Store"
                  class="find-store-icon search-icon"> </div>
            </a> </div> <!-- HAMBURGER --> <button class="menu-toggle" id="menuToggle"> <span></span> <span></span>
            <span></span> </button>
        </div>
      </section>
      <!--HEADER SEARCH  -->
      <div class="header-search d-xl-block d-none">
        <form action="{{ url('category/search') }}" method="GET" id="searchForm">
          <input class="search" id="topCommnSearch" placeholder="" value="{{ request()->q ?? '' }}" name="q" type="text">
          <div class="rotating_search_text" @if(!empty(request()->q)) style="opacity: 0; visibility: hidden;" @endif>
            Search for
            <div class="slidingVertical">
              <span>Rings</span>
              <span>Under 20k Earrings</span>
              <span>Minimalist Mangalsutra</span>
              <span>Officewear Pendants</span>
              <span>Trendy Jewellery</span>
            </div>
          </div>
          </form>
        </div>
      <script>
        document.querySelector('.search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('searchForm').submit();
            }
        });
        </script>
      <!--  -->
      <div class="top-navbar-right">
        <div class="menu pb-header"> <a class="px-0" href="javascript:void(0);">
            <div class="custom-img"> <img src="{{ asset('assets/front/images/search_di.png') }}" alt="Find-Store"
                class="find-store-icon search-icon"> </div>
          </a> </div>
        <div class="menu wishlist-nav-icon"> <a class="px-0 whishlist-login" href="{{ url('') }}/wishlist">
            <div class="custom-img display-lg"> <img src="{{ asset('assets/front/images/heart_di.png') }}" alt="wishlist"
                class="wishlistmenu-icon"> </div>
            <div class="wishlist-count">0</div>
          </a> </div>
        <div class="menu account display-lg"> <a class="px-0 login-menu" href="{{ url('') }}/login">
            <div class="custom-img"> <img class="pf-user" src="{{ asset('assets/front/images/user_di.png') }}" alt="Login Icon">
            </div>
          </a> </div>
        <div class="search p-0">
          <div class="minicart display-lg">
            <div class="minicart-total hide-link-med menu cart-icon" data-name="MiniCart"> <a class="minicart-link px-0"
                id="cartButton" href="javascript:void(0);">
                <div class="custom-img display-lg"> <img src="{{ asset('assets/front/images/cart_di.png') }}" class="cart-icon-img"
                    alt="cart"> </div>
                <div class="cart-count minicart-quantity cart_list_top">1</div>
              </a> </div>
          </div>
        </div>
      </div>
    </div> 
    
    @include('includes.main_menu')
  </div>

  
