# Estudiante B: Frontend Laravel

Cliente web que consume la API de Python. **No se conecta a MySQL**: todos los
productos y las categorías llegan por HTTP.

## 1. Crear el proyecto Laravel

```bash
composer create-project laravel/laravel frontend_laravel
cd frontend_laravel
```

## 2. Copiar los archivos de esta carpeta

Copie todo el contenido de esta carpeta sobre el proyecto nuevo, respetando las rutas
(reemplace `routes/web.php` cuando se lo pregunte):

```
app/Exceptions/ApiNoDisponibleException.php   ← página de error si la API no responde
app/Services/InventarioApi.php                ← cliente HTTP de la API (Http::)
app/Http/Controllers/ProductoController.php   ← index, show, create, store
app/Http/Controllers/CategoriaController.php  ← index
config/inventario.php                         ← lee API_URL del .env
routes/web.php
resources/views/layouts/app.blade.php         ← navbar y mensajes
resources/views/productos/index.blade.php     ← productos.index
resources/views/productos/show.blade.php      ← productos.show
resources/views/productos/create.blade.php    ← productos.create
resources/views/categorias/index.blade.php    ← categorias.index
resources/views/errores/api.blade.php
```

## 3. Configurar `.env`

Agregue al final del `.env` la IP de la computadora que ejecuta Python:

```env
API_URL=http://192.168.1.50:8000
API_TIMEOUT=5
```

Laravel necesita una base para las sesiones (mensajes flash y errores del formulario).
Lo más simple, sin tocar MySQL, es usar archivos:

```env
SESSION_DRIVER=file
CACHE_STORE=file
```

Luego:

```bash
php artisan config:clear
php artisan serve
```

Abra `http://127.0.0.1:8000/productos`.

> Si ambos proyectos corren en la misma máquina para practicar, use otro puerto para Laravel:
> `php artisan serve --port=8080`.

## Rutas

| Método | URL                | Nombre             | Llama a la API              |
|--------|--------------------|--------------------|-----------------------------|
| GET    | /productos         | productos.index    | GET /api/productos          |
| GET    | /productos/{id}    | productos.show     | GET /api/productos/{id}     |
| GET    | /productos/crear   | productos.create   | GET /api/categorias         |
| POST   | /productos         | productos.store    | POST /api/productos         |
| GET    | /categorias        | categorias.index   | GET /api/categorias         |

## Flujo de registro

1. `create` pide las categorías a la API y llena el `<select>`.
2. `store` valida en Laravel y envía el JSON con `POST /api/productos`.
3. Si la API responde **201**, redirige al detalle del producto nuevo con un mensaje de éxito.
   Ese detalle se vuelve a consultar en la API, así que ya demuestra que quedó guardado en MySQL.
4. Si responde **422**, se regresa al formulario con los errores de la API y los datos escritos.
5. Si la API no responde, se muestra una página con la URL configurada y un botón para reintentar.
