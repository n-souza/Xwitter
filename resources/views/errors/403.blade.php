@extends('layouts.app')
@section('titulo', 'Acesso Negado')
@section('conteudo')
    <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
        <p class="muted" style="font-size: 0.9rem; margin-bottom: 0.5rem;">ERRO</p>
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; color: #c4b5fd;">403</h1>
        <p class="muted" style="margin-bottom: 1.5rem;">{{ $exception->getMessage() ?: 'Você não tem permissão.' }}</p>
        <a class="btn" href="{{ route('home') }}">Voltar para a Home</a>
    </div>
@endsection