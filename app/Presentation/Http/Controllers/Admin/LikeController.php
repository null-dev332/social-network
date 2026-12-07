<?php

namespace App\Presentation\Http\Controllers\Admin;

use App\Application\Services\PostService;
use App\Domain\Models\PostLike;
use App\Presentation\Http\Controllers\Controller;
use App\Presentation\Http\Requests\UpdateLikeRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LikeController extends Controller
{
    public function __construct(private PostService $posts) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Likes/Index', [
            'likes' => $this->posts->likesPage(),
        ]);
    }

    public function edit(PostLike $like): View
    {
        return view('admin.likes.edit', [
            'like' => $like,
            ...$this->posts->likeOptions(),
        ]);
    }

    public function update(UpdateLikeRequest $request, PostLike $like): RedirectResponse
    {
        $this->posts->updateLike($like->id, $request->validated());

        return redirect()->route('admin.likes.index')->with('success', 'Like saved.');
    }

    public function destroy(PostLike $like): RedirectResponse
    {
        $this->posts->deleteLike($like->id);

        return redirect()->route('admin.likes.index')->with('success', 'Like deleted.');
    }
}
