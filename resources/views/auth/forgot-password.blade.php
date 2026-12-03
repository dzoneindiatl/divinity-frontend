@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">Forgot Password</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="login_main_sec">
	<div class="container">
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="login-box">                
                <div class="white-box">
                    <div class="login_logo_img">
                        <img src="{{ asset('assets/front/image/logo-new3.png') }}" width="250">
                    </div>
                    <h3>Forgot password</h3>
		            <p class="txt_reset_pass">Enter your registered email and we’ll send a reset password link</p>
                     
                    <div class="form-group">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="form-control login block mt-1 w-full" type="email" name="email" :value="old('email')" autofocus  placeholder="Enter your email"/>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                     
                    <div class="form-group">
                        <x-primary-button class="login-button"> Email Password Reset Link </x-primary-button>
                    </div>
                    <div class="login_bottom_txt">
                        <p><a href="{{route('login')}}" class="forgot-password">Login</a></p>
                    </div>
                </div>
            </div>
        </form>
	</div>
</div>

@endsection

 