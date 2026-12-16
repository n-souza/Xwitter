<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\CommentRepositoryInterface;

class CommentRepository implements CommentRepositoryInterface
{
    public function create(User $user, Post $post, string $body, ?int $parent_id = null): Comment
    {
        return $user->comments()
            ->chaperone()
            ->create([
                'post_id' => $post->id,
                'body' => $body,
                'parent_id' => $parent_id,
            ]);
    }

    public function delete(Comment $comment): void
    {
        if ($comment->replies()->exists()) {
            $comment->is_deleted = true;
            $comment->body = '';
            $comment->removed_at = now();
            $comment->save();

            return;
        }

        $parent = $comment->parent;

        $comment->delete();

        if ($parent && $parent->is_deleted && ! $parent->replies()->exists()) {
            $parent->delete();
        }
    }
}
