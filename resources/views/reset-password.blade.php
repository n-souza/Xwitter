@extends('layouts.app')
@section('titulo', 'Nova senha')
@section('conteudo')
    <div class="page-header">
        <h1>Redefinir senha</h1>
        <p>Escolha uma nova senha para sua conta.</p>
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

        <form action="{{ route('password.update') }}" method="post">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ old('email', $email) }}">

            <div class="field">
                <label for="password">Nova senha</label>
                <input class="input" type="password" id="password" name="password" placeholder="Sua nova senha" autocomplete="new-password" required>
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar nova senha</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation" placeholder="Repita a nova senha" autocomplete="new-password" required>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Salvar nova senha</button>
            </div>
        </form>

        <p class="auth-note"><a href="{{ route('login') }}">Voltar para o login</a></p>
    </div>
@endsection
