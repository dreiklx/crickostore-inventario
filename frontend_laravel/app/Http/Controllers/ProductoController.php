<?php

namespace App\Http\Controllers;

use App\Services\InventarioApi;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct(private InventarioApi $api)
    {
    }

    /** Listado de productos (GET /api/productos). */
    public function index()
    {
        $productos = $this->api->productos();

        return view('productos.index', compact('productos'));
    }

    /** Detalle de un producto (GET /api/productos/{id}). */
    public function show(int $id)
    {
        $producto = $this->api->producto($id);

        if ($producto === null) {
            return redirect()->route('productos.index')
                ->with('error', "No existe el producto con ID {$id}.");
        }

        return view('productos.show', compact('producto'));
    }

    /** Formulario de registro: el <select> se llena con GET /api/categorias. */
    public function create()
    {
        $categorias = $this->api->categorias();

        return view('productos.create', compact('categorias'));
    }

    /** Envía el formulario a POST /api/productos. */
    public function store(Request $request)
    {
        // Validación básica en Laravel; la API vuelve a validar todo.
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'integer', 'min:1'],
            'precio' => ['required', 'integer', 'min:1'],
            'cantidad' => ['required', 'integer', 'min:0'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'max' => 'El campo :attribute no puede superar :max caracteres.',
            'precio.min' => 'El precio debe ser mayor que 0.',
            'cantidad.min' => 'La cantidad no puede ser negativa.',
            'id_categoria.min' => 'Seleccione una categoría válida.',
        ], [
            'id_categoria' => 'categoría',
            'descripcion' => 'descripción',
        ]);

        $respuesta = $this->api->registrarProducto([
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'id_categoria' => (int) $datos['id_categoria'],
            'precio' => (int) $datos['precio'],
            'cantidad' => (int) $datos['cantidad'],
        ]);

        if ($respuesta->status() === 201) {
            $producto = $respuesta->json();

            return redirect()->route('productos.show', $producto['id_producto'])
                ->with('exito', "Producto \"{$producto['nombre']}\" registrado con el ID {$producto['id_producto']}.");
        }

        // 422 u otro error del cliente: mostrar los mensajes de la API en el formulario.
        $errores = $respuesta->json('errores')
            ?? ['general' => [$respuesta->json('mensaje') ?? $respuesta->json('detail') ?? 'No se pudo registrar el producto.']];

        return back()->withErrors($errores)->withInput();
    }
}
