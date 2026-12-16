@extends('layouts.app')
@section('titulo', 'Cadastro')
@section('conteudo')
    <div class="page-header">
        <h1>Cadastrar-se</h1>
        <p>Preencha os dados para se cadastrar.</p>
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

        @if (session('erro'))
            <div class="alert alert-error">
                <p>{{ session('erro') }}</p>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="post">
            @csrf
            <div class="field">
                <label for="name">Nome</label>
                <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Seu nome" autocomplete="name" required>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="voce@exemplo.com" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <input class="input" type="password" id="password" name="password" placeholder="Sua senha" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar senha</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation" placeholder="Repita a senha" autocomplete="new-password" required>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Cadastrar</button>
            </div>
        </form>
        <p class="auth-note"><a href="{{ route('login') }}">Voltar para o login</a></p>
    </div>
@endsection
