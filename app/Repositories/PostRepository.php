<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PostRepository implements PostRepositoryInterface
{
    public function all(): Collection
    {
        // Não carrega `image_data` no feed: a imagem é buscada pela rota posts.image.
        return Post::query()
            ->select(['id', 'user_id', 'body', 'image_mime', 'created_at', 'updated_at'])
            ->with('user')
            ->withCount(['comments' => fn ($query) => $query->where('is_deleted', false)])
            ->latest()
            ->get();
    }

    public function findById(int $id): ?Post
    {
        return Post::query()->with('user')->find($id);
    }

    public function create(User $user, string $body, ?string $imageData = null, ?string $imageMime = null): Post
    {
        return Post::create([
            'user_id' => $user->id,
            'body' => $body,
            'image_data' => $imageData,
            'image_mime' => $imageData !== null ? $imageMime : null,
        ]);
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }
}
