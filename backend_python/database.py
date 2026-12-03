"""Conexión a la base de datos MySQL db_api_inventario."""
import os

import pymysql
from dotenv import load_dotenv

load_dotenv()

DB_CONFIG = {
    "host": os.getenv("DB_HOST", "127.0.0.1"),
    "port": int(os.getenv("DB_PORT", "3306")),
    "user": os.getenv("DB_USER", "root"),
    "password": os.getenv("DB_PASSWORD", ""),
    "database": os.getenv("DB_NAME", "db_api_inventario"),
    "charset": "utf8mb4",
    "cursorclass": pymysql.cursors.DictCursor,
}


def get_connection():
    """Abre una conexión nueva. Usar con 'with' para que se cierre sola."""
    return pymysql.connect(**DB_CONFIG)


def get_db():
    """Dependencia de FastAPI: entrega una conexión y la cierra al terminar."""
    conn = get_connection()
    try:
        yield conn
    finally:
        conn.close()
