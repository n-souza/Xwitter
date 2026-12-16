@extends('layouts.app')

@section('titulo', 'Acesso negado')

@section('conteudo')
    <div class="card">
        <h1 style="margin-bottom: 0.5rem;">Acesso negado</h1>
        <p class="muted" style="margin-bottom: 1.5rem;">{{ $exception->getMessage() ?: 'Você não tem permissão para acessar esta página.' }}</p>
        <a class="btn btn-ghost" href="{{ route('painel') }}">Voltar ao painel</a>
    </div>
@endsection
