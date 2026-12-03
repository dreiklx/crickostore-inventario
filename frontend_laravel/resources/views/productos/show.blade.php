@extends('layouts.app')

@section('titulo', 'Detalle del producto')

@section('contenido')
  <h1 class="h3 mb-3">Detalle del producto</h1>
  <div class="card">
    <div class="card-body">
      <h2 class="h5 card-title">{{ $producto['nombre'] }}</h2>
      <p><strong>ID:</strong> {{ $producto['id_producto'] }}</p>
      <p><strong>Descripción:</strong> {{ $producto['descripcion'] }}</p>
      <p><strong>Categoría:</strong> {{ $producto['categoria'] }}</p>
      <p><strong>Precio:</strong> ₡{{ number_format($producto['precio'], 0, ',', ' ') }}</p>
      <p><strong>Cantidad:</strong> {{ $producto['cantidad'] }}</p>
      <a href="{{ route('productos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
  </div>
@endsection
