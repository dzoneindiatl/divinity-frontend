<!DOCTYPE html> <!-- saved from url=(0026)https://divinityjewels.co/ -->
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Divinity Jewels</title>
  <link rel="icon" type="image/x-icon"  href="{{ env('WEBSITE_URL').'uploads/settings/'.@$favLogo->value }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/all.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/bootstrap.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/aos.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/style.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/developer.css') }}?v={{ filemtime(public_path('assets/front/css/developer.css')) }}">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/slick.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/swiper-bundle.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/jquery.flipster.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/toastr.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/responsive.css') }}">
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@300" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/photoswipe@5/dist/photoswipe.css"/>
  <script type="text/javascript">
  var isLoggedIn = @json(Auth::check());
  var loginUrl = @json(route('login'));
  var addToWish = @json(route('addwish'));
  var wishlistUrl = @json(route('user.wishlist'));
  var addToCart = @json(route('user.addToCart'));
  var getCartItem = @json(route('user.get-cart-items'));
  var newsletterSubscribe = @json(route('newsletter.subscribe'));
  var checkoutUrl = @json(route('checkout.index'));
  var applyCouponURL = @json(route('apply.coupon'));
  var currencySymbol = '₹';
  </script>
</head>

<body>

    @include('includes.header')

    @include('includes.flash_message')

    @yield('content')

    @include('includes.footer')

    @include('includes.cart_model')

    

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"></script>
<script src="http://brokensquare.com/Code/jquery-flipster/dist/jquery.flipster.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>

<script src="{{ asset('assets/front/js/toastr.min.js') }}"></script>
<script src="{{ asset('assets/front/js/custom.js') }}"></script>
<script src="{{ asset('assets/front/js/checkouts.js') }}?v={{ filemtime(public_path('assets/front/js/checkouts.js')) }}"></script>
<script src="{{ asset('assets/front/js/wishlist.js') }}?v={{ filemtime(public_path('assets/front/js/wishlist.js')) }}"></script>

@stack('scripts')

@include('includes.footer_scripts')



</body>
</html>