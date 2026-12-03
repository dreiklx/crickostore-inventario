<?php

namespace App\Exceptions;

use Exception;

/**
 * Se lanza cuando la API de Python no responde o devuelve un error inesperado.
 * Laravel llama automáticamente a render() y muestra una página amigable.
 */
class ApiNoDisponibleException extends Exception
{
    public function render()
    {
        return response()->view('errores.api', [
            'mensaje' => $this->getMessage(),
            'apiUrl' => config('inventario.api_url'),
        ], 503);
    }
}
