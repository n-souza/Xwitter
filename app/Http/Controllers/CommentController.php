<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function __construct(
        private CommentService $commentService,
    ) {}

    public function store(CommentRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('create', Comment::class);

        $this->commentService->create($request->user(), $post, $request->toDto());

        return redirect()->route('posts.show', $post)->with('status', 'Comentário publicado.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $post = $comment->post;

        $this->authorize('delete', $comment);

        $this->commentService->delete($comment);

        return redirect()->route('posts.show', $post)->with('status', 'Comentário apagado.');
    }
}
