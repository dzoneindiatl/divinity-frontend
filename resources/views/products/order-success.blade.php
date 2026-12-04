@extends('layouts.app')
@section('content')
    <style>
        .order-success-overlay {
            position: fixed;
            inset: 0;
            z-index: 11000;
            display: grid;
            place-items: center;
            padding: 20px;
            background: rgba(25, 19, 38, .68);
            backdrop-filter: blur(7px);
            animation: order-overlay-in .25s ease-out both;
        }

        .order-success-popup {
            width: min(100%, 480px);
            padding: 40px 34px 32px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 24px;
            background: linear-gradient(145deg, #fff 0%, #fbf8ff 100%);
            box-shadow: 0 24px 80px rgba(13, 8, 24, .3);
            text-align: center;
            animation: order-popup-in .4s cubic-bezier(.2, .8, .2, 1) both;
        }

        .order-success-icon {
            display: grid;
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(145deg, #7d48c6, #552697);
            box-shadow: 0 10px 24px rgba(98, 48, 164, .28);
            color: #fff;
        }

        .order-success-eyebrow {
            margin: 0 0 8px;
            color: #7040ac;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .order-success-popup h2 {
            margin: 0 0 10px;
            color: #21172e;
            font-size: clamp(25px, 6vw, 32px);
            font-weight: 700;
        }

        .order-success-popup-copy {
            margin: 0 auto 22px;
            max-width: 360px;
            color: #625b6c;
            line-height: 1.6;
        }

        .order-success-order-number {
            margin: 0 0 20px;
            padding: 13px 18px;
            border: 1px solid #e8def5;
            border-radius: 14px;
            background: #f7f1ff;
        }

        .order-success-order-number span {
            display: block;
            margin-bottom: 4px;
            color: #786a88;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
        }

        .order-success-order-number strong {
            color: #4d2581;
            font-size: 18px;
        }

        .order-success-countdown {
            margin: 0 0 18px;
            color: #6d6576;
            font-size: 14px;
        }

        .order-success-countdown strong {
            color: #52268a;
        }

        .order-success-progress {
            height: 5px;
            margin-bottom: 22px;
            overflow: hidden;
            border-radius: 99px;
            background: #e9e1f1;
        }

        .order-success-progress span {
            display: block;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #9a6bd0, #53258b);
            transition: width 1s linear;
        }

        .order-success-home-link {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            padding: 0 25px;
            border-radius: 999px;
            background: linear-gradient(100deg, #7543b5, #512585);
            box-shadow: 0 8px 18px rgba(83, 39, 137, .2);
            color: #fff !important;
            font-weight: 700;
            text-decoration: none !important;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .order-success-home-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(83, 39, 137, .28);
        }

        @keyframes order-overlay-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes order-popup-in {
            from { opacity: 0; transform: translateY(14px) scale(.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 480px) {
            .order-success-popup {
                padding: 32px 22px 26px;
                border-radius: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .order-success-overlay,
            .order-success-popup {
                animation: none;
            }
        }
    </style>

    <div class="order-success-overlay" role="dialog" aria-modal="true" aria-labelledby="order-success-popup-title">
        <div class="order-success-popup">
            <div class="order-success-icon" aria-hidden="true">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none">
                    <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="order-success-eyebrow">Order confirmed</p>
            <h2 id="order-success-popup-title">Thank you, {{ $orderCustomerName }}!</h2>
            <p class="order-success-popup-copy">Your order has been placed successfully. We’ll keep you updated as it makes its way to you.</p>
            <div class="order-success-order-number">
                <span>ORDER NUMBER</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <p class="order-success-countdown" aria-live="polite">
                Taking you to the homepage in <strong id="order-success-countdown">10</strong> seconds.
            </p>
            <div class="order-success-progress" aria-hidden="true">
                <span id="order-success-progress-bar"></span>
            </div>
            <a class="order-success-home-link" href="{{ route('home.index') }}">Continue shopping</a>
        </div>
    </div>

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
                        <h5>Hey {{ $orderCustomerName }}</h5>
                        <p>We've got your order! We'll keep you updated once your order ships. Please find your order details below.</p>
                        @if($order->user?->is_guest_account)
                            <p>You checked out as a guest. Register later using {{ $order->user->email }} to access this order in your account.</p>
                        @endif
                        @if($order->user?->is_guest_account)
                            <p>After registering with this email address, sign in to view this order and future updates.</p>
                        @else
                            <p>Visit the <b>My Orders</b> section to get further updates about your order.</p>
                        @endif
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

@push('scripts')
<script>
    localStorage.removeItem('cartItems');
    localStorage.removeItem('oldCartItems');
    localStorage.removeItem('coupon_id');
    localStorage.removeItem('coupon_discount');

    (function () {
        var remainingSeconds = 10;
        var countdown = document.getElementById('order-success-countdown');
        var progressBar = document.getElementById('order-success-progress-bar');
        var homeUrl = @json(route('home.index'));

        var countdownTimer = window.setInterval(function () {
            remainingSeconds -= 1;
            countdown.textContent = remainingSeconds;
            progressBar.style.width = (remainingSeconds * 10) + '%';

            if (remainingSeconds <= 0) {
                window.clearInterval(countdownTimer);
                window.location.assign(homeUrl);
            }
        }, 1000);
    })();
</script>
@endpush
