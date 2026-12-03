@extends('layouts.app')

@section('titulo', 'Registrar producto')

@section('contenido')
  <h1 class="h3 mb-3">Registrar producto</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>No se pudo registrar el producto:</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $mensaje)
          <li>{{ $mensaje }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('productos.store') }}" method="post">
    @csrf
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="100"
             class="form-control @error('nombre') is-invalid @enderror" type="text" required />
      @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción</label>
      <textarea id="descripcion" name="descripcion" rows="2" maxlength="255"
                class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion') }}</textarea>
      @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="id_categoria" class="form-label">Categoría</label>
      <select id="id_categoria" name="id_categoria"
              class="form-select @error('id_categoria') is-invalid @enderror" required>
        <option value="">Seleccione una categoría</option>
        @foreach ($categorias as $categoria)
          <option value="{{ $categoria['id_categoria'] }}"
                  @selected(old('id_categoria') == $categoria['id_categoria'])>
            {{ $categoria['nombre'] }}
          </option>
        @endforeach
      </select>
      @error('id_categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="precio" class="form-label">Precio (₡)</label>
      <input id="precio" name="precio" value="{{ old('precio') }}"
             class="form-control @error('precio') is-invalid @enderror"
             type="number" min="1" step="1" required />
      @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
      <label for="cantidad" class="form-label">Cantidad</label>
      <input id="cantidad" name="cantidad" value="{{ old('cantidad') }}"
             class="form-control @error('cantidad') is-invalid @enderror"
             type="number" min="0" step="1" required />
      @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary" type="submit">Guardar producto</button>
    <a class="btn btn-secondary" href="{{ route('productos.index') }}">Cancelar</a>
  </form>
@endsection
