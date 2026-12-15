@extends('layouts.app')
@section('titulo', 'Entrar')

@section('conteudo')
    <div class="page-header">
        <h1>Entrar</h1>
        <p>Acesse sua conta para continuar.</p>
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
    </div>
        @endif

        @if (session('erro'))
            <div class="alert alert-error">
                <p>{{ session('erro') }}</p>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success" data-auto-dismiss="4000">
                <p>{{ session('status') }}</p>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="post">
            @csrf
            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="voce@exemplo.com" required>
            </div>

            <div class="field">
                <label for="password">Senha</label>
                <input class="input" type="password" id="password" name="password" placeholder="Sua senha" required>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Entrar</button>
            </div>
        </form>

        <div class="auth-note">
            <a href="{{ route('password.request') }}">Esqueci a senha</a>
            <span aria-hidden="true"> · </span>
            <a href="{{ route('register') }}">Criar conta</a>
        </div>

    </div>
@endsection