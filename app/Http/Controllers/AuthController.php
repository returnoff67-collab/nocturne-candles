<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\PriceGroup;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cartService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors(['email' => "Too many login attempts. Please try again in {$seconds} seconds."])->onlyInput('email');
        }

        $oldSessionId = $request->session()->getId();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()->withErrors(['email' => 'Invalid e-mail or password.'])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        /** @var User $user */
        $user = Auth::user();
        if ($user->is_blocked) {
            Auth::logout();

            return back()->withErrors(['email' => 'Your account has been suspended. Please contact support.']);
        }

        $request->session()->regenerate();
        $cartService->mergeSessionCart($oldSessionId, \App\Models\Cart::firstOrCreate(['user_id' => $user->id]));
        ActivityLog::record('auth.login', $user, "User {$user->email} logged in");

        return redirect()->intended(route('account.index'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cartService): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:person,company'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:40'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
            'consent' => ['accepted'],
            'legal_name' => ['nullable', 'required_if:type,company', 'string', 'max:255'],
            'unp_inn' => ['nullable', 'required_if:type,company', 'string', 'max:30'],
            'legal_address' => ['nullable', 'required_if:type,company', 'string', 'max:500'],
            'iban' => ['nullable', 'required_if:type,company', 'string', 'max:50'],
            'bank_name' => ['nullable', 'required_if:type,company', 'string', 'max:255'],
            'bic' => ['nullable', 'required_if:type,company', 'string', 'max:20'],
            'contact_position' => ['nullable', 'string', 'max:120'],
        ]);

        $oldSessionId = $request->session()->getId();
        $defaultGroup = PriceGroup::where('is_default', true)->first();

        $user = User::create([
            'type' => $data['type'],
            'role' => User::ROLE_CLIENT,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'price_group_id' => $defaultGroup?->id,
        ]);

        if ($data['type'] === User::TYPE_COMPANY && ! empty($data['legal_name'])) {
            Company::create([
                'user_id' => $user->id,
                'legal_name' => $data['legal_name'],
                'unp_inn' => $data['unp_inn'],
                'legal_address' => $data['legal_address'],
                'iban' => $data['iban'],
                'bank_name' => $data['bank_name'],
                'bic' => $data['bic'],
                'contact_position' => $data['contact_position'] ?? null,
            ]);
        }

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();
        $cartService->mergeSessionCart($oldSessionId, \App\Models\Cart::firstOrCreate(['user_id' => $user->id]));

        return redirect()->route('verification.notice');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function verificationNotice(): View|RedirectResponse
    {
        if (Auth::user()?->hasVerifiedEmail()) {
            return redirect()->route('account.index');
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('account.index')->with('success', 'Your e-mail has been verified! You can now place orders.');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('account.index');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'A new verification link has been sent to your e-mail.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'If an account exists for that e-mail, a password reset link has been sent.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password reset successfully. You can now sign in.')
            : back()->withErrors(['email' => __($status)]);
    }
}
