@extends('layouts.app')
@section('titulo', 'Acesso Negado')
@section('conteudo')
    <h1>403</h1>
    <p>{{ $exception->getMessage() ?: 'Voce nao tem permissao'}}</p>
    <a href="{{ route('home') }}">Home</a>
@endsection
