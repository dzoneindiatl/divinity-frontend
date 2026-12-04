@extends('layouts.app')

@section('content')
    <div class="breadcrumb_main">
        <div class="container">
            <div class="breadcrumb_inner">
                <ul>
                    <li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
                    <li><a href="javascript:void(0);">Register</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="login_main_sec">
        <div class="container">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="login-box">                
                  
<div class="white-box">
    <div class="login_logo_img">
        <img src="{{ asset('assets/front/image/logo-new3.png') }}" width="250">
    </div>

    <div class="register-form-grid">
        <div class="form-group">
            <x-input-label for="first_name" :value="__('First Name')" />
            <x-text-input id="first_name" class="form-control login block mt-1 w-full"
                type="text" name="first_name" :value="old('first_name')"
                autofocus placeholder="Enter your first name" />
            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>

        <div class="form-group">
            <x-input-label for="last_name" :value="__('Last Name')" />
            <x-text-input id="last_name" class="form-control login block mt-1 w-full"
                type="text" name="last_name" :value="old('last_name')"
                placeholder="Enter your last name" />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="form-control login block mt-1 w-full"
                type="email" name="email" :value="old('email')"
                placeholder="Enter your email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="form-group">
            <x-input-label for="phone_number" :value="__('Phone Number')" />
            <x-text-input id="phone_number" class="form-control login block mt-1 w-full"
                type="text" name="phone_number" :value="old('phone_number')"
                placeholder="Enter your phone number" />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <div class="form-group">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="form-control login block mt-1 w-full"
                type="password" name="password" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 error" />
        </div>

        <div class="form-group">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="form-control login block mt-1 w-full"
                type="password" name="password_confirmation" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 error" />
        </div>
    </div>

    <div class="form-group">
        <p class="txt_forgot">
            <a href="{{ route('password.request') }}" class="forgot-password">Forgot password?</a>
        </p>
    </div>

    <div class="form-group">
        <x-primary-button class="login-button">Register</x-primary-button>
    </div>

    <div class="login_bottom_txt">
        <p>Already have an account?
            <a href="{{ route('login') }}" class="forgot-password">Login</a>
        </p>
    </div>
</div>

                </div>
            </form>
        </div>
    </div>
@endsection
