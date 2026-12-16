<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PostRepository implements PostRepositoryInterface
{
    public function current(): ?Post
    {
        return Post::query()->first();
    }

    public function all(): Collection
    {
        return Post::query()
            ->with('user')
            ->withCount('comments')
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Post
    {
        return Post::query()->with('user')->find($id);
    }

    public function create(User $user, string $body): Post
    {
        return Post::create([
            'user_id' => $user->id,
            'body' => $body,
        ]);
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }
}
