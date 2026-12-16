@extends('layouts.app')

@section('titulo', 'Feed')

@section('conteudo')
    <div class="page-header">
        <h1>Feed</h1>
        <p>As publicações mais recentes.</p>

        @if (session()->has('user_id'))
            <a class="btn btn-primary" href="{{ route('posts.create') }}">Novo post</a>
        @else
            <p class="auth-note"><a href="{{ route('login') }}">Entre</a> para publicar.</p>
        @endif
    </div>

    @if (session('status'))
        <div class="alert alert-success" data-auto-dismiss="4000">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <div class="comments-list" aria-label="Lista de posts">
        @forelse ($posts as $post)
            <a class="post-card card" href="{{ route('posts.show', $post) }}" aria-label="Abrir post de {{ $post->user?->name ?? 'Usuário removido' }}">
                <p class="post-body">{{ $post->body }}</p>
                @if ($post->imageUrl())
                    <img class="post-image" src="{{ $post->imageUrl() }}" alt="Imagem do post" loading="lazy">
                @endif
                <small class="post-meta">
                    por {{ $post->user?->name ?? 'Usuário removido' }}
                    <span aria-hidden="true"> · </span>
                    {{ $post->created_at->format('d/m/Y H:i') }}
                    <span aria-hidden="true"> · </span>
                    {{ $post->comments_count }} comentário(s)
                </small>
            </a>
        @empty
            <p class="empty-state">Nenhum post ainda.</p>
        @endforelse
    </div>
@endsection
