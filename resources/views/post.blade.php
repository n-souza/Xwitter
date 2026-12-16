@extends('layouts.app')

@section('titulo', 'Post')

@section('conteudo')
    <article class="card post-card">
        <p class="post-body">{{ $post->body }}</p>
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
            <span class="count-pill">{{ $post->comments()->count() }}</span>
        </div>

        <div class="comments-list">
            @forelse ($comments as $comment)
                <div class="comment">
                    <div class="comment-header">
                        <strong class="comment-author">{{ $comment->user->name }}</strong>
                        <small class="comment-time">{{ $comment->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <p class="comment-body">{{ $comment->body }}</p>
                    @can('delete', $comment)
                        <div class="comment-actions">
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" data-confirm="Tem certeza que deseja apagar este comentário?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Apagar</button>
                            </form>
                        </div>
                    @endcan
                </div>
            @empty
                <p class="empty-state">Nenhum comentário ainda. Seja o primeiro!</p>
            @endforelse
        </div>

        <hr class="divider">

        @if (session()->has('user_id'))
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
                    <button type="submit" class="btn">Comentar</button>
                </div>
            </form>
        @else
            <p class="auth-note"><a href="{{ route('login') }}">Entre</a> para comentar.</p>
        @endif
    </section>
@endsection