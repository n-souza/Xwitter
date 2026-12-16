@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <div class="page-header">
        <h1>Entrar</h1>
        <p>Acesse sua conta para publicar e comentar.</p>
    </div>

    <div class="card form-card">
        @if (session('status'))
            <div class="alert alert-success" data-auto-dismiss="5000">
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if (session('erro'))
            <div class="alert alert-error">
                <p>{{ session('erro') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="post">
            @csrf

            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Entrar</button>
            </div>
        </form>

        <p class="auth-note" style="margin-top: 1.25rem;">
            Não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>
        </p>
        <p class="auth-note" style="margin-top: 0.5rem;">
            Esqueceu a senha? <a href="{{ route('password.request') }}">Redefinir</a>
        </p>
    </div>
@endsection
