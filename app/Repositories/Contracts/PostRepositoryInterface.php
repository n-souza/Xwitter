<?php

namespace App\Repositories\Contracts;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInterface
{
    public function all(): Collection;

    public function findById(int $id): ?Post;

    public function create(User $user, string $body, ?string $imageData = null, ?string $imageMime = null): Post;

    public function delete(Post $post): void;
}
