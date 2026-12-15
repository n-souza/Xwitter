<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentRepository implements CommentRepositoryInterface
{
    public function create(User $user, Post $post, string $body): Comment
    {
        return $user->comments()
            ->chaperone()
            ->create([
                'post_id' => $post->id,
                'body' => $body,
            ]);
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }
}
