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
        // A imagem vai para o banco (base64): o disco do container no Render é efêmero.
        $imageData = $dto->image ? base64_encode($dto->image->get()) : null;
        $imageMime = $dto->image?->getMimeType();

        return $this->posts->create($user, $dto->body, $imageData, $imageMime);
    }

    public function delete(Post $post): void
    {
        $this->posts->delete($post);
    }
}
