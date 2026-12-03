<?php

namespace App\Http\Controllers;

use App\Services\InventarioApi;

class CategoriaController extends Controller
{
    public function __construct(private InventarioApi $api)
    {
    }

    /** Listado de categorías (GET /api/categorias). */
    public function index()
    {
        $categorias = $this->api->categorias();

        return view('categorias.index', compact('categorias'));
    }
}
