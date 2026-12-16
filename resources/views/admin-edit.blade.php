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
                <input class="input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" autocomplete="name" required>
            </div>

            <div class="field">
                <label for="email">E-mail</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="role">Papel</label>
                <select class="input" id="role" name="role" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', $user->role->value) === $role->value)>
                            {{ $role->value }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="password">Nova senha (opcional)</label>
                <input class="input" id="password" name="password" type="password" autocomplete="new-password">
            </div>

            <div class="field">
                <label for="password_confirmation">Confirmar nova senha</label>
                <input class="input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Salvar alterações</button>
                <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
