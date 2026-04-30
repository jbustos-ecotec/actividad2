# Sistema Web: Inventario + Ventas

Sistema web desarrollado en PHP con arquitectura por capas (MVC simplificado) que permite gestionar productos y registrar ventas con descuento automático de stock.

---

## Descripción

Este sistema permite controlar el inventario y registrar ventas de manera sencilla. Incluye:

- **CRUD completo de productos**: crear, listar, editar y eliminar con validaciones
- **Módulo de ventas**: registrar ventas con descuento automático de stock y prevención de stock negativo
- **Dashboard**: panel con métricas en tiempo real (valor del inventario, ventas del día, alertas de stock bajo)
- **Seguridad básica**: prepared statements contra SQL injection, `htmlspecialchars` contra XSS

---

## Tecnologías

| Tecnología   | Versión |
|-------------|---------|
| PHP         | 8.x     |
| MySQL       | 8.x     |
| Bootstrap   | 5.3     |
| Font Awesome| 6.5     |
| XAMPP       | 8.x     |

---

## Estructura del proyecto

```
inventario-ventas/
├── config/
│   └── database.php           # Conexión PDO a MySQL
├── models/
│   ├── Producto.php           # CRUD de productos
│   └── Venta.php              # Registro y consulta de ventas
├── controllers/
│   ├── ProductoController.php # Validación y manejo de requests de productos
│   └── VentaController.php    # Manejo de requests de ventas
├── services/
│   └── VentaService.php       # Lógica de negocio: transacción de stock
├── public/
│   ├── index.php              # Dashboard principal
│   ├── productos.php          # Gestión de productos
│   └── ventas.php             # Registro de ventas
├── database/
│   └── inventario.sql         # Schema y datos de prueba
└── README.md
```

---

## Requisitos

- XAMPP 8.x (Apache + MySQL + PHP 8.x)
- Navegador web moderno (Chrome, Firefox, Edge)
- Git (para clonar el repositorio)

---

## Instalación paso a paso

### 1. Clonar el repositorio

```bash
git clone https://github.com/jbustos-ecotec/actividad2.git
```

### 2. Copiar a htdocs

Copiar la carpeta dentro de:

```
C:\xampp\htdocs\inventario-ventas\
```

La ruta de acceso principal debe quedar:

```
C:\xampp\htdocs\inventario-ventas\public\index.php
```

### 3. Iniciar XAMPP

- Abrir el Panel de Control de XAMPP
- Iniciar **Apache** (puerto 80)
- Iniciar **MySQL** (puerto 3306)

### 4. Importar la base de datos

1. Abrir `http://localhost/phpmyadmin` en el navegador
2. Clic en **Importar** (menú superior)
3. Seleccionar el archivo: `database/inventario.sql`
4. Clic en **Continuar**

Esto crea automáticamente la base de datos `inventario_ventas` con sus tablas y datos de prueba.

### 5. Acceder al sistema

```
http://localhost/inventario-ventas/public/
```

---

## Capturas del sistema

**Dashboard — métricas principales**

| Total Productos | Valor Inventario | Ventas Hoy | Ingresos Hoy |
|----------------|-----------------|------------|--------------|
| 5              | $5,497.50       | 3          | $299.98      |

**Módulo de Productos** — tabla con acciones crear, editar y eliminar. Stock bajo resaltado en rojo.

**Módulo de Ventas** — formulario con selector de producto, validación de stock disponible y cálculo de total en tiempo real. Historial de ventas con fecha.

---

## Validaciones implementadas

| Campo           | Regla                                              |
|----------------|----------------------------------------------------|
| Nombre         | No puede estar vacío                               |
| Precio         | Número mayor a 0                                   |
| Stock          | Número mayor o igual a 0                           |
| Cantidad venta | Mínimo 1, no puede superar el stock disponible     |

---

## Seguridad

- **SQL Injection**: todas las consultas usan PDO con `bindParam` (prepared statements)
- **XSS**: toda salida HTML pasa por `htmlspecialchars()`
- **Validación doble**: cliente (JavaScript) y servidor (PHP)
- **Transacciones MySQL**: la venta y el descuento de stock ocurren atómicamente

---

## Datos de prueba

No requiere credenciales. Acceso directo al sistema.

Productos cargados con el script SQL:

| Producto         | Precio  | Stock |
|-----------------|---------|-------|
| Laptop HP 15    | $899.99 | 15    |
| Mouse Logitech  | $25.50  | 50    |
| Teclado Mecanico| $75.00  | 30    |
| Monitor 24"     | $199.99 | 8     |
| Audifonos Sony  | $149.00 | 3     |

---

## Autor

Actividad Integradora — Programación Web  
Año: 2026
