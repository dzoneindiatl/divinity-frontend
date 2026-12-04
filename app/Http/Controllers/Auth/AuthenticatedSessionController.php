<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use DB;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // move guest cart items to user cart
        $browserId = $request->cookie('browser_id');
        DB::table('cart')->where('browser_id', $browserId)->update(['user_id' => Auth::id(), 'browser_id' => null]);

        $previousUrl = $request->previousUrl;
        if (is_string($previousUrl) && $previousUrl !== '') {
            $previousHost = parse_url($previousUrl, PHP_URL_HOST);
            $previousScheme = parse_url($previousUrl, PHP_URL_SCHEME) ?? $request->getScheme();
            $isLocalPath = str_starts_with($previousUrl, '/') && ! str_starts_with($previousUrl, '//');
            $isSameHost = $previousHost
                && in_array(strtolower($previousScheme), ['http', 'https'], true)
                && strcasecmp($previousHost, $request->getHost()) === 0;

            if ($isLocalPath || $isSameHost) {
                return redirect()->to($previousUrl)->with('success', 'You are logged in succesfully.');
            }
        }

        return redirect()->intended(route('dashboard', absolute: false));
        // return redirect()->back()->with('success', 'You are logged in succesfully.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
