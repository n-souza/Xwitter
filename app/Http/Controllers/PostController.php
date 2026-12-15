<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private PostRepositoryInterface $postRepository) {}

    public function show(): View
    {
        $post = $this->postRepository->current();

        if (! $post) {
            abort(404);
        }

        $comments = $post->comments()->with('user')->latest()->limit(20)->get();

        $isAdmin = session('role') === UserRole::Admin->value;

        defer(function () use ($post) {
            Log::info('post_visualizado', ['post_id' => $post->id]);
        });

        return view('post', [
            'post' => $post,
            'comments' => $comments,
            'isAdmin' => $isAdmin]);
    }

    public function apiShow(): JsonResponse
    {
        $post = $this->postRepository->current();
        if (! $post) {
            abort(404);
        }

        return response()->json([
            'id' => $post->id,
            'body' => $post->body,
            'created_at' => $post->created_at->toISOString(),
        ]);
    }
}
