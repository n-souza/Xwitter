<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function __construct(
        private CommentService $commentService,
        private UserRepositoryInterface $userRepository,
    ) {}

    public function store(CommentRequest $request, Post $post): RedirectResponse
    {
        $user = $this->userRepository->findById((int) $request->session()->get('user_id'));

        if (! $user) {
            abort(404);
        }

        $this->commentService->create($user, $post, $request->toDto());

        return redirect()->route('posts.show', $post)->with('status', 'Comentario publicado');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $post = $comment->post;

        $this->authorize('delete', $comment);

        $this->commentService->delete($comment);

        return redirect()->route('posts.show', $post)->with('status', 'Comentario apagado.');
    }
}
