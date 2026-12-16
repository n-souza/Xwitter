@extends('layouts.app')

@section('titulo', 'Administração')

@section('conteudo')
    <div class="page-header">
        <h1>Administração de usuários</h1>
        <p>Gerencie contas, papéis e status de acesso.</p>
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
                <article class="comment">
                    <div class="comment-header">
                        <strong class="comment-author">{{ $usuario->name }}</strong>
                        <small class="comment-time">{{ $usuario->email }}</small>
                    </div>

                    <p class="comment-body">Papel: {{ $usuario->role->value }}<br>Situação: {{ $usuario->active ? 'Ativo' : 'Inativo' }}</p>

                    <div class="comment-actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.users.edit', $usuario) }}">Editar</a>

                        @if (session('user_id') !== $usuario->id)
                            <form action="{{ route('admin.users.toggle-active', $usuario) }}" method="post" class="inline-form" data-confirm="{{ $usuario->active ? 'Tem certeza que deseja inativar este usuário?' : 'Tem certeza que deseja reativar este usuário?' }}">
                                @csrf
                                <button class="btn btn-danger btn-sm" type="submit">
                                    {{ $usuario->active ? 'Inativar' : 'Reativar' }}
                                </button>
                            </form>
                        @else
                            <span class="muted">Sua conta</span>
                        @endif
                    </div>
                </article>
            @empty
                <p class="empty-state">Nenhum usuário encontrado.</p>
            @endforelse
        </div>
    </div>
@endsection
