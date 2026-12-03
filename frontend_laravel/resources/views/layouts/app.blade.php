<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('titulo') - Inventario</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
  </head>
  <body>
    <nav class="navbar navbar-dark bg-dark mb-4">
      <div class="container">
        <a class="navbar-brand" href="{{ route('productos.index') }}">Inventario</a>
        <div>
          <a class="btn btn-outline-light btn-sm" href="{{ route('productos.index') }}">Productos</a>
          <a class="btn btn-outline-light btn-sm" href="{{ route('categorias.index') }}">Categorías</a>
          <a class="btn btn-warning btn-sm" href="{{ route('productos.create') }}">Nuevo producto</a>
        </div>
      </div>
    </nav>
    <main class="container">
      @if (session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @yield('contenido')
    </main>
  </body>
</html>
