<?php

use App\Domain\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{id}', fn (User $user, int $id) => $user->id === $id);
