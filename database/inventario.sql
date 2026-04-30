-- ============================================================
-- Sistema de Inventario + Ventas
-- Base de datos: inventario_ventas
-- Requiere: MySQL 5.7+ / MariaDB 10.3+ con XAMPP
-- Importar desde: phpMyAdmin > Importar > seleccionar este archivo
-- ============================================================

CREATE DATABASE IF NOT EXISTS inventario_ventas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventario_ventas;

-- ------------------------------------------------------------
-- Tabla: productos
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS productos (
    id          INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)   NOT NULL,
    descripcion TEXT           NULL,
    precio      DECIMAL(10,2)  NOT NULL CHECK (precio > 0),
    stock       INT            NOT NULL DEFAULT 0 CHECK (stock >= 0),
    created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: ventas
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ventas (
    id               INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
    producto_id      INT UNSIGNED   NOT NULL,
    cantidad         INT            NOT NULL CHECK (cantidad >= 1),
    precio_unitario  DECIMAL(10,2)  NOT NULL,
    total            DECIMAL(10,2)  NOT NULL,
    fecha            TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_venta_producto FOREIGN KEY (producto_id)
        REFERENCES productos(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Datos de prueba
-- ------------------------------------------------------------
INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
    ('Laptop HP 15',     'Intel Core i5, 8GB RAM, 256GB SSD',            899.99, 15),
    ('Mouse Logitech',   'Mouse inalambrico ergonomico 2.4GHz',            25.50, 50),
    ('Teclado Mecanico', 'Teclado mecanico RGB switches azules',            75.00, 30),
    ('Monitor 24 pulgadas', 'Monitor Full HD IPS 75Hz',                   199.99,  8),
    ('Audifonos Sony',   'Bluetooth con cancelacion de ruido',            149.00,  3);
