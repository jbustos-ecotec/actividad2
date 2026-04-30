<?php

require_once __DIR__ . '/../models/Producto.php';

class ProductoController
{
    private Producto $modelo;

    public function __construct()
    {
        $this->modelo = new Producto();
    }

    public function manejarRequest(): void
    {
        $accion = $_GET['accion'] ?? '';

        match ($accion) {
            'crear'    => $this->crear(),
            'editar'   => $this->editar(),
            'eliminar' => $this->eliminar(),
            default    => null,
        };
    }

    private function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => implode('<br>', $errores)];
            header('Location: productos.php');
            exit;
        }

        $datos = $this->sanitizar($_POST);
        if ($this->modelo->crear($datos)) {
            $_SESSION['flash'] = ['tipo' => 'success', 'mensaje' => 'Producto creado correctamente.'];
        } else {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'Error al crear el producto.'];
        }

        header('Location: productos.php');
        exit;
    }

    private function editar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'ID de producto invalido.'];
            header('Location: productos.php');
            exit;
        }

        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => implode('<br>', $errores)];
            header('Location: productos.php');
            exit;
        }

        $datos = $this->sanitizar($_POST);
        if ($this->modelo->actualizar($id, $datos)) {
            $_SESSION['flash'] = ['tipo' => 'success', 'mensaje' => 'Producto actualizado correctamente.'];
        } else {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'Error al actualizar el producto.'];
        }

        header('Location: productos.php');
        exit;
    }

    private function eliminar(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'ID de producto invalido.'];
            header('Location: productos.php');
            exit;
        }

        if ($this->modelo->eliminar($id)) {
            $_SESSION['flash'] = ['tipo' => 'success', 'mensaje' => 'Producto eliminado correctamente.'];
        } else {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'No se pudo eliminar el producto.'];
        }

        header('Location: productos.php');
        exit;
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if (empty(trim($datos['nombre'] ?? ''))) {
            $errores[] = 'El nombre del producto no puede estar vacio.';
        }

        $precio = $datos['precio'] ?? '';
        if (!is_numeric($precio) || (float)$precio <= 0) {
            $errores[] = 'El precio debe ser un numero mayor a 0.';
        }

        $stock = $datos['stock'] ?? '';
        if (!is_numeric($stock) || (int)$stock < 0) {
            $errores[] = 'El stock debe ser un numero mayor o igual a 0.';
        }

        return $errores;
    }

    private function sanitizar(array $datos): array
    {
        return [
            'nombre'      => htmlspecialchars(trim($datos['nombre']), ENT_QUOTES, 'UTF-8'),
            'descripcion' => htmlspecialchars(trim($datos['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'precio'      => round((float)$datos['precio'], 2),
            'stock'       => (int)$datos['stock'],
        ];
    }
}
