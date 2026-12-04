@extends('layouts.app')

@section('content')

<div class="breadcrumb_main">
	<div class="container">
		<div class="breadcrumb_inner">
			<ul>
				<li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
				<li><a href="javascript:void(0);">Reset Password</a></li>
			</ul>
		</div>
	</div>
</div>

<div class="login_main_sec">
	<div class="container">
        <form method="POST" action="{{ route('password.store') }}">
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            @csrf
            <div class="login-box">                
                <div class="white-box">
                    <div class="login_logo_img">
                        <img src="{{ asset('assets/front/image/logo-new3.png') }}" width="250">
                    </div>
                    <div class="form-group">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="form-control login block mt-1 w-full" type="email" name="email" :value="old('email')" autofocus  placeholder="Enter your email"/>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-group">
                        <x-input-label for="password" :value="__('Password')" />

                        <x-text-input id="password" class="form-control login block mt-1 w-full"
                                        type="password"
                                        name="password"
                                        required autocomplete="current-password" />

                        <x-input-error :messages="$errors->get('password')" class="mt-2 error" />
                    
                    </div>

                    <div class="form-group">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                        <x-text-input id="password_confirmation" class="form-control login block mt-1 w-full"
                                        type="password"
                                        name="password_confirmation"
                                        />

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 error" />
                    
                    </div>

                    <div class="form-group">
                        <x-primary-button class="login-button"> Reset Password </x-primary-button>
                    </div>
                </div>
            </div>
        </form>
	</div>
</div>

@endsection