<?php

namespace App\Application\Services;

use App\Domain\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthenticationService
{
    public function __construct(private UserService $users) {}

    public function login(Request $request): void
    {
        $key = Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)]),
            ]);
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        RateLimiter::clear($key);
    }

    public function register(array $data): void
    {
        $user = $this->users->register($data);
        event(new Registered($user));
        Auth::login($user);
    }

    public function logout(): void
    {
        Auth::guard('web')->logout();
    }

    public function confirmPassword(User $user, string $password): void
    {
        if (! Auth::guard('web')->validate(['email' => $user->email, 'password' => $password])) {
            throw ValidationException::withMessages(['password' => __('auth.password')]);
        }
    }

    public function sendResetLink(array $credentials): string
    {
        return Password::sendResetLink($credentials);
    }

    public function resetPassword(array $credentials): string
    {
        return Password::reset($credentials, function (User $user, string $password) {
            $this->users->resetPassword($user, $password);
            event(new PasswordReset($user));
        });
    }

    public function sendVerification(User $user): void
    {
        $user->sendEmailVerificationNotification();
    }

    public function verify(User $user): void
    {
        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }
    }
}
