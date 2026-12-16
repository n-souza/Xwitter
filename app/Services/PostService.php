<?php

namespace App\Services;

use App\DTOs\CreatePostDto;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\PostRepositoryInterface;

class PostService
{
    public function __construct(private PostRepositoryInterface $posts) {}

    public function create(User $user, CreatePostDto $dto): Post
    {
        return $this->posts->create($user, $dto->body);
    }

    public function delete(Post $post): void
    {
        $this->posts->delete($post);
    }
}
