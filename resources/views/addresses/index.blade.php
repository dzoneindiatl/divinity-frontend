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

            @include('includes.user_left_menu', ['current_tab' => 'addresses'])

            <div class="profile_right_sec">

                <div class="profile_right_sec_wishlist">
                    <div class="tab-content" id="nav-tabContent">
                        <div class="profile_new_address" data-content="address">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="tab-title">Your Address</h4>
                            <a href="" data-bs-toggle="modal" data-bs-target="#add-address" class="btn btn-primary mt-2">Add New Address</a>
                        </div>
                        <hr>
                        <div class="">
                            <div class="select-delivery-box-inner billing-address p-0 mb-4">
                                <h5>Billing Address</h5>
                                @if (isset($userAddressDetails[0]))
                                    <div class="row">
                                    @foreach ($userAddressDetails as $key => $userAdd)
                                        @if ($userAdd->type == 'billing')
                                            <div class="col-md-6">
                                                <div class="address-item mb-3">
                                                    <div class="form-check">
                                                        <a href="javascript:void(0)" data-id="{{ $userAdd->id }}"
                                                            data-bs-toggle="modal" data-bs-target="#edit-address"
                                                            class="form-link edit-address-btn">Edit</a>
                                                        <input class="form-check-input updateAddress" data-type="billing" type="radio" id="address{{ $userAdd->id }}" name="billing_address"
                                                            value="{{ $userAdd->id }}" {{ $userAdd->is_primary ? 'checked' : '' }} />
                                                        <label class="form-check-label" for="address{{ $userAdd->id }}">
                                                            <div class="select-content">
                                                                <span class="tagcheck badge bg-secondary">
                                                                    @if ($userAdd->address_type == 1)
                                                                        Home
                                                                    @elseif($userAdd->address_type == 2)
                                                                        Office
                                                                    @else
                                                                        Others
                                                                    @endif
                                                                </span>
                                                                <p class="mb-1"><strong>{{ $userAdd->name }}</strong></p>
                                                                <p class="mb-1">{{ $userAdd->address }} {{ $userAdd->landmark }},</p>
                                                                <p class="mb-1">{{ $userAdd?->city?->name ?? '' }}, {{ $userAdd?->state?->name ?? '' }},
                                                                    {{ $userAdd?->country?->name ?? '' }} - {{ $userAdd->postal_code }}
                                                                </p>
                                                                <p>Phone: {{ $userAdd->phone_number }}</p>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                    </div>
                                @endif
                            </div>
                            <hr>
                            <div class="select-delivery-box-inner p-0">
                                <h5>Shipping Addrress</h5>
                                @if (isset($userAddressDetails[0]))
                                    <div class="row">
                                    @foreach ($userAddressDetails as $userShipAdd)
                                        @if ($userShipAdd->type == 'shipping')
                                            <div class="col-md-6">
                                                <div class="address-item mb-3">
                                                    <div class="form-check">
                                                        <a href="javascript:void(0)" data-id="{{ $userShipAdd->id }}"
                                                            data-bs-toggle="modal" data-bs-target="#edit-address"
                                                            class="form-link edit-address-btn">Edit</a>
                                                        <input class="form-check-input updateAddress" data-type="shipping" type="radio" name="shipping_address" value="{{ $userShipAdd->id }}" id="address{{ $userShipAdd->id }}" {{ $userShipAdd->is_primary ? 'checked' : '' }} />
                                                        
                                                        <label class="form-check-label" for="address{{ $userShipAdd->id }}">
                                                            <div class="select-content">
                                                                <span class="tagcheck badge bg-secondary">
                                                                    @if ($userShipAdd->address_type == 1)
                                                                        Home
                                                                    @elseif($userShipAdd->address_type == 2)
                                                                        Office
                                                                    @else
                                                                        Others
                                                                    @endif
                                                                </span>
                                                                <p class="mb-1"><strong>{{ $userShipAdd->name }}</strong></p>
                                                                <p class="mb-1">{{ $userShipAdd->address }} {{ $userShipAdd->landmark }},</p>
                                                                <p class="mb-1">{{ $userShipAdd?->city?->name ?? '' }}, {{ $userShipAdd?->state?->name ?? '' }},
                                                                    {{ $userShipAdd?->country?->name ?? '' }} - {{ $userShipAdd->postal_code }}
                                                                </p>
                                                                <p>Phone: {{ $userShipAdd->phone_number }}</p>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                    </div>
                                @endif
                                </div>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade common-modal" id="add-address" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 id="staticBackdropLabel">Add New Address</h4>
                                            <button type="button" class="btn-close close-modal" data-bs-dismiss="modal"
                                                aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                        <form method="post" id="addAddressForm">
                                            <div class="modal-body">
                                                <div class="row address-form">
                                                    <div class="col-md-6 mb-3">
                                                        <select class="form-select selectcommon" name="country"
                                                            id="country" aria-label="Default select example">
                                                            <option selected="">Country/Region</option>
                                                            @if (isset($countries))
                                                                @foreach ($countries as $key => $country)
                                                                    <option value="{{ $key }}">{{ $country }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <select class="form-select selectcommon" name="type"
                                                            aria-label="Default select example">
                                                            <option value="shipping" selected="">Shipping Addrress</option>
                                                            <option value="billing">Billing Address</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" name="firstname"
                                                                placeholder="First name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" name="lastname"
                                                                placeholder="Last name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="address" class="form-control"
                                                                placeholder="Addess" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="addressSecond" class="form-control"
                                                                placeholder="Apartment, suite, etc. (optional)" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <select class="form-select selectcommon" id="state"
                                                            name="state" aria-label="Default select example">
                                                            <option selected>State</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group">
                                                            <select class="form-select selectcommon" id="city"
                                                                name="city" aria-label="Default select example">
                                                                <option>City</option>

                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="postal_code" class="form-control"
                                                                placeholder="PIN code" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" name="phone" class="form-control"
                                                                placeholder="Phone"
                                                                value="{{ Auth::user()->phone_number }}" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="inner_check_box">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="home" value="1"
                                                                    checked="">
                                                                <label class="form-check-label" for="home">
                                                                    <div class="sp-content">
                                                                        <h6>Home</h6>
                                                                    </div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="office" value="2">
                                                                <label class="form-check-label" for="office">
                                                                    <div class="sp-content">
                                                                        <h6>Office</h6>
                                                                    </div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="Others" value="3">
                                                                <label class="form-check-label" for="Others">
                                                                    <div class="sp-content">
                                                                        <h6>Others</h6>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mt-4 text-center">
                                                        <button type="submit" class="btn btn-primary"
                                                            id="saveAddressBtn">Save</button>
                                                        <button type="button" class="btn btn-secondary ms-2"
                                                            id="cancelAddressBtn" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Model for Edit address-->
                            <div class="modal fade common-modal" id="edit-address" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 id="staticBackdropLabel">Edit Address</h4>
                                            <button type="button" class="btn-close close-modal" data-bs-dismiss="modal"
                                                aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                                        </div>
                                        <form method="post" id="editAddressForm">
                                            <div class="modal-body">
                                                <div class="row address-form">
                                                    <div class="col-md-12 mb-3">
                                                        <select class="form-select selectcommon" name="country"
                                                            id="country" aria-label="Default select example">
                                                            <option>Country/Region</option>
                                                            <option value="101" selected="">India</option>
                                                        </select>
                                                    </div>                                                
                                                    <input type="hidden" name="addressId" class="addressId" value="">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" name="firstname"
                                                                placeholder="First name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" name="lastname"
                                                                placeholder="Last name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="address" class="form-control"
                                                                placeholder="Addess" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="addressSecond" class="form-control"
                                                                placeholder="Apartment, suite, etc. (optional)" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <!--<select class="form-select selectcommon editState" name="state" aria-label="Default select example">-->
                                                        <select class="form-select selectcommon editState" id="editState"
                                                            name="state_id">
                                                            <option>State</option>
                                                            @if (isset($states))
                                                                @foreach ($states as $key => $state)
                                                                    <option value="{{ $key }}">{{ $state }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group">
                                                            <select class="form-select selectcommon editCity" name="city" id="editCity">
                                                                <option>City</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-group">
                                                            <input type="text" name="postal_code" class="form-control" placeholder="PIN code" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <input type="text" name="phone_number" class="form-control"
                                                                placeholder="Phone"
                                                                value="{{ Auth::user()->phone_number }}" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="inner_check_box">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="home" value="1">
                                                                <label class="form-check-label" for="home">
                                                                    <div class="sp-content">
                                                                        <h6>Home</h6>
                                                                    </div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="office" value="2">
                                                                <label class="form-check-label" for="office">
                                                                    <div class="sp-content">
                                                                        <h6>Office</h6>
                                                                    </div>
                                                                </label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="address_place_type" id="Others" value="3">
                                                                <label class="form-check-label" for="Others">
                                                                    <div class="sp-content">
                                                                        <h6>Others</h6>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mt-4 text-center">
                                                        <button type="submit" class="btn btn-primary"
                                                            id="updateAddressBtn">Save</button>
                                                        <button type="button" class="btn btn-secondary ms-2"
                                                            id="cancelAddressBtn" data-bs-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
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

<!-- Modal -->
    <div class="modal fade common-modal" id="add-address" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="staticBackdropLabel">Add New Address</h4>
                    <button type="button" class="btn-close close-modal" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form method="post" id="addAddressForm">
                    <div class="modal-body">
                        <div class="row address-form">
                            <div class="col-md-6 mb-3">
                                <select class="form-select selectcommon" name="country"
                                    id="country" aria-label="Default select example">
                                    <option selected="">Country/Region</option>
                                    @if (isset($countries))
                                        @foreach ($countries as $key => $country)
                                            <option value="{{ $key }}">{{ $country }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <select class="form-select selectcommon" name="type"
                                    aria-label="Default select example">
                                    <option value="shipping" selected="">Shipping Addrress</option>
                                    <option value="billing">Billing Address</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="firstname"
                                        placeholder="First name" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="lastname"
                                        placeholder="Last name" />
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="address" class="form-control"
                                        placeholder="Addess" />
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="addressSecond" class="form-control"
                                        placeholder="Apartment, suite, etc. (optional)" />
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <select class="form-select selectcommon" id="state"
                                    name="state" aria-label="Default select example">
                                    <option selected>State</option>

                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <select class="form-select selectcommon" id="city"
                                        name="city" aria-label="Default select example">
                                        <option>City</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <input type="text" name="postal_code" class="form-control"
                                        placeholder="PIN code" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" name="phone" class="form-control"
                                        placeholder="Phone"
                                        value="{{ Auth::user()->phone_number }}" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="inner_check_box">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="home" value="1"
                                            checked="">
                                        <label class="form-check-label" for="home">
                                            <div class="sp-content">
                                                <h6>Home</h6>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="office" value="2">
                                        <label class="form-check-label" for="office">
                                            <div class="sp-content">
                                                <h6>Office</h6>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="Others" value="3">
                                        <label class="form-check-label" for="Others">
                                            <div class="sp-content">
                                                <h6>Others</h6>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary"
                                    id="saveAddressBtn">Save</button>
                                <button type="button" class="btn btn-secondary ms-2"
                                    id="cancelAddressBtn" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Model for Edit address-->
    <div class="modal fade common-modal" id="edit-address" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="staticBackdropLabel">Edit Address</h4>
                    <button type="button" class="btn-close close-modal" data-bs-dismiss="modal"
                        aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form method="post" id="editAddressForm">
                    <div class="modal-body">
                        <div class="row address-form">
                            <div class="col-md-12 mb-3">
                                <select class="form-select selectcommon" name="country"
                                    id="country" aria-label="Default select example">
                                    <option>Country/Region</option>
                                    <option value="101" selected="">India</option>
                                </select>
                            </div>                                                
                            <input type="hidden" name="addressId" class="addressId" value="">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="firstname"
                                        placeholder="First name" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="lastname"
                                        placeholder="Last name" />
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="address" class="form-control"
                                        placeholder="Addess" />
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="addressSecond" class="form-control"
                                        placeholder="Apartment, suite, etc. (optional)" />
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <!--<select class="form-select selectcommon editState" name="state" aria-label="Default select example">-->
                                <select class="form-select selectcommon editState" id="editState"
                                    name="state_id">
                                    <option>State</option>
                                    @if (isset($states))
                                        @foreach ($states as $key => $state)
                                            <option value="{{ $key }}">{{ $state }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <select class="form-select selectcommon editCity" name="city" id="editCity">
                                        <option>City</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <input type="text" name="postal_code" class="form-control" placeholder="PIN code" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="text" name="phone_number" class="form-control"
                                        placeholder="Phone"
                                        value="{{ Auth::user()->phone_number }}" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="inner_check_box">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="home" value="1">
                                        <label class="form-check-label" for="home">
                                            <div class="sp-content">
                                                <h6>Home</h6>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="office" value="2">
                                        <label class="form-check-label" for="office">
                                            <div class="sp-content">
                                                <h6>Office</h6>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                            name="address_place_type" id="Others" value="3">
                                        <label class="form-check-label" for="Others">
                                            <div class="sp-content">
                                                <h6>Others</h6>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary"
                                    id="updateAddressBtn">Save</button>
                                <button type="button" class="btn btn-secondary ms-2"
                                    id="cancelAddressBtn" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/front/js/address.js') }}"></script>
@endpush