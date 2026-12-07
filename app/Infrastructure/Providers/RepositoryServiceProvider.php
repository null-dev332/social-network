<?php

namespace App\Infrastructure\Providers;

use App\Application\Contracts\CommentRepositoryInterface;
use App\Application\Contracts\FollowRepositoryInterface;
use App\Application\Contracts\MessageRepositoryInterface;
use App\Application\Contracts\PostImageStorage;
use App\Application\Contracts\PostLikeRepositoryInterface;
use App\Application\Contracts\PostRepositoryInterface;
use App\Application\Contracts\UserRepositoryInterface;
use App\Infrastructure\Repositories\CommentRepository;
use App\Infrastructure\Repositories\FollowRepository;
use App\Infrastructure\Repositories\MessageRepository;
use App\Infrastructure\Repositories\PostLikeRepository;
use App\Infrastructure\Repositories\PostRepository;
use App\Infrastructure\Repositories\UserRepository;
use App\Infrastructure\Storage\PublicPostImageStorage;
use Illuminate\Support\ServiceProvider;

// bind repository interfaces to the implementations
class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PostImageStorage::class, PublicPostImageStorage::class);
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(CommentRepositoryInterface::class, CommentRepository::class);
        $this->app->bind(MessageRepositoryInterface::class, MessageRepository::class);
        $this->app->bind(PostLikeRepositoryInterface::class, PostLikeRepository::class);
        $this->app->bind(FollowRepositoryInterface::class, FollowRepository::class);
    }
}
