<?php

namespace App\Application\Services;

use App\Application\Contracts\PostImageStorage;
use App\Application\Contracts\PostLikeRepositoryInterface;
use App\Application\Contracts\PostRepositoryInterface;
use App\Application\Contracts\UserRepositoryInterface;
use App\Domain\Models\Post;
use App\Domain\Models\User;
use Illuminate\Http\UploadedFile;

class PostService
{
    public function __construct(
        private PostImageStorage $images,
        private UserRepositoryInterface $users,
        private PostRepositoryInterface $posts,
        private PostLikeRepositoryInterface $likes,
    ) {}

    public function heifPreview(UploadedFile $image): string
    {
        return $this->images->heifPreview($image);
    }

    public function feed(User $user)
    {
        return $this->posts->feedFor($user);
    }

    public function byAuthor(User $author, User $viewer)
    {
        return $this->posts->byAuthor($author, $viewer);
    }

    public function show(int|string $id, User $viewer): Post
    {
        return $this->posts->findForShow($id, $viewer);
    }

    public function find(int|string $id): Post
    {
        return $this->posts->findOrFail($id);
    }

    public function adminList()
    {
        return $this->posts->paginate(15);
    }

    public function adminEditData(Post $post): array
    {
        $post = $this->posts->forEditing($post);

        return [
            'id' => $post->id,
            'content' => $post->content,
            'image' => $post->image,
            'author' => $post->user?->name,
        ];
    }

    public function create(User $user, array $data, ?UploadedFile $image = null): Post
    {
        $path = $image ? $this->images->store($image) : null;
        try {
            return $this->posts->create([
                'user_id' => $user->id,
                'content' => $data['content'],
                'image' => $path,
            ]);
        } catch (\Throwable $exception) {
            if ($path !== null) {
                $this->images->delete($path);
            }
            throw $exception;
        }
    }

    public function update(Post $post, array $data, ?UploadedFile $image = null): Post
    {
        $payload = ['content' => $data['content']];
        $path = $image ? $this->images->store($image) : null;
        if ($image || ! empty($data['remove_image'])) {
            $payload['image'] = $path;
        }

        try {
            $updated = $this->posts->update($post->id, $payload);
        } catch (\Throwable $exception) {
            if ($path !== null) {
                $this->images->delete($path);
            }
            throw $exception;
        }

        if ($post->image && array_key_exists('image', $payload)) {
            $this->images->delete($post->image);
        }

        return $updated;
    }

    public function delete(Post $post): void
    {
        $this->posts->delete($post->id);
        if ($post->image) {
            $this->images->delete($post->image);
        }
    }

    public function toggleLike(Post $post, User $user): bool
    {
        return $this->posts->toggleLike($post, $user);
    }

    public function likesPage()
    {
        return $this->likes->paginate(20);
    }

    public function likeOptions(): array
    {
        return [
            'users' => $this->users->options(),
            'posts' => $this->posts->options(),
        ];
    }

    public function updateLike(int $id, array $data): void
    {
        $this->likes->update($id, $data);
    }

    public function deleteLike(int|string $id): void
    {
        $this->likes->delete($id);
    }
}
