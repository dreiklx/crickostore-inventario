"""
API REST de CrickoStore (FastAPI + MySQL).

Endpoints:
    GET  /api/productos        Lista todos los productos con su categoría
    GET  /api/productos/{id}   Detalle de un producto
    GET  /api/categorias       Lista todas las categorías
    POST /api/productos        Registra un producto

Ejecutar para la LAN (escucha en todas las interfaces):
    uvicorn main:app --host 0.0.0.0 --port 8000 --reload
"""
from fastapi import Depends, FastAPI, HTTPException, Request, status
from fastapi.exceptions import RequestValidationError
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse
import pymysql

from database import get_db
from schemas import Categoria, Producto, ProductoCrear

app = FastAPI(title="API Inventario CrickoStore", version="1.0.0")

# Laravel consume la API desde el servidor (no desde el navegador), así que
# CORS no es obligatorio, pero se deja abierto por si se prueba desde JS.
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

SQL_PRODUCTOS = """
    SELECT p.id_producto, p.id_categoria, p.nombre, c.nombre AS categoria,
           p.descripcion, p.precio, p.cantidad
    FROM productos p
    INNER JOIN categorias c ON c.id_categoria = p.id_categoria
"""


# ---------- Errores en JSON con mensajes en español ----------

def traducir_error(err: dict) -> str:
    """Pasa al español los mensajes más comunes de Pydantic."""
    tipo, ctx = err["type"], err.get("ctx", {})
    mensajes = {
        "missing": "Este campo es obligatorio.",
        "int_parsing": "Debe ser un número entero.",
        "int_type": "Debe ser un número entero.",
        "int_from_float": "Debe ser un número entero.",
        "string_type": "Debe ser un texto.",
        "greater_than": f"Debe ser mayor que {ctx.get('gt')}.",
        "greater_than_equal": f"Debe ser mayor o igual que {ctx.get('ge')}.",
        "string_too_short": "No puede estar vacío.",
        "string_too_long": f"No puede superar {ctx.get('max_length')} caracteres.",
        "value_error": f"{str(ctx.get('error', '')).capitalize()}.",
        "json_invalid": "El cuerpo de la petición no es un JSON válido.",
    }
    return mensajes.get(tipo, err["msg"])


@app.exception_handler(RequestValidationError)
async def error_validacion(request: Request, exc: RequestValidationError):
    """Convierte los errores de Pydantic en {campo: [mensajes]}, fácil de leer en Laravel."""
    errores: dict[str, list[str]] = {}
    for err in exc.errors():
        campo = str(err["loc"][-1]) if err["loc"] else "general"
        errores.setdefault(campo, []).append(traducir_error(err))
    return JSONResponse(
        status_code=status.HTTP_422_UNPROCESSABLE_ENTITY,
        content={"mensaje": "Los datos enviados no son válidos.", "errores": errores},
    )


@app.exception_handler(pymysql.err.OperationalError)
async def error_bd(request: Request, exc: pymysql.err.OperationalError):
    return JSONResponse(
        status_code=status.HTTP_503_SERVICE_UNAVAILABLE,
        content={"mensaje": "No se pudo conectar con la base de datos."},
    )


# ---------- Endpoints ----------

@app.get("/")
def raiz():
    return {"mensaje": "API Inventario CrickoStore funcionando", "docs": "/docs"}


@app.get("/api/productos", response_model=list[Producto])
def listar_productos(db=Depends(get_db)):
    with db.cursor() as cur:
        cur.execute(SQL_PRODUCTOS + " ORDER BY p.id_producto")
        return cur.fetchall()


@app.get("/api/productos/{id_producto}", response_model=Producto)
def detalle_producto(id_producto: int, db=Depends(get_db)):
    with db.cursor() as cur:
        cur.execute(SQL_PRODUCTOS + " WHERE p.id_producto = %s", (id_producto,))
        producto = cur.fetchone()
    if producto is None:
        raise HTTPException(status_code=404, detail=f"No existe el producto con ID {id_producto}.")
    return producto


@app.get("/api/categorias", response_model=list[Categoria])
def listar_categorias(db=Depends(get_db)):
    with db.cursor() as cur:
        cur.execute("SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria")
        return cur.fetchall()


@app.post("/api/productos", response_model=Producto, status_code=status.HTTP_201_CREATED)
def registrar_producto(datos: ProductoCrear, db=Depends(get_db)):
    with db.cursor() as cur:
        # Validar que la categoría exista antes de insertar
        cur.execute("SELECT 1 FROM categorias WHERE id_categoria = %s", (datos.id_categoria,))
        if cur.fetchone() is None:
            return JSONResponse(
                status_code=422,
                content={
                    "mensaje": "Los datos enviados no son válidos.",
                    "errores": {"id_categoria": ["La categoría seleccionada no existe."]},
                },
            )

        cur.execute(
            """INSERT INTO productos (id_categoria, nombre, descripcion, precio, cantidad)
               VALUES (%s, %s, %s, %s, %s)""",
            (datos.id_categoria, datos.nombre, datos.descripcion, datos.precio, datos.cantidad),
        )
        db.commit()
        nuevo_id = cur.lastrowid

        cur.execute(SQL_PRODUCTOS + " WHERE p.id_producto = %s", (nuevo_id,))
        return cur.fetchone()
