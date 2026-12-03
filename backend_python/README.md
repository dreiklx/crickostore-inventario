# Estudiante A: Backend Python (FastAPI)

API REST de CrickoStore. Es la única aplicación con acceso a MySQL.

| Método | Endpoint              | Funcionalidad                               |
|--------|-----------------------|---------------------------------------------|
| GET    | /api/productos        | Lista todos los productos con su categoría  |
| GET    | /api/productos/{id}   | Detalle de un producto (404 si no existe)   |
| GET    | /api/categorias       | Lista todas las categorías                  |
| POST   | /api/productos        | Registra un producto (201, o 422 si hay errores) |

## 1. Base de datos

Importe `db_api_inventario.sql` en MySQL **con codificación UTF-8**, para que las tildes no se dañen:

```bash
mysql -u root -p --default-character-set=utf8mb4 < db_api_inventario.sql
```

(En phpMyAdmin o Workbench basta con importar el archivo; ya usan UTF-8.)

## 2. Instalación

```bash
cd backend_python
python -m venv venv
# Windows:  venv\Scripts\activate
# Linux/Mac: source venv/bin/activate
pip install -r requirements.txt
```

Copie `.env.example` a `.env` y ponga su usuario y contraseña de MySQL.

## 3. Ejecutar para la LAN

```bash
uvicorn main:app --host 0.0.0.0 --port 8000 --reload
```

`--host 0.0.0.0` hace que la API escuche en todas las interfaces de red, no solo en `localhost`.
Sin eso, la otra computadora no puede conectarse.

### Averiguar la IP de esta computadora
- Windows: `ipconfig` → "Dirección IPv4" del adaptador Wi-Fi/Ethernet (ej. `192.168.1.50`)
- Linux/Mac: `ip a` o `ifconfig`

Esa IP es la que el Estudiante B pone en `API_URL`.

### Firewall (Windows)
Permita el puerto 8000. En PowerShell como administrador:

```powershell
New-NetFirewallRule -DisplayName "FastAPI 8000" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

O acepte el aviso del firewall la primera vez que se ejecuta Python, marcando **Redes privadas**.

## 4. Probar

- Documentación interactiva: `http://<IP>:8000/docs`
- Desde la otra computadora: `http://<IP>:8000/api/categorias` en el navegador

Ejemplo de POST:

```json
{
  "id_categoria": 2,
  "nombre": "Webcam HD",
  "descripcion": "Cámara 1080p USB",
  "precio": 22000,
  "cantidad": 7
}
```

Validaciones: categoría existente; nombre (máx. 100) y descripción (máx. 255) no vacíos;
precio entero > 0; cantidad entera ≥ 0. Los errores vuelven así:

```json
{ "mensaje": "Los datos enviados no son válidos.",
  "errores": { "precio": ["Debe ser mayor que 0."] } }
```
