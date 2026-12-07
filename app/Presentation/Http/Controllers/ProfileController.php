<?php

namespace App\Presentation\Http\Controllers;

use App\Application\Services\AuthenticationService;
use App\Application\Services\UserService;
use App\Presentation\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(private UserService $users) {}

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
            'bio' => $request->user()->bio,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $this->users->updateProfile($request->user(), $request->validated());

        return Redirect::route('profile.edit');
    }

    public function destroy(Request $request, AuthenticationService $auth): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        $auth->logout();

        $this->users->deleteAccount($user);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
