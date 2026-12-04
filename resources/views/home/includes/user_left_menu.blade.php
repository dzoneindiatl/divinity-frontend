@php
    if(!isset($current_tab)){
        $current_tab = 'edit_profile';
    }
@endphp
<div class="profile_left_sec">
    <ul>
        <li {{ ($current_tab == 'edit_profile') ? 'class=active' : '' }}>
            <a href="{{ route('profile.edit') }}" alt="img"><img src="{{ asset('assets/front/image/profile-icon.png')}}" alt="img"> My Profile <i class="fa fa-angle-right"></i></a>
        </li>
        <li {{ ($current_tab == 'addresses') ? 'class=active' : '' }}>
            <a href="{{ route('user.addresses') }}"><img src="{{ asset('assets/front/image/address-icon.png')}}" alt="img"> Address <i class="fa fa-angle-right"></i></a>
        </li>
        <li  {{ ($current_tab == 'orders') ? 'class=active' : '' }} >
            <a href="{{ route('user.orders') }}"><img src="{{ asset('assets/front/image/order-icon.png')}}" alt="img"> Orders <i class="fa fa-angle-right"></i></a>
        </li>
        <li {{ ($current_tab == 'my_wishlist') ? 'class=active' : '' }}>
            <a href="{{ route('user.wishlist') }}"><img src="{{ asset('assets/front/image/heart-icon.png')}}" alt="img"> My Wishlist <i class="fa fa-angle-right"></i></a>
        </li>
        <li {{ ($current_tab == 'wallethistory') ? 'class=active' : '' }}>
            <a href="{{ route('user.wallethistory') }}"><img src="{{ asset('assets/front/image/heart-icon.png')}}" alt="img"> Wallet <i class="fa fa-angle-right"></i></a>
        </li>
        <li {{ ($current_tab == 'referalhistory') ? 'class=active' : '' }}>
            <a href="{{ route('user.referalhistory') }}"><img src="{{ asset('assets/front/image/heart-icon.png')}}" alt="img"> Referal <i class="fa fa-angle-right"></i></a>
        </li>
        <li>
            <a href="{{ route('logout') }}"><img src="{{ asset('assets/front/image/logout-icon.png')}}" alt="img"> Logout <i class="fa fa-angle-right"></i></a>
        </li>
    </ul>
</div>