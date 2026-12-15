<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function __construct(
        private CommentService $commentService,
        private PostRepositoryInterface $postRepository,
        private UserRepositoryInterface $userRepository,
    ) {}

    public function store(CommentRequest $request): RedirectResponse
    {
        $post = $this->postRepository->current();
        $user = $this->userRepository->findById((int) $request->session()->get('user_id'));

        if (! $post || ! $user) {
            abort(404);
        }

        $this->commentService->create($user, $post, $request->toDto());

        return redirect()->route('home')->with('status', 'Comentario publicado');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $this->commentService->delete($comment);

        return redirect()->route('home')->with('status', 'Comentario apagado.');
    }
}
