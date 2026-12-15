@extends('layouts.app')

@section('titulo', 'Xwitter')

@section('conteudo')
    <article>
        <p>{{ $post->body }}</p>
        <small>Postado em {{ $post->created_at->format('d/m/Y H:i') }}</small>
    </article>

    @if (session('status'))
        <p style="color: green">{{ session('status') }}</p>
    @endif

    <section>
        <h2>{{ $post->comments()->count() }} comentario(s)</h2>

        @forelse ($comments as $comment)
            <div>
                <strong>{{ $comment->user->name }}</strong>
                <small>{{ $comment->created_at->format('d/m/Y H:i') }}</small>
                <p>{{ $comment->body }}</p>
                @if ($isAdmin)
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Apagar</button>
                    </form>
                @endif
            </div>
        @empty
            <p>Nenhum comentario ainda.</p>
        @endforelse
    </section>

    @if (session()->has('user_id'))
        @if ($errors->any())
            <ul style="color: red">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('comments.store') }}" method="post">
            @csrf
            <textarea name="body" rows="3" cols="40">{{ old('body') }}</textarea>
            <button type="submit">Comentar</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Entre</a> para comentar.</p>
    @endif
@endsection