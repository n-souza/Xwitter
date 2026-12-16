@extends('layouts.app')
@section('titulo', 'Esqueci senha')
@section('conteudo')
    <div class="page-header">
        <h1>Esqueci a senha</h1>
        <p>Informe seu e-mail para receber um link de redefinição.</p>
    </div>

    <div class="card form-card">
        @if (session('status'))
            <div class="alert alert-success" data-auto-dismiss="4000">
                <p>{{ session('status') }}</p>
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

        <form action="{{ route('password.email') }}" method="post">
            @csrf
            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="voce@exemplo.com" autocomplete="email" required>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Enviar link</button>
            </div>
        </form>

        <p class="auth-note"><a href="{{ route('login') }}">Voltar para o login</a></p>
    </div>
@endsection
