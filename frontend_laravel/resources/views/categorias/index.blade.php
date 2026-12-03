@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
  <h1 class="h3 mb-3">Categorías</h1>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($categorias as $categoria)
        <tr>
          <td>{{ $categoria['id_categoria'] }}</td>
          <td>{{ $categoria['nombre'] }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="2" class="text-center text-muted">No hay categorías registradas.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection
