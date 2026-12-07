<?php

namespace App\Infrastructure\Repositories;

use App\Application\Contracts\CommentRepositoryInterface;
use App\Domain\Models\Comment;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    public function forEditing(Comment $item): Comment
    {
        return $item->loadMissing('user:id,name');
    }

    protected function modelClass(): string
    {
        return Comment::class;
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model->newQuery()
            ->with(['user:id,name', 'post:id,content'])
            ->latest()
            ->paginate($perPage);
    }
}
