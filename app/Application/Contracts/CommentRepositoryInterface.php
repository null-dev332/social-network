<?php

namespace App\Application\Contracts;

use App\Domain\Models\Comment;

interface CommentRepositoryInterface extends RepositoryInterface
{
    public function forEditing(Comment $item): Comment;
}
