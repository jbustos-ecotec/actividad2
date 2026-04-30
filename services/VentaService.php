<?php

require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Producto.php';

class VentaService
{
    private Venta    $modeloVenta;
    private Producto $modeloProducto;
    private PDO      $pdo;

    public function __construct()
    {
        $this->pdo            = Database::getConnection();
        $this->modeloVenta    = new Venta();
        $this->modeloProducto = new Producto();
    }

    public function procesarVenta(int $productoId, int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new RuntimeException('La cantidad debe ser mayor a 0.');
        }

        $producto = $this->modeloProducto->buscarPorId($productoId);
        if (!$producto) {
            throw new RuntimeException('El producto seleccionado no existe.');
        }

        if ($producto['stock'] < $cantidad) {
            throw new RuntimeException(
                "Stock insuficiente. Disponible: {$producto['stock']} unidad(es)."
            );
        }

        $this->pdo->beginTransaction();
        try {
            $this->modeloVenta->registrar(
                $productoId,
                $cantidad,
                (float) $producto['precio']
            );

            $nuevoStock = $producto['stock'] - $cantidad;
            $this->modeloProducto->actualizar($productoId, [
                'nombre'      => $producto['nombre'],
                'descripcion' => $producto['descripcion'],
                'precio'      => $producto['precio'],
                'stock'       => $nuevoStock,
            ]);

            $this->pdo->commit();
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw new RuntimeException('Error al procesar la venta: ' . $e->getMessage());
        }
    }
}
