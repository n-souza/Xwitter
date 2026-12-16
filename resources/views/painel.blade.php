@extends('layouts.app')
@section('titulo', 'Painel')
@section('conteudo')
    <div class="page-header">
        <h1>Painel</h1>
        <p>Bem-vindo de volta.</p>
    </div>

    <div class="card">
        <p>Logado como: <strong>{{ auth()->user()->email }}</strong></p>
        <div class="form-actions">
            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-ghost">Sair</button>
            </form>
        </div>
    </div>
@endsection
