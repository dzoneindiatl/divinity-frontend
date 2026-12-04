@extends('layouts.app')

@section('content')

    <div class="breadcrumb_main">
        <div class="container">
            <div class="breadcrumb_inner">
                <ul>
                    <li class="first"><a href="{{ route('home.index') }}" title="Home">HOME</a></li>
                    <li><a href="javascript:void(0);">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="contact_main_sec">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="contact_info_item">
                        <div class="contact_info_icon">
                            <img src="{{ asset('assets/front/image/contact1.png') }}" alt="img">
                        </div>
                        <p>Phone number</p>
                         <h4>{{ Config::get('Contact.contact_number') }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact_info_item">
                        <div class="contact_info_icon">
                            <img src="{{ asset('assets/front/image/contact2.png') }}" alt="img">
                        </div>
                        <p>Email address</p>
                        <h4>{{ Config::get('Contact.contact_email') }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact_info_item">
                        <div class="contact_info_icon">
                            <img src="{{ asset('assets/front/image/contact3.png') }}" alt="img">
                        </div>
                        <p>Office Address</p>
                        <h4>{!! Config::get('Contact.address') !!}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="contact_map">
        {!! Config::get('Contact.map_script') !!}
    </div>

    <div class="contact_form">
        <div class="container">
            <div class="contact_form_inner">
                <h2>Free business consultation now</h2>
                <form method="POST" class="form_contact" action="{{ route('save.contact') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                               
                                <x-text-input id="name" class="form-control" type="text" name="name" :value="old('name')" autofocus  placeholder="Enter your Your name"/>
                                <x-input-error :messages="$errors->first('name')" class="mt-2" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" autofocus  placeholder="Enter your Email address"/>
                            <x-input-error :messages="$errors->first('email')" class="mt-2" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                              <x-text-input id="mobile_number" class="form-control" type="text" name="mobile_number" :value="old('mobile_number')" autofocus  placeholder="Enter your mobile number"/>
                            <x-input-error :messages="$errors->first('mobile_number')" class="mt-2" />
                           </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                
                                  <x-text-input id="subject" class="form-control" type="text" name="subject" :value="old('subject')" autofocus  placeholder="Enter your Subject"/>
                                <x-input-error :messages="$errors->first('subject')" class="mt-2" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                               <textarea id="message"
                                            name="message"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Enter message">{{ old('message') }}</textarea>

                                <x-input-error :messages="$errors->first('message')" class="mt-2" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form_contact_btn">
                                <button type="submit" class="btn_about_us">
                                <span>Sent message <i class="fa fa-long-arrow-right"></i></span>
                                <span>Sent message <i class="fa fa-long-arrow-right"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection