@extends('layouts.app')
@section('titulo', 'Painel')
@section('conteudo')
    <h1>Painel</h1>
    <p>Logado como: {{ session('usuario') }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
    </form>
@endsection