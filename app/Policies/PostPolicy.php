<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return null;
    }

    public function create(User $user): bool
    {
        return $user->active;
    }

    public function delete(User $user, Post $post): bool
    {
        return $post->user_id !== null && $user->id === $post->user_id;
    }
}
