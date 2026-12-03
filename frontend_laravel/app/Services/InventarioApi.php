<?php

namespace App\Services;

use App\Exceptions\ApiNoDisponibleException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Cliente de la API REST de inventario (FastAPI).
 * Laravel NUNCA se conecta a MySQL: todos los datos pasan por aquí.
 */
class InventarioApi
{
    private function cliente(): PendingRequest
    {
        return Http::baseUrl(config('inventario.api_url'))
            ->timeout(config('inventario.timeout'))
            ->acceptJson();
    }

    /** Ejecuta la petición y convierte los fallos de red en ApiNoDisponibleException. */
    private function enviar(callable $peticion): Response
    {
        try {
            $respuesta = $peticion($this->cliente());
        } catch (ConnectionException $e) {
            throw new ApiNoDisponibleException(
                'No se pudo conectar con la API. Verifique que el servidor Python esté encendido y en la misma red.'
            );
        }

        if ($respuesta->serverError()) {
            throw new ApiNoDisponibleException(
                $respuesta->json('mensaje') ?? 'La API respondió con un error interno.'
            );
        }

        return $respuesta;
    }

    /** GET /api/productos */
    public function productos(): array
    {
        return $this->enviar(fn ($http) => $http->get('/api/productos'))->json() ?? [];
    }

    /** GET /api/productos/{id} — devuelve null si no existe (404). */
    public function producto(int $id): ?array
    {
        $respuesta = $this->enviar(fn ($http) => $http->get("/api/productos/{$id}"));

        return $respuesta->notFound() ? null : $respuesta->json();
    }

    /** GET /api/categorias */
    public function categorias(): array
    {
        return $this->enviar(fn ($http) => $http->get('/api/categorias'))->json() ?? [];
    }

    /** POST /api/productos — devuelve la respuesta completa para revisar 201 / 422. */
    public function registrarProducto(array $datos): Response
    {
        return $this->enviar(fn ($http) => $http->post('/api/productos', $datos));
    }
}
