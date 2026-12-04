<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $userId = Auth::user()->id;
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required','email', Rule::unique('users')->ignore($userId)->where('user_role_id',config('constant.ROLE_ID.CUSTOMER_ROLE_ID'))],
            'phone_number' =>  ['required','numeric', Rule::unique('users')->ignore($userId)->where('user_role_id',config('constant.ROLE_ID.CUSTOMER_ROLE_ID')),'digits:10'],
            'gender'=>['required']
        ]);

        $obj                                = Auth::user();
        $obj->name                          = $request->name;
        $obj->email                         = $request->input('email');
        $obj->phone_number                  = $request->input('phone_number');
        $obj->date_of_birth                 = $request->input('date_of_birth');
        $obj->gender                        = $request->input('gender');
        $obj->save();

        Session()->flash('success', trans("Your profile has been updated successfully."));
      
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
