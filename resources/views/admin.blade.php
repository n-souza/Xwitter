@extends('layouts.app')
@section('titulo', 'Área Admin')
@section('conteudo')
    <div class="page-header">
        <h1>Área do administrador</h1>
        <p>Somente papel admin chega aqui.</p>
    </div>

    <div class="card">
        <p>Papel na sessão: <strong>{{ session('role') }}</strong></p>
    </div>
@endsection