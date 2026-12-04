@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">My Orders</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="profile_inner_main">
	<div class="container">
		<div class="profile_inner_main_inner">

            @include('includes.user_left_menu', ['current_tab' => 'orders'])

            <div class="profile_right_sec">
                <div class="profile_right_sec_wishlist">
                        <div class="tab-content" id="nav-tabContent" style="overflow:scroll;max-height:600px">
                            <!-- Single Tab Content Start -->
                            <div class="tab-pane fade show active" id="orders" role="tabpanel">
                                <div class="myaccount-content">
                                    <h3>My Orders</h3>
                                    <div class="order-list-profile mt-20">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="home-tab"
                                                    data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                    role="tab" aria-controls="home" aria-selected="true">Current Order
                                                    ({{$active_orders_count}})</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                    data-bs-target="#profile" type="button" role="tab"
                                                    aria-controls="profile" aria-selected="false">Delivered Order
                                                    ({{$delivered_orders_count}})</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                                    data-bs-target="#contact" type="button" role="tab"
                                                    aria-controls="contact" aria-selected="false">Cancelled Order
                                                    ({{$cancelled_orders_count}})</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="home" role="tabpanel"
                                                aria-labelledby="home-tab">
                                                @if(!empty($active_orders))
                                                    @foreach($active_orders as $active_order)
                                                        <div class="order-list">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div class="product-img">
                                                                        <img src="{{ @$active_order['product_image'][0] }}"
                                                                            width="100%" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-10">
                                                                    <div class="active-order-list">
                                                                        <h5>{{ @$active_order['product_name'] }}
                                                                            <span class="delevery-status"><?php echo ucwords($active_order['status']); ?></span>
                                                                        </h5>
                                                                        <p class="order-date mt-10">Ordered on: {{ \Carbon\Carbon::parse($active_order['created_at'])->format('d M Y') }}</p>
                                                                        <!-- <h4 class="rate-order mt-10">₹{{$active_order['total']}}</h4> -->
                                                                        <h4 class="rate-order mt-10">₹{{$active_order['total']}}</h4>
                                                                        <p class="delevery-date mt-10">Arriving on Feb
                                                                            16, 2022 &nbsp; <a href="#"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#track-order{{$active_order['id']}}"
                                                                                class="track-order">View Detail</a></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php if($active_order['id']==24){
                                                            // @dd($active_order);
                                                        } ?>
                                                        <div class="modal" id="track-order{{$active_order['id']}}">
                                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">

                                                                        <button type="button" class="close"
                                                                            data-bs-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <!-- product details inner end -->
                                                                        <h4 class="order-head">Order details</h4>
                                                                        <div class="edit-account">
                                                                            <div class="row">
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="order-list">
                                                                                        <div class="row">
                                                                                            <div class="col-md-3">
                                                                                                <div class="product-img">
                                                                                                    <img src="{{ @$active_order['product_image'][0] }}"
                                                                                                        width="100%" />
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-9">
                                                                                                <div class="active-order-list">
                                                                                                    <h5>{{$active_order['product_name']}}</h5>
                                                                                                    <p class="order-date mt-2">Ordered on:
                                                                                                        {{ \Carbon\Carbon::parse($active_order['created_at'])->format('d M Y') }}</p>
                                                                                                    <h4 class="rate-order mt-2">₹{{$active_order['total']}}
                                                                                                    </h4>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Order summary</h3>
                                                                                                <div class="table-responsive">
                                                                                                    <table width="100%">
                                                                                                        <tr>
                                                                                                            <td>MRP</td>
                                                                                                            <td style="text-align:right;font-weight:bold;">
                                                                                                                ₹{{$active_order['selling_price']}}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Discount</td>
                                                                                                            <td style="text-align: right; font-weight: bold; color: #ffb932; "
                                                                                                                class="total-amount">- ₹{{$active_order['discount_amount']}}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Coupon Discount</td>
                                                                                                            <td style="text-align: right; font-weight: bold; color: #ffb932; "
                                                                                                                class="total-amount">- ₹{{$active_order['coupon_discount']}}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Shipping</td>
                                                                                                            <td style="text-align: right; font-weight: bold;">
                                                                                                                ₹{{$active_order['delivery']}}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Total</td>
                                                                                                            <td style="text-align: right; font-weight: bold;">
                                                                                                                ₹{{$active_order['sub_total']}}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="wrapper mb-3">
                                                                                        <ul class="StepProgress">
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Ordered on <?php echo $active_order['created_at']; ?></strong>
                                                                                            </li> 
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Current Status : <?php echo  ucwords($active_order['status']); ?></strong>
                                                                                            </li>
                                                                                        </ul>

                                                                                        <ul class="StepProgress">
                                                                                            <li class="StepProgress-item is-done"> History </li>
                                                                                            <?php $userOrderStatusHistories =getUserOrderStatusHistory(Auth::user()->id,$active_order['order_id'],$active_order['id']);
                                                                                            if(!empty($userOrderStatusHistories)) {
                                                                                                foreach($userOrderStatusHistories as $userOrderStatusHistory){ 
                                                                                            ?>
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Status : <?php echo  ucwords($userOrderStatusHistory->order_status); ?></strong>,
                                                                                                <strong>Remark : <?php echo  $userOrderStatusHistory->remark; ?></strong>
                                                                                                <strong>Date : <?php echo  $userOrderStatusHistory->updated_at; ?></strong>
                                                                                                <hr>
                                                                                            </li>
                                                                                            <?php } } ?>
                                                                                        </ul>
                                                                                    </div>
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Shipping Address</h3>
                                                                                                    <p>
                                                                                                        {{$active_order['address_name'] ?? ''}}<br />
                                                                                                        {{$active_order['phone_number'] ?? ''}}<br />
                                                                                                        {{$active_order['email'] ?? ''}}<br />
                                                                                                        {{$active_order['address'] ?? ''}},
                                                                                                        {{$active_order['landmark'] ?? ''}}<br /> 
                                                                                                        {{$active_order['country_name'] ?? ''}},
                                                                                                        {{$active_order['state_name'] ?? ''}},
                                                                                                        {{$active_order['city_name'] ?? ''}},
                                                                                                        {{$active_order['postal_code'] ?? ''}}
                                                                                                    </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="form-group mb-0">
                                                                                        <a href="#"
                                                                                            class="sqr-btn d-block bg-danger text-white">
                                                                                            Cancel order
                                                                                            <svg width="30" height="8" viewBox="0 0 30 8"
                                                                                                fill="none"
                                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                                <path
                                                                                                    d="M1 3.5C0.723858 3.5 0.5 3.72386 0.5 4C0.5 4.27614 0.723858 4.5 1 4.5V3.5ZM29.3536 4.35355C29.5488 4.15829 29.5488 3.84171 29.3536 3.64645L26.1716 0.464466C25.9763 0.269204 25.6597 0.269204 25.4645 0.464466C25.2692 0.659728 25.2692 0.976311 25.4645 1.17157L28.2929 4L25.4645 6.82843C25.2692 7.02369 25.2692 7.34027 25.4645 7.53553C25.6597 7.7308 25.9763 7.7308 26.1716 7.53553L29.3536 4.35355ZM1 4.5H29V3.5H1V4.5Z"
                                                                                                    fill="white" />
                                                                                            </svg>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- product details inner end -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="address-list">
                                                        <table width="100%">
                                                            <tr>
                                                                <h6 class="text-center">No Order('s) Found</h6>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="tab-pane fade" id="profile" role="tabpanel"
                                                aria-labelledby="profile-tab">
                                                @if(!empty($delivered_orders))
                                                    @foreach($delivered_orders as $delivered_order)
                                                        <div class="order-list">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div class="product-img">
                                                                        <img src="{{$delivered_order['product_image']}}"
                                                                            width="100%" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-10">
                                                                    <div class="active-order-list">
                                                                        <h5>{{$delivered_order['product_name']}}
                                                                            <span class="delevery-status"><?php echo ucwords($delivered_order['status']); ?></span>
                                                                        </h5>
                                                                        <p class="order-date mt-10">Ordered on: {{ \Carbon\Carbon::parse($delivered_order['created_at'])->format('d M Y') }}</p>
                                                                        <h4 class="rate-order mt-10">{{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['total']}}</h4>
                                                                        <p class="delevery-date mt-10">Arriving on Feb
                                                                            16, 2022 &nbsp; <a href="#"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#track-order{{$delivered_order['id']}}"
                                                                                class="track-order">View Detail</a></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal" id="track-order{{$delivered_order['id']}}">
                                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">

                                                                        <button type="button" class="close"
                                                                            data-bs-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <!-- product details inner end -->
                                                                        <h4 class="order-head">Order details</h4>
                                                                        <div class="edit-account">
                                                                            <div class="row">
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="order-list">
                                                                                        <div class="row">
                                                                                            <div class="col-md-3">
                                                                                                <div class="product-img">
                                                                                                    <img src="{{$delivered_order['product_image']}}"
                                                                                                        width="100%" />
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-9">
                                                                                                <div class="active-order-list">
                                                                                                    <h5>{{$delivered_order['product_name']}}</h5>
                                                                                                    <p class="order-date mt-2">Ordered on:
                                                                                                        {{ \Carbon\Carbon::parse($delivered_order['created_at'])->format('d M Y') }}</p>
                                                                                                    <h4 class="rate-order mt-2">{{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['total']}}
                                                                                                    </h4>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Order summary</h3>

                                                                                                <div class="table-responsive">
                                                                                                    <table width="100%">
                                                                                                        <tr>
                                                                                                            <td>Sub-Total</td>
                                                                                                            <td
                                                                                                                style="text-align:right;font-weight:bold;">
                                                                                                                {{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['sub_total']}}</td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Shipping</td>
                                                                                                            <td
                                                                                                                style="text-align: right; font-weight: bold;">
                                                                                                                {{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['delivery']}}</td>
                                                                                                        </tr>
                                                                                                        <tr class="total">
                                                                                                            <td>Discount</td>
                                                                                                            <td style="text-align: right; font-weight: bold; color: #ffb932; "
                                                                                                                class="total-amount">- {{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['coupon_discount']}}</td>
                                                                                                        </tr>
                                                                                                        <tr class="total">
                                                                                                            <td>Total</td>
                                                                                                            <td
                                                                                                                style="text-align: right; font-weight: bold;">
                                                                                                                {{getCurrencySymbol($delivered_order['currency_code'])}}{{$delivered_order['total']}}</td>
                                                                                                        </tr>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="wrapper mb-3">
                                                                                        <ul class="StepProgress">
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Ordered on {{ $delivered_order['created_at'] }}</strong>
                                                                                            </li>
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Current Status : <?php echo  ucwords($delivered_order['status']); ?></strong>
                                                                                            </li>
                                                                                        </ul>

                                                                                        <ul class="StepProgress">
                                                                                            <li class="StepProgress-item is-done"> History </li>
                                                                                            <?php $userOrderStatusHistories =getUserOrderStatusHistory(Auth::user()->id,$delivered_order['order_id'],$delivered_order['id']);
                                                                                            if(!empty($userOrderStatusHistories)) {
                                                                                                foreach($userOrderStatusHistories as $userOrderStatusHistory){ 
                                                                                            ?>
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Status : <?php echo  ucwords($userOrderStatusHistory->order_status); ?></strong>,
                                                                                                <strong>Remark : <?php echo  $userOrderStatusHistory->remark; ?></strong>
                                                                                                <strong>Date : <?php echo  $userOrderStatusHistory->updated_at; ?></strong>
                                                                                                <hr>
                                                                                            </li>
                                                                                            <?php } } ?>
                                                                                        </ul>

                                                                                    </div>
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Shipping Address</h3>
                                                                                                    <p>
                                                                                                        {{$delivered_order['address_name'] ?? ''}}<br />
                                                                                                        {{$delivered_order['phone_number'] ?? ''}}<br />
                                                                                                        {{$delivered_order['email'] ?? ''}}<br />
                                                                                                        {{$delivered_order['address'] ?? ''}},
                                                                                                        {{$delivered_order['landmark'] ?? ''}}<br /> 
                                                                                                        {{$delivered_order['country_name'] ?? ''}},
                                                                                                        {{$delivered_order['state_name'] ?? ''}},
                                                                                                        {{$delivered_order['city_name'] ?? ''}},
                                                                                                        {{$delivered_order['postal_code'] ?? ''}}
                                                                                                    </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="form-group mb-0">
                                                                                        <a href="#"
                                                                                            class="sqr-btn d-block bg-danger text-white">
                                                                                            Cancel order
                                                                                            <svg width="30" height="8" viewBox="0 0 30 8"
                                                                                                fill="none"
                                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                                <path
                                                                                                    d="M1 3.5C0.723858 3.5 0.5 3.72386 0.5 4C0.5 4.27614 0.723858 4.5 1 4.5V3.5ZM29.3536 4.35355C29.5488 4.15829 29.5488 3.84171 29.3536 3.64645L26.1716 0.464466C25.9763 0.269204 25.6597 0.269204 25.4645 0.464466C25.2692 0.659728 25.2692 0.976311 25.4645 1.17157L28.2929 4L25.4645 6.82843C25.2692 7.02369 25.2692 7.34027 25.4645 7.53553C25.6597 7.7308 25.9763 7.7308 26.1716 7.53553L29.3536 4.35355ZM1 4.5H29V3.5H1V4.5Z"
                                                                                                    fill="white" />
                                                                                            </svg>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- product details inner end -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="address-list">
                                                        <table width="100%">
                                                            <tr>
                                                                <h6 class="text-center">No Order('s) Found</h6>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="tab-pane fade" id="contact" role="tabpanel"
                                                aria-labelledby="contact-tab">
                                                @if(!empty($cancelled_orders))
                                                    @foreach($cancelled_orders as $cancelled_order)
                                                        <div class="order-list">
                                                            <div class="row">
                                                                <div class="col-md-2">
                                                                    <div class="product-img">
                                                                        <img src="{{$cancelled_order['product_image']}}"
                                                                            width="100%" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-10">
                                                                    <div class="active-order-list">
                                                                        <h5>{{$cancelled_order['product_name']}}
                                                                            <span class="delevery-status"><?php echo ucwords($cancelled_order['status']); ?></span>
                                                                        </h5>
                                                                        <p class="order-date mt-10">Ordered on: {{ \Carbon\Carbon::parse($cancelled_order['created_at'])->format('d M Y') }}</p>
                                                                        <h4 class="rate-order mt-10">{{ getCurrencySymbol($cancelled_order['currency_code']) }}{{ $cancelled_order['total'] }}</h4>
                                                                        <p class="delevery-date mt-10">Arriving on Feb
                                                                            16, 2022 &nbsp; <a href="#" data-bs-toggle="modal" data-bs-target="#track-order{{$cancelled_order['id']}}"
                                                                                class="track-order">View Detail</a></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal" id="track-order{{$cancelled_order['id']}}">
                                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">

                                                                        <button type="button" class="close"
                                                                            data-bs-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <!-- product details inner end -->
                                                                        <h4 class="order-head">Order details</h4>
                                                                        <div class="edit-account">
                                                                            <div class="row">
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="order-list">
                                                                                        <div class="row">
                                                                                            <div class="col-md-3">
                                                                                                <div class="product-img">
                                                                                                    <img src="{{$cancelled_order['product_image']}}"
                                                                                                        width="100%" />
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-md-9">
                                                                                                <div class="active-order-list">
                                                                                                    <h5>{{$cancelled_order['product_name']}}</h5>
                                                                                                    <p class="order-date mt-2">Ordered on:
                                                                                                        {{ \Carbon\Carbon::parse($cancelled_order['created_at'])->format('d M Y') }}</p>
                                                                                                    <h4 class="rate-order mt-2">{{getCurrencySymbol($cancelled_order['currency_code'])}}{{$cancelled_order['total']}}
                                                                                                    </h4>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-6">
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Order summary</h3>

                                                                                                <div class="table-responsive">
                                                                                                    <table width="100%">
                                                                                                        <tr>
                                                                                                            <td>Sub-Total</td>
                                                                                                            <td
                                                                                                                style="text-align:right;font-weight:bold;">
                                                                                                                {{getCurrencySymbol($cancelled_order['currency_code'])}}{{$cancelled_order['sub_total']}}</td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td>Shipping</td>
                                                                                                            <td
                                                                                                                style="text-align: right; font-weight: bold;">
                                                                                                                {{getCurrencySymbol($cancelled_order['currency_code'])}}{{$cancelled_order['']}}</td>
                                                                                                        </tr>
                                                                                                        <tr class="total">
                                                                                                            <td>Discount</td>
                                                                                                            <td style="text-align: right; font-weight: bold; color: #ffb932; "
                                                                                                                class="total-amount">- {{getCurrencySymbol($cancelled_order['currency_code'])}}{{$cancelled_order['coupon_discount']}}</td>
                                                                                                        </tr>
                                                                                                        <tr class="total">
                                                                                                            <td>Total</td>
                                                                                                            <td
                                                                                                                style="text-align: right; font-weight: bold;">
                                                                                                                {{getCurrencySymbol($cancelled_order['currency_code'])}}{{$cancelled_order['total']}}</td>
                                                                                                        </tr>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="wrapper mb-3">
                                                                                        <ul class="StepProgress">
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Ordered on {{ $cancelled_order['created_at'] }}</strong>
                                                                                            </li>
                                                                                            <li class="StepProgress-item is-done">
                                                                                                <strong>Current Status : <?php echo  ucwords($delivered_order['status']); ?></strong>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                    <div class="cart-amount track-popup mt-3 mb-3">
                                                                                        <div class="cart-calculator-wrapper">
                                                                                            <div class="cart-calculate-items">
                                                                                                <h3 class="mb-10">Shipping Address</h3>
                                                                                                    <p>
                                                                                                        {{$cancelled_order['address_name'] ?? ''}}<br />
                                                                                                        {{$cancelled_order['phone_number'] ?? ''}}<br />
                                                                                                        {{$cancelled_order['email'] ?? ''}}<br />
                                                                                                        {{$cancelled_order['address'] ?? ''}},
                                                                                                        {{$cancelled_order['landmark'] ?? ''}}<br /> 
                                                                                                        {{$cancelled_order['country_name'] ?? ''}},
                                                                                                        {{$cancelled_order['state_name'] ?? ''}},
                                                                                                        {{$cancelled_order['city_name'] ?? ''}},
                                                                                                        {{$cancelled_order['postal_code'] ?? ''}}
                                                                                                    </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-lg-12 col-md-12">
                                                                                    <div class="form-group mb-0">
                                                                                        <a href="#"
                                                                                            class="sqr-btn d-block bg-danger text-white">
                                                                                            Cancel order
                                                                                            <svg width="30" height="8" viewBox="0 0 30 8"
                                                                                                fill="none"
                                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                                <path
                                                                                                    d="M1 3.5C0.723858 3.5 0.5 3.72386 0.5 4C0.5 4.27614 0.723858 4.5 1 4.5V3.5ZM29.3536 4.35355C29.5488 4.15829 29.5488 3.84171 29.3536 3.64645L26.1716 0.464466C25.9763 0.269204 25.6597 0.269204 25.4645 0.464466C25.2692 0.659728 25.2692 0.976311 25.4645 1.17157L28.2929 4L25.4645 6.82843C25.2692 7.02369 25.2692 7.34027 25.4645 7.53553C25.6597 7.7308 25.9763 7.7308 26.1716 7.53553L29.3536 4.35355ZM1 4.5H29V3.5H1V4.5Z"
                                                                                                    fill="white" />
                                                                                            </svg>
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- product details inner end -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="address-list">
                                                        <table width="100%">
                                                            <tr>
                                                                <h6 class="text-center">No Order('s) Found</h6>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Single Tab Content Start -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection