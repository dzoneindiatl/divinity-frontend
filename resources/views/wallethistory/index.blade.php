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

            @include('includes.user_left_menu', ['current_tab' => 'wallethistory'])

            <div class="profile_right_sec">
                <div class="profile_right_sec_wishlist">
                    <div class="tab-content" id="nav-tabContent">
                        <div class="store_credit_profile" data-content="credit">
                            <h4>Wallet Balance</h4>
                            <hr>
                            <div class="store_credit_profile_head">Wallet Balance can be redeemed at the time of checkout.</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="wallet-items">
                                        <span class="balance-price-label">Total Wallet Balance:</span> 
                                        <span class="price_store">{{ userWalletDisplayPrice(auth()?->user()?->wallet_avl_balance)['amount'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wallet-items">
                                        <span class="balance-price-label">Total Earn From Referral:</span> 
                                        <span class="price_store">{{ userWalletDisplayPrice(auth()?->user()?->referral_wallet)['amount'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wallet-items">
                                        <span class="balance-price-label">Total Earn From Cashback:</span> 
                                        <span class="price_store">{{ userWalletDisplayPrice(auth()?->user()?->cashback_wallet)['amount'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wallet-items">
                                        <span class="balance-price-label">Total Redeemed Amount:</span> 
                                        <span class="price_store">{{ userWalletDisplayPrice($redeemedamount)['amount'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="wallet-items">
                                        <span class="balance-price-label">Total Refund Amount:</span> 
                                        <span class="price_store">{{ userWalletDisplayPrice($totalrefund)['amount'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection