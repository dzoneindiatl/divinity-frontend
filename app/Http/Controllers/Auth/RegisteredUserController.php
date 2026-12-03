<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;
use DB,Redirect,Session,Config,Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'password'   =>  ['required', Rules\Password::defaults(), Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
            'email' => ['required','email', Rule::unique('users')->where('user_role_id',config('constant.ROLE_ID.CUSTOMER_ROLE_ID'))],
            'phone_number' =>  ['required','numeric', Rule::unique('users')->where('user_role_id',config('constant.ROLE_ID.CUSTOMER_ROLE_ID')),'digits:10'],

        ]);

        DB::beginTransaction();
        $originalString = $request->first_name." ".$request->last_name;
        $lowercaseString = Str::lower($originalString);
        $baseSlug = Str::slug($lowercaseString, '-');
        $alreadyAddedName = User::where('slug', $baseSlug)->first();

        if (!is_null($alreadyAddedName)) {
            $suffix = 1;
            while (User::where('slug', $baseSlug . '-' . $suffix)->exists()) {
                $suffix++;
            }
            $slug = $baseSlug . '-' . $suffix;
        } else {
            $slug = $baseSlug;
        }

        $obj                                = new User;
        $obj->user_role_id                  = config('constant.ROLE_ID.CUSTOMER_ROLE_ID');
        $obj->slug                          = !empty($slug) ? $slug : "";
        $obj->name                          = $originalString;
        $obj->email                         = $request->input('email');
        $obj->phone_number                  = $request->input('phone_number');
        $obj->date_of_birth                 = NULL;
        $obj->gender                        = NULL;
        $obj->user_referral_code            = $request->input('user_referral_code') ?? NULL;
        $obj->wallet_avl_balance            = 0;
        $obj->password                      =  Hash::make($request->input('password'));
        $obj->is_verified                   = 1;
        $obj->is_active                     = 1;
        $obj->is_approved                   = 1;

        $obj->save();
        if(!empty($obj->id)){

            event(new Registered($obj));
            DB::commit();

            Session()->flash('success', trans("You have been registered successfully. Please login to access your dashboard."));
            return Redirect::route('login');
        }
        else{
            DB::rollback();
            Session()->flash('error', 'Something Went Wrong');
            return Redirect::route('register');
        }
    }
}
