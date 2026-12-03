@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
  <h1 class="h3 mb-3">Productos</h1>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($productos as $producto)
        <tr>
          <td>{{ $producto['id_producto'] }}</td>
          <td>{{ $producto['nombre'] }}</td>
          <td>{{ $producto['categoria'] }}</td>
          <td>₡{{ number_format($producto['precio'], 0, ',', ' ') }}</td>
          <td>{{ $producto['cantidad'] }}</td>
          <td>
            <a class="btn btn-primary btn-sm" href="{{ route('productos.show', $producto['id_producto']) }}">Ver detalle</a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted">No hay productos registrados.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection
