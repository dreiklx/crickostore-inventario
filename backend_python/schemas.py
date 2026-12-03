"""Modelos Pydantic: validan lo que entra y documentan lo que sale."""
from pydantic import BaseModel, Field, field_validator


class Categoria(BaseModel):
    id_categoria: int
    nombre: str


class Producto(BaseModel):
    id_producto: int
    id_categoria: int
    nombre: str
    categoria: str
    descripcion: str
    precio: int
    cantidad: int


class ProductoCrear(BaseModel):
    id_categoria: int = Field(..., gt=0, description="ID de una categoría existente")
    nombre: str = Field(..., min_length=1, max_length=100)
    descripcion: str = Field(..., min_length=1, max_length=255)
    precio: int = Field(..., gt=0, description="Precio en colones, mayor que 0")
    cantidad: int = Field(0, ge=0, description="Cantidad en inventario, 0 o más")

    @field_validator("nombre", "descripcion")
    @classmethod
    def no_vacio(cls, valor: str) -> str:
        valor = valor.strip()
        if not valor:
            raise ValueError("no puede estar vacío")
        return valor
