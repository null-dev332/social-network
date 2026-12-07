<?php

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Services\AuthenticationService;
use App\Presentation\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    public function __construct(private AuthenticationService $auth) {}

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $this->auth->verify($request->user());

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
