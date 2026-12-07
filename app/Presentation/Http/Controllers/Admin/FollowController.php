<?php

namespace App\Presentation\Http\Controllers\Admin;

use App\Application\Services\UserService;
use App\Domain\Models\Follow;
use App\Presentation\Http\Controllers\Controller;
use App\Presentation\Http\Requests\UpdateFollowRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FollowController extends Controller
{
    public function __construct(private UserService $users) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Follows/Index', [
            'follows' => $this->users->followsPage(),
        ]);
    }

    public function edit(Follow $follow): View
    {
        return view('admin.follows.edit', [
            'follow' => $follow,
            ...$this->users->followOptions(),
        ]);
    }

    public function update(UpdateFollowRequest $request, Follow $follow): RedirectResponse
    {
        $this->users->updateFollow($follow->id, $request->validated());

        return redirect()->route('admin.follows.index')->with('success', 'Follow saved.');
    }

    public function destroy(Follow $follow): RedirectResponse
    {
        $this->users->deleteFollow($follow->id);

        return redirect()->route('admin.follows.index')->with('success', 'Follow removed.');
    }
}
