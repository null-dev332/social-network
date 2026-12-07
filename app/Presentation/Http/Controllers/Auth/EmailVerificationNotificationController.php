<?php

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Services\AuthenticationService;
use App\Presentation\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function __construct(private AuthenticationService $auth) {}

    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $this->auth->sendVerification($request->user());

        return back()->with('status', 'verification-link-sent');
    }
}
