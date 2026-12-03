@extends('layouts.app')

@section('titulo', 'API no disponible')

@section('contenido')
  <div class="alert alert-danger">
    <h1 class="h5">No se pudo obtener la información</h1>
    <p class="mb-1">{{ $mensaje }}</p>
    <p class="mb-0 small">Dirección configurada en <code>API_URL</code>: <code>{{ $apiUrl }}</code></p>
  </div>
  <a href="{{ url()->current() }}" class="btn btn-primary">Reintentar</a>
@endsection
