@extends('layouts.app')
@section('content')
    <section class="banner-section">
        <div class="banner-inner">
            <div class="container">
                <div class="banner-text">
                    <h1>Order Success</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Order Success</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="order-success section-space">
        <div class="container">
            <div class="order-place-sec">
                <div class="order-place-l">
                    <figure>
                        <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                            width="100" height="100" x="0" y="0" viewBox="0 0 48 48"
                            style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                            <g>
                                <path fill="#ffc127"
                                    d="m40.335 37.3-2.16-21.6A2.989 2.989 0 0 0 35.19 13H8.81a2.989 2.989 0 0 0-2.985 2.7l-2.16 21.6A7 7 0 0 0 10.63 45h22.74a7 7 0 0 0 6.965-7.7z"
                                    opacity="1" data-original="#ffc127"></path>
                                <g fill="#ee4d2d">
                                    <circle cx="14" cy="17" r="2" fill="#ee4d2d" opacity="1"
                                        data-original="#ee4d2d"></circle>
                                    <circle cx="30" cy="17" r="2" fill="#ee4d2d" opacity="1"
                                        data-original="#ee4d2d"></circle>
                                    <path
                                        d="M30 18a1 1 0 0 1-1-1v-5a7 7 0 0 0-14 0v5a1 1 0 0 1-2 0v-5a9 9 0 0 1 18 0v5a1 1 0 0 1-1 1z"
                                        fill="#ee4d2d" opacity="1" data-original="#ee4d2d"></path>
                                    <circle cx="34" cy="34" r="11" fill="#ee4d2d" opacity="1"
                                        data-original="#ee4d2d"></circle>
                                </g>
                                <path fill="#ffffff"
                                    d="M33 38a1 1 0 0 1-.707-.293l-3-3a1 1 0 0 1 1.414-1.414L33 35.586l5.293-5.293a1 1 0 0 1 1.414 1.414l-6 6A1 1 0 0 1 33 38z"
                                    opacity="1" data-original="#ffffff"></path>
                            </g>
                        </svg>
                    </figure>
                    <figcaption>
                        <h4>Order Placed Successfuly</h4>
                        <h5>Hey {{ auth()->user()->name }}</h5>
                        <p>We've got your order! We'll keep you updated once your order ships. Please find your order details below.</p>
                        <p>Visit the <b>My Orders</b> section to get further updates about your order.</p>
                        </br>
                        <p style="font-size:16px"><b>Thank you for shopping with us!</b></p>
                    </figcaption>
                </div>
                <div class="order-place-r">
                    <a href="{{ route('home.index') }}" class="btn btn-primary">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>
@endsection

<script>
   var oldCartItems = localStorage.getItem('oldCartItems');
    localStorage.setItem('cartItems', oldCartItems);
    localStorage.setItem('oldCartItems', JSON.stringify([]));
    console.log('cart : ', localStorage.getItem('cartItems'));
</script>
