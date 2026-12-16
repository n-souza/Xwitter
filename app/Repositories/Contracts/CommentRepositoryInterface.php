<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

interface CommentRepositoryInterface
{
    public function create(User $user, Post $post, string $body, ?int $parent_id = null): Comment;

    public function delete(Comment $comment): void;
}
