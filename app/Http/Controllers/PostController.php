<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePostRequest;
use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        private PostRepositoryInterface $postRepository,
        private PostService $postService,
    ) {}

    public function index(): View
    {
        $posts = $this->postRepository->all();

        return view('feed', [
            'posts' => $posts,
        ]);
    }

    public function show(Post $post): View
    {
        $comments = $post->comments()
            ->with('user')
            ->oldest()
            ->get();

        $byParent = $comments->groupBy('parent_id');

        foreach ($comments as $comment) {
            $comment->setRelation(
                'replies',
                $byParent->get($comment->id, collect())->values(),
            );
        }

        $roots = $comments
            ->whereNull('parent_id')
            ->sortByDesc('created_at')
            ->values();

        defer(function () use ($post) {
            Log::info('post_visualizado', ['post_id' => $post->id]);
        });

        return view('post', [
            'post' => $post,
            'comments' => $roots]);
    }

    public function image(Post $post): Response
    {
        if (! $post->hasImage() || $post->image_data === null) {
            abort(404);
        }

        // A URL leva ?v=updated_at, então o navegador pode guardar a imagem em cache por bastante tempo.
        return response(base64_decode($post->image_data), 200, [
            'Content-Type' => $post->image_mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function apiShow(Post $post): JsonResponse
    {
        return response()->json([
            'id' => $post->id,
            'body' => $post->body,
            'created_at' => $post->created_at->toISOString(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('post-create');
    }

    public function store(CreatePostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);

        $this->postService->create($request->user(), $request->toDto());

        return redirect()->route('home')->with('status', 'Post publicado');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $this->postService->delete($post);

        return redirect()->route('home')->with('status', 'Post apagado.');
    }
}
