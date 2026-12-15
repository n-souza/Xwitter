@extends('layouts.app')
@section('titulo', 'Area Admin')
@section('conteudo')
    <h1>Area do administrador</h1>
    <p>Somente papel admin chega aqui.</p>
    <p>Papel na sessao: {{ session('role') }}</p>
@endsection