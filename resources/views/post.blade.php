@extends('layouts.app')

@section('titulo', 'Post')

@section('conteudo')
    <article class="card post-card">
        <p class="post-body">{{ $post->body }}</p>
        @if ($post->imageUrl())
            <img class="post-image" src="{{ $post->imageUrl() }}" alt="Imagem do post" loading="lazy">
        @endif
        <small class="post-meta">
            por {{ $post->user?->name ?? 'Usuário removido' }}
            <span aria-hidden="true"> · </span>
            Postado em {{ $post->created_at->format('d/m/Y H:i') }}
        </small>

        @can('delete', $post)
            <div class="comment-actions">
                <form action="{{ route('posts.destroy', $post) }}" method="post" data-confirm="Tem certeza que deseja apagar este post?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Apagar post</button>
                </form>
            </div>
        @endcan
    </article>

    @if (session('status'))
        <div class="alert alert-success" data-auto-dismiss="4000">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <section class="card" style="margin-top: 1rem;">
        <div class="section-title">
            <h2>Comentários</h2>
            <span class="count-pill">{{ $post->comments()->where('is_deleted', false)->count() }}</span>
        </div>

        <div class="comments-list">
            @forelse ($comments as $comment)
                @include('comments.thread', ['comment' => $comment, 'post' => $post])
            @empty
                <p class="empty-state">Nenhum comentário ainda. Seja o primeiro!</p>
            @endforelse
        </div>

        <hr class="divider">

        @if (auth()->check())
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('comments.store', $post) }}" method="post">
                @csrf
                <div class="field">
                    <label for="body">Novo comentário</label>
                    <textarea class="textarea" id="body" name="body" rows="3" placeholder="Escreva seu comentário..." data-autoresize>{{ old('body') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Comentar</button>
                </div>
            </form>
        @else
            <p class="auth-note"><a href="{{ route('login') }}">Entre</a> para comentar.</p>
        @endif
    </section>
@endsection
