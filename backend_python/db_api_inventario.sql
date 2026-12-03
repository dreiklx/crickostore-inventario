CREATE DATABASE IF NOT EXISTS db_api_inventario;
USE db_api_inventario;

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS productos (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT UNSIGNED NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (id_categoria)
        REFERENCES categorias(id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Datos iniciales
INSERT INTO categorias (id_categoria, nombre) VALUES
(1, 'Computadoras'),
(2, 'Periféricos'),
(3, 'Accesorios');

INSERT INTO productos (id_categoria, nombre, descripcion, precio, cantidad) VALUES
(1, 'Laptop Lenovo IdeaPad', 'Laptop de 15 pulgadas con 8 GB RAM', 325000, 8),
(1, 'Laptop ASUS VivoBook', 'Laptop de 14 pulgadas con SSD de 512 GB', 389000, 5),
(1, 'Computadora de escritorio', 'Equipo de oficina con monitor de 22 pulgadas', 275000, 4),
(2, 'Teclado inalámbrico', 'Teclado compacto con conexión USB', 14500, 20),
(2, 'Mouse óptico', 'Mouse USB de 1200 DPI', 6500, 35),
(2, 'Monitor LED 24 pulgadas', 'Monitor Full HD con conexión HDMI', 89500, 9),
(2, 'Audífonos con micrófono', 'Audífonos USB para videollamadas', 18500, 16),
(3, 'Memoria USB 64 GB', 'Unidad de almacenamiento USB 3.0', 7500, 30),
(3, 'Cable HDMI 2 metros', 'Cable HDMI de alta velocidad', 4500, 40),
(3, 'Base para laptop', 'Soporte ajustable para computadora portátil', 12000, 12);

-- Consultas de verificación
SELECT * FROM categorias;
SELECT p.id_producto, p.nombre, c.nombre AS categoria,
       p.descripcion, p.precio, p.cantidad
FROM productos p
INNER JOIN categorias c ON c.id_categoria = p.id_categoria
ORDER BY p.id_producto;
