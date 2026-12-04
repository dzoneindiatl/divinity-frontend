<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Laravel') }}</title>
  @php $favLogo = \App\Models\Setting::where('key','Site.fav_icon')->first(); @endphp	
  <link rel="icon" type="image/x-icon" href="{{ env('WEBSITE_URL').'uploads/settings/'.@$favLogo->value }}">

  <link rel="stylesheet" href="{{ asset('assets/front/css/all.min.css') }}">
  <link href="{{ asset('assets/front/css/bootstrap.min.css') }} rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/front/css/aos.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/style.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/developer.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('assets/front/css/slick.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/front/css/swiper-bundle.min.css') }}"
  <link rel="stylesheet" href="{{ asset('assets/front/css/jquery.flipster.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/front/css/toastr.min.css') }}">

  <link rel="stylesheet" href="{{ asset('assets/front/css/responsive.css') }}">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@300" />

  <script type="text/javascript">
    var isLoggedIn = @json(Auth::check());
    var loginUrl = @json(route('login'));
    var addToWish = @json(route('addwish'));
    var wishlistUrl = @json(route('user.wishlist'));
    var addToCart = "{{ url('') }}/add-to-cart";
    var getCartItem = @json(route('user.get-cart-items'));
    var newsletterSubscribe = "{{ url('') }}/newsletter/subscribe";
    var checkoutUrl = "{{ url('') }}/checkout";
    var applyCouponURL = "{{ url('') }}/apply-coupons";
    var currencySymbol = 'â‚¹'
  </script>
</head>
<body data-aos-easing="ease" data-aos-duration="1200" data-aos-delay="0">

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
    <script src="{{ asset('assets/front/js/wishlist.js') }}?v={{ filemtime(public_path('assets/front/js/wishlist.js')) }}"></script>

    @stack('scripts')

    @include('includes.footer_scripts')

    </body>
</html>