@extends('layouts.app')

@section('titulo', 'Área Admin')

@section('conteudo')
    <div class="page-header">
        <h1>Área do administrador</h1>
        <p>Gerencie os usuários cadastrados.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" data-auto-dismiss="4000">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="section-title">
            <h2>Usuários</h2>
            <span class="count-pill">{{ $users->count() }}</span>
        </div>

        <div class="comments-list">
            @forelse ($users as $usuario)
                <div class="comment">
                    <div class="comment-header">
                        <strong class="comment-author">{{ $usuario->name }}</strong>
                        <small class="comment-time">{{ $usuario->email }}</small>
                    </div>
                    <p class="muted">
                        Papel: {{ $usuario->role->value }}
                        <span aria-hidden="true"> · </span>
                        Situação: {{ $usuario->active ? 'Ativo' : 'Inativo' }}
                    </p>

                    <div class="comment-actions">
                        @can('update', $usuario)
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.edit', $usuario) }}">Editar</a>
                        @endcan

                        @can('toggleActive', $usuario)
                            <form action="{{ route('admin.users.toggle', $usuario) }}" method="post">
                                @csrf
                                <button class="btn btn-ghost btn-sm" type="submit">
                                    {{ $usuario->active ? 'Inativar' : 'Reativar' }}
                                </button>
                            </form>
                        @endcan
                    </div>
            @empty
                <p class="empty-state">Nenhum usuário cadastrado.</p>
            @endforelse
        </div>
    </div>
@endsection