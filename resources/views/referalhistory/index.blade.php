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

            @include('includes.user_left_menu', ['current_tab' => 'referalhistory'])

            <div class="profile_right_sec">
                <div class="profile_right_sec_wishlist">
                        <div class="tab-content" id="nav-tabContent">
                            <div class="store_credit_profile" data-content="referral">
                            <h4>Referral</h4>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="refer-box">
                                        <div class="refer-box-head">
                                            <h3>Refer friends. Get rewards.</h3>
                                            <a class="refer-btn"
                                                id="copyBtn">{{ Auth::user()->user_referral_code }}</a> <span
                                                class="refer-code">{{ productDisplayPrice(auth()?->user()?->referral_wallet)['amount'] }}</span>
                                        </div>
                                        <ul class="refer-benifit-list">
                                        </ul>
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