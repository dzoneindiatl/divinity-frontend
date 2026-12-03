<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\recentlyViewed;
use App\Models\UserAddress;
use App\Models\Country;
use Auth;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\WalletHistory;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    /**
     * wishlist function
     *
     * @return void
     */
    public function wishlist(Request $request)
    {
        try {
            $user = Auth::user();
            $userId = $user->id;

            if ($request->ajax()) {
                $count = Wishlist::where('user_id', $userId)->count();
                $html = '';

                return response()->json([
                    'status' => true,
                    'wishlistData' => $html,
                    'data' => $count,
                ]);
            } 
            else {
                
                $wishlistData = Wishlist::where('user_id', $userId)->with('getProduct')->get();
                $recentlyViewedData = recentlyViewed::where('user_id', $userId)->with('getProduct')->orderBy('id', 'desc')->get();
                
                return view('wishlist.index',compact('wishlistData', 'recentlyViewedData'));
            }
        }
        catch (Exception $e) {
            Log::error($e);
            if ($request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong. Please try again later.',
                    'error_msg' => $e->getMessage(),
                ]);
            } else {
                return redirect()->back()->with(['error' => 'Somethig went wrong', 'error_msg' => $e->getMessage()]);
            }
        }
    }

    /**
     * addRemoveWishlist function
     *
     * @return void
     */
    public function addRemoveWishlist(Request $request)
    {
        $user = Auth::user();
        $productId = $request->product_id;
        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $count = Wishlist::where('user_id', $user->id)->count();

            return response()->json(['status' => 'removed', 'message' => 'Removed from wishlist', 'count' => $count]);
        } else {

            $wishObj = new Wishlist;
            $wishObj->user_id = $user->id;
            $wishObj->product_id = $productId;
            $wishObj->save();

            $count = Wishlist::where('user_id', $user->id)->count();

            return response()->json(['status' => 'added', 'message' => 'Added to wishlist', 'count' => $count]);
        }
    }


    public function addresses(Request $request)
    {
        try {
            $user = User::where('id',Auth::user()->id)->first();
            $countries = Country::where('is_active', 1)->pluck('name', 'id');

            $userAddressDetails = UserAddress::where('user_id', Auth::user()->id)->get();

            return view('addresses.index',compact('user','userAddressDetails','countries'));
        } catch (Exception $e) {
            Log::error($e);
            return redirect()->back()->with(['error' => 'Somethig went wrong', 'error_msg' => $e->getMessage()]);
        }
    }

    public function orders(Request $request)
    {
        try {
            $active_orders = OrderItem::whereNotIn('order_items.status', ['delivered', 'cancelled', 'returned'])
                                ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
                                ->leftJoin('product_variant_combinations', 'product_variant_combinations.id', '=', 'order_items.product_id')
                                ->leftJoin('products', 'product_variant_combinations.product_id', '=', 'products.id')
                                ->leftJoin('user_addresses as ua', 'ua.id', '=', 'orders.shipping_address_id')
                                ->leftJoin('countries', 'countries.id', '=', 'ua.country_id')
                                ->leftJoin('states', 'states.id', '=', 'ua.state_id')
                                ->leftJoin('cities', 'cities.id', '=', 'ua.city_id')
                                ->where('orders.user_id', Auth::user()->id)
                                ->select(
                                    'order_items.*',
                                    'orders.delivery',
                                    'orders.coupon_discount',
                                    'orders.order_number',
                                    'orders.shippingcharge',
                                    'orders.total as order_total',
                                    'orders.currency_code',
                                    'products.name as product_name',
                                    'ua.name as address_name',
                                    'ua.address as address',
                                    'ua.email',
                                    'ua.phone_number',
                                    'ua.postal_code',
                                    'ua.landmark',
                                    'countries.name as country_name',
                                    'states.name as state_name',
                                    'cities.name as city_name'
                                )->get();

            $active_orders_count = $active_orders->count();
            $active_orders = $active_orders->toArray();

            if(!empty($active_orders)){
                foreach ($active_orders as &$active_order) {
                    $productId = $active_order['product_id'];
                
                    $frontGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_front', 1)
                        ->value('graphic');
                
                    $backGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_back', 1)
                        ->value('graphic');
                
                    $graphics = [
                        !empty($frontGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $frontGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",
                
                        !empty($backGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $backGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",
                    ];
                
                    // Assign to the view-accessible parameter
                    $active_order['product_image'] = $graphics;
                }
            }

            $delivered_orders = OrderItem::where('order_items.status', 'delivered')
                                    ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
                                    ->leftJoin('product_variant_combinations', 'product_variant_combinations.id', '=', 'order_items.product_id')
                                    ->leftJoin('products', 'product_variant_combinations.product_id', '=', 'products.id')
                                    ->leftJoin('user_addresses as ua', 'ua.id', '=', 'orders.shipping_address_id')
                                    ->leftJoin('countries', 'countries.id', '=', 'ua.country_id')
                                    ->leftJoin('states', 'states.id', '=', 'ua.state_id')
                                    ->leftJoin('cities', 'cities.id', '=', 'ua.city_id')
                                    ->where('orders.user_id', Auth::user()->id)
                                    ->select(
                                        'order_items.*',
                                        'orders.delivery',
                                        'orders.coupon_discount',
                                        'orders.order_number',
                                        'orders.shippingcharge',
                                        'orders.total as order_total',
                                        'orders.currency_code',
                                        'products.name as product_name',
                                        'ua.name as address_name',
                                        'ua.address as address',
                                        'ua.email',
                                        'ua.phone_number',
                                        'ua.postal_code',
                                        'ua.landmark',
                                        'countries.name as country_name',
                                        'states.name as state_name',
                                        'cities.name as city_name'
                                        )
                                    ->get();
            $delivered_orders_count = $delivered_orders->count();
            $delivered_orders = $delivered_orders->toArray();

            if (!empty($delivered_orders)) {
                foreach ($delivered_orders as &$delivered_order) {
                    $productId = $delivered_order['product_id'];

                    $frontGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_front', 1)
                        ->value('graphic');

                    $backGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_back', 1)
                        ->value('graphic');

                    $graphics = [
                        !empty($frontGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $frontGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",

                        !empty($backGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $backGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",
                    ];

                    $delivered_order['product_image'] = $graphics;
                }
            }

            $cancelled_orders = OrderItem::where('order_items.status', 'cancelled')
                                    ->leftJoin('orders', 'orders.id', '=', 'order_items.order_id')
                                    ->leftJoin('product_variant_combinations', 'product_variant_combinations.id', '=', 'order_items.product_id')
                                    ->leftJoin('products', 'product_variant_combinations.product_id', '=', 'products.id')
                                    ->leftJoin('user_addresses as ua', 'ua.id', '=', 'orders.shipping_address_id')
                                    ->leftJoin('countries', 'countries.id', '=', 'ua.country_id')
                                    ->leftJoin('states', 'states.id', '=', 'ua.state_id')
                                    ->leftJoin('cities', 'cities.id', '=', 'ua.city_id')
                                    ->where('orders.user_id', Auth::user()->id)
                                    ->select(
                                        'order_items.*',
                                        'orders.delivery',
                                        'orders.coupon_discount',
                                        'orders.order_number',
                                        'orders.shippingcharge',
                                        'orders.total as order_total',
                                        'orders.currency_code',
                                        'products.name as product_name',
                                        'ua.name as address_name',
                                        'ua.address as address',
                                        'ua.email',
                                        'ua.phone_number',
                                        'ua.postal_code',
                                        'ua.landmark',
                                        'countries.name as country_name',
                                        'states.name as state_name',
                                        'cities.name as city_name'
                                    )
                                    ->get();

            $cancelled_orders_count = $cancelled_orders->count();
            $cancelled_orders = $cancelled_orders->toArray();

            if (!empty($cancelled_orders)) {
                foreach ($cancelled_orders as &$cancelled_order) {
                    $productId = $cancelled_order['product_id'];

                    $frontGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_front', 1)
                        ->value('graphic');

                    $backGraphic = \DB::table('product_graphics')
                        ->where('product_id', $productId)
                        ->where('is_back', 1)
                        ->value('graphic');

                    $graphics = [
                        !empty($frontGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $frontGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",

                        !empty($backGraphic)
                            ? config('constant.PRODUCT_IMAGE_URL') . $backGraphic
                            : config('constant.IMAGE_URL') . "noimage.png",
                    ];

                    $cancelled_order['product_image'] = $graphics;
                }
            }
            // echo "<pre>"; print_r($active_orders); die;
            return view('orders.index',compact('active_orders', 'delivered_orders', 'cancelled_orders', 'cancelled_orders_count', 'active_orders_count', 'delivered_orders_count'));
        } catch (Exception $e) {
            Log::error($e);
            return redirect()->back()->with(['error' => 'Somethig went wrong', 'error_msg' => $e->getMessage()]);
        }
    }

    public function wallethistory(Request $request)
    {
        try {
            $user = User::where('id',Auth::user()->id)->first();
            $userId = Auth::user()->id;

            $redeemedamount = WalletHistory::where('user_id', $user->id)->where('type', 'debit')->sum('amount');
            $totalrefund = WalletHistory::where('user_id', $user->id)
                ->where('type', 'credit')
                ->where('description', 'like', '%refund%')
                ->sum('amount');
            
            return view('wallethistory.index',compact('redeemedamount','totalrefund'));
        } catch (Exception $e) {
            Log::error($e);
            return redirect('/')->with(['error' => 'Somethig went wrong', 'error_msg' => $e->getMessage()]);
        }
    }

    public function referalhistory(Request $request)
    {
        try {
            $user = User::where('id',Auth::user()->id)->first();
            $userId = Auth::user()->id;

            $referralLink = url('?referral=' . Auth::user()->user_referral_code);
            $shareTitle = 'Join me on '.env('APP_NAME','Lavina').'! Use my referral link.';

            // $share_buttons = \Jorenvh\Share\ShareFacade::page($referralLink, $shareTitle)
            //     ->facebook()
            //     ->twitter()
            //     ->linkedin()
            //     ->whatsapp()
            //     ->telegram()
            //     ->reddit();

            return view('referalhistory.index',compact('referralLink','shareTitle'));
        } catch (Exception $e) {
            Log::error($e);
            return redirect('/')->with(['error' => 'Somethig went wrong', 'error_msg' => $e->getMessage()]);
        }
    }

    public function setPrimaryAddress(Request $request){
        $userId = Auth::user()->id;
        DB::beginTransaction();
        try {
            UserAddress::where('user_id', $userId)->where('type', $request->type)->update(['is_primary' => 0]);
            $address = UserAddress::where('id', $request->addressId)->where('user_id', $userId)->where('type', $request->type)->first();
            if (!$address) {
                return response()->json(['success' => false, 'message' => 'Address not found.'], 404);
            }
            $address->is_primary = 1;
            $address->save();
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Address successfully set as primary.']);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error setting primary address: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to set primary address.'], 500);
        }        
    }

    public function getUserAddress(Request $request, $addressId) {
        
        if (empty($addressId)) {
            return response()->json(['error' => 'Address ID is required.'], 400);
        }
        if(!is_numeric($addressId)){
            $addressId = base64_decode($addressId);
        }

        $address = UserAddress::where('id', $addressId)->first();           
        
        if (!$address) {
            return response()->json(['error' => 'Address not found.'], 404);
        }
        
        $name = $address->name;
        $parts = explode(' ', $name, 2);
        $firstname = $parts[0];
        $lastname = isset($parts[1]) ? $parts[1] : '';

        $states = State::where('country_id', $address->country_id)->get();
        $cities = City::where('state_id', $address->state_id)->get();

        return response()->json([
            'country' => $address->country_id,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'address' => $address->address,
            'addressSecond' => $address->landmark,
            'state' => $address->state_id,
            'city' => $address->city_id,
            'city_name' => $address->city->name ?? '',
            'postal_code' => $address->postal_code,
            'phone' => $address->phone_number,
            //'address_place_type' => ($address->address_type ==1 ? 'Home' : ($address->address_type ==2? 'Office': 'Others') ),
            'address_place_type' => $address->address_type,
            'address_id' => $addressId,
            'states' => $states,
            'cities' => $cities,
        ]);
        
        //echo "<pre>@@".$addressId; print_r($userAddresses); exit;
    }

}
