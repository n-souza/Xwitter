<?php

namespace App\Services;

use App\DTOs\CommentDto;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentService
{
    public function __construct(private CommentRepositoryInterface $comments) {}

    public function create(User $user, Post $post, CommentDto $dto): Comment
    {
        return $this->comments->create($user, $post, $dto->body, $dto->parentId);
    }

    public function delete(Comment $comment): void
    {
        $this->comments->delete($comment);
    }
}
