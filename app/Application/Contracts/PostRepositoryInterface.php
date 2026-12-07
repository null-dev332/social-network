<?php

namespace App\Application\Contracts;

use App\Domain\Models\Post;
use App\Domain\Models\User;

interface PostRepositoryInterface extends RepositoryInterface
{
    public function options(): array;

    public function forEditing(Post $item): Post;

    public function feedFor(User $user, int $perPage = 10);

    public function byAuthor(User $author, User $viewer, int $perPage = 12);

    public function findForShow(int|string $id, User $viewer): Post;

    public function toggleLike(Post $post, User $user): bool;
}
