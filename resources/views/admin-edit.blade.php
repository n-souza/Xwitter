@extends('layouts.app')

@section('titulo', 'Editar usuário')

@section('conteudo')
    <div class="page-header">
        <h1>Editar usuário</h1>
        <p>Altere os dados de {{ $user->name }}.</p>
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

        <form action="{{ route('admin.users.update', $user) }}" method="post">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Nome</label>
                <input class="input" type="text" id="name" name="name"
                       value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="field">
                <label for="role">Papel</label>
                <select class="input" id="role" name="role" required>
                    <option value="admin" @selected(old('role', $user->role->value) === 'admin')>Admin</option>
                    <option value="user" @selected(old('role', $user->role->value) === 'user')>Usuário</option>
                </select>
            </div>

            <div class="field">
                <label for="password">Nova senha (opcional)</label>
                <input class="input" type="password" id="password" name="password"
                       placeholder="Deixe em branco para manter a atual">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar nova senha</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="Repita apenas se quiser trocar">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Salvar alterações</button>
                <a class="btn btn-ghost" href="{{ route('admin') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection