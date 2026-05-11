<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\UserActivity;
use App\Support\SimpleCaptcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $captcha = SimpleCaptcha::generate('captcha.auth.login');

        return view('auth.login', compact('captcha'));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        // Rotate remember token on successful login for stronger persistent-session security.
        if ($request->boolean('remember')) {
            $request->user()->setRememberToken(Str::random(60));
            $request->user()->save();
        }
        $request->user()->update(['last_login_at' => now()]);
        UserActivity::query()->create([
            'user_id' => $request->user()->id,
            'type' => 'login_success',
            'ip_address' => $request->ip(),
            'meta' => ['user_agent' => $request->userAgent()],
        ]);

        return redirect()->intended(route('dashboard', absolute: false));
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
