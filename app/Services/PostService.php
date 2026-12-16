<?php

namespace App\Services;

use App\DTOs\CreatePostDto;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class PostService
{
    public function __construct(private PostRepositoryInterface $posts) {}

    public function create(User $user, CreatePostDto $dto): Post
    {
        $imagePath = $dto->image
            ? Storage::disk('public')->putFile('posts', $dto->image)
            : null;

        return $this->posts->create(
            $user,
            $dto->body,
            $imagePath ?: null,
        );
    }

    public function delete(Post $post): void
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $this->posts->delete($post);
    }
}
