<?php

require_once __DIR__ . '/../services/VentaService.php';

class VentaController
{
    private VentaService $servicio;

    public function __construct()
    {
        $this->servicio = new VentaService();
    }

    public function manejarRequest(): void
    {
        $accion = $_GET['accion'] ?? '';

        if ($accion === 'registrar') {
            $this->registrar();
        }
    }

    private function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
        $cantidad   = filter_input(INPUT_POST, 'cantidad',    FILTER_VALIDATE_INT);

        if (!$productoId || !$cantidad) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => 'Datos invalidos. Seleccione un producto y una cantidad valida.'];
            header('Location: ventas.php');
            exit;
        }

        try {
            $this->servicio->procesarVenta($productoId, $cantidad);
            $_SESSION['flash'] = ['tipo' => 'success', 'mensaje' => 'Venta registrada correctamente. Stock actualizado.'];
        } catch (RuntimeException $e) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'mensaje' => $e->getMessage()];
        }

        header('Location: ventas.php');
        exit;
    }
}
