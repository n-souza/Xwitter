@extends('layouts.app')
@section('titulo', 'Novo Post')
@section('conteudo')
    <div class="page-header">
        <h1>Novo post</h1>
        <p>Compartilhe algo com o feed.</p>
    </div>

    <div class="card form-card">
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="post">
            @csrf

            <div class="field">
                <label for="body">Conteúdo</label>
                <textarea class="textarea" id="body" name="body" rows="4" maxlength="280"
                          placeholder="O que você quer compartilhar?" data-autoresize>{{ old('body') }}</textarea>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Publicar</button>
                <a class="btn btn-ghost" href="{{ route('home') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection