<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email')));
        $request->merge(['email' => $email]);
        $customerRoleId = config('constant.ROLE_ID.CUSTOMER_ROLE_ID');
        $guestAccount = User::whereRaw('LOWER(email) = ?', [$email])
            ->where('user_role_id', $customerRoleId)
            ->where('is_guest_account', true)
            ->where('is_active', false)
            ->first();

        $emailUniqueRule = Rule::unique('users', 'email');
        $phoneUniqueRule = Rule::unique('users', 'phone_number')
            ->where('user_role_id', $customerRoleId);
        if ($guestAccount) {
            $emailUniqueRule->ignore($guestAccount->id);
            $phoneUniqueRule->ignore($guestAccount->id);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
                Password::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
            'email' => ['required', 'email', $emailUniqueRule],
            'phone_number' => ['required', 'numeric', $phoneUniqueRule, 'digits:10'],
        ]);

        $name = trim($validated['first_name'] . ' ' . $validated['last_name']);

        if ($guestAccount) {
            return $this->sendGuestAccountVerification($request, $guestAccount, $validated, $name);
        }

        $user = DB::transaction(function () use ($customerRoleId, $name, $email, $validated, $request) {
            $user = new User();
            $user->user_role_id = $customerRoleId;
            $user->slug = $this->uniqueSlug($name);
            $user->name = $name;
            $user->email = $email;
            $user->phone_number = $validated['phone_number'];
            $user->date_of_birth = null;
            $user->gender = null;
            $user->user_referral_code = $request->input('user_referral_code');
            $user->wallet_avl_balance = 0;
            $user->password = Hash::make($validated['password']);
            $user->is_verified = 1;
            $user->is_active = 1;
            $user->is_approved = 1;
            $user->is_guest_account = false;
            $user->save();

            return $user;
        });

        event(new Registered($user));

        return redirect()->route('login')
            ->with('success', trans('You have been registered successfully. Please login to access your dashboard.'));
    }

    public function verifyGuestAccount(Request $request, int $user, string $token): RedirectResponse
    {
        $cacheKey = 'guest-account-registration:' . $token;
        $pendingTokenKey = 'guest-account-registration-pending:' . $user;
        $pendingRegistration = Cache::get($cacheKey);

        if (
            ! $pendingRegistration
            || (int) $pendingRegistration['user_id'] !== $user
            || Cache::get($pendingTokenKey) !== $token
        ) {
            return redirect()->route('login')
                ->with('error', 'This verification link has expired. Please register again.');
        }

        $guestAccount = User::whereKey($user)
            ->where('email', $pendingRegistration['email'])
            ->where('is_guest_account', true)
            ->where('is_active', false)
            ->first();

        if (! $guestAccount) {
            Cache::forget($cacheKey);
            Cache::forget($pendingTokenKey);

            return redirect()->route('login')
                ->with('error', 'This guest account can no longer be activated. Please contact support.');
        }

        DB::transaction(function () use ($guestAccount, $pendingRegistration) {
            $guestAccount->name = $pendingRegistration['name'];
            $guestAccount->slug = $this->uniqueSlug($pendingRegistration['name'], $guestAccount->id);
            $guestAccount->phone_number = $pendingRegistration['phone_number'];
            $guestAccount->password = $pendingRegistration['password'];
            $guestAccount->email_verified_at = now();
            $guestAccount->is_verified = 1;
            $guestAccount->is_active = 1;
            $guestAccount->is_guest_account = false;
            $guestAccount->save();
        });

        Cache::forget($cacheKey);
        Cache::forget($pendingTokenKey);

        return redirect()->route('login', ['previousUrl' => route('user.orders', absolute: false)])
            ->with('success', 'Email verified. Your account is active; please log in to view your order history.');
    }

    private function sendGuestAccountVerification(
        Request $request,
        User $guestAccount,
        array $validated,
        string $name
    ): RedirectResponse {
        $token = Str::random(64);
        $cacheKey = 'guest-account-registration:' . $token;
        $pendingTokenKey = 'guest-account-registration-pending:' . $guestAccount->id;
        $previousToken = Cache::get($pendingTokenKey);
        if ($previousToken) {
            Cache::forget('guest-account-registration:' . $previousToken);
        }

        $verificationUrl = URL::temporarySignedRoute(
            'guest-account.verify',
            now()->addHours(24),
            ['user' => $guestAccount->id, 'token' => $token]
        );

        Cache::put($cacheKey, [
            'user_id' => $guestAccount->id,
            'email' => $guestAccount->email,
            'name' => $name,
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
        ], now()->addHours(24));
        Cache::put($pendingTokenKey, $token, now()->addHours(24));

        try {
            Mail::raw(
                "Verify your email address to activate your account and view your guest order history:\n\n{$verificationUrl}\n\nThis link expires in 24 hours.",
                function ($message) use ($guestAccount) {
                    $message->to($guestAccount->email)
                        ->subject('Verify your email address');
                }
            );
        } catch (TransportExceptionInterface $exception) {
            Cache::forget($cacheKey);
            Cache::forget($pendingTokenKey);
            report($exception);

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => 'We could not send the verification email. Please try again later.']);
        }

        return redirect()->route('login')
            ->with('success', 'A verification link has been sent to your email. Verify it to activate your account and access your guest orders.');
    }

    private function uniqueSlug(string $name, ?int $ignoreUserId = null): string
    {
        $baseSlug = Str::slug(Str::lower($name));
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'customer';
        $slug = $baseSlug;
        $suffix = 1;

        while (
            User::where('slug', $slug)
                ->when($ignoreUserId, fn ($query) => $query->where('id', '!=', $ignoreUserId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        return $slug;
    }
}
