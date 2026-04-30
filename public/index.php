<?php
session_start();
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Venta.php';

$modeloProducto = new Producto();
$modeloVenta    = new Venta();

$totalProductos  = $modeloProducto->totalProductos();
$valorInventario = $modeloProducto->valorInventario();
$stockBajo       = $modeloProducto->productosStockBajo(5);
$totalVentasHoy  = $modeloVenta->totalHoy();
$cantVentasHoy   = $modeloVenta->cantidadHoy();
$ultimasVentas   = $modeloVenta->ultimasVentas(5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .metric-icon { font-size: 2.2rem; opacity: .8; }
        .table thead th { background: #343a40; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand"><i class="fa fa-boxes-stacked me-2"></i>Inventario + Ventas</a>
    <div class="d-flex gap-3">
        <a href="index.php"     class="text-warning text-decoration-none fw-bold"><i class="fa fa-gauge me-1"></i>Dashboard</a>
        <a href="productos.php" class="text-white text-decoration-none"><i class="fa fa-box me-1"></i>Productos</a>
        <a href="ventas.php"    class="text-white text-decoration-none"><i class="fa fa-cart-shopping me-1"></i>Ventas</a>
    </div>
</nav>

<div class="container py-4">

    <h4 class="mb-4"><i class="fa fa-gauge me-2 text-warning"></i>Panel de Control</h4>

    <!-- Métricas -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 d-flex flex-row align-items-center gap-3">
                <div class="metric-icon text-primary"><i class="fa fa-box"></i></div>
                <div>
                    <div class="text-muted small">Total Productos</div>
                    <div class="fs-3 fw-bold"><?= $totalProductos ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 d-flex flex-row align-items-center gap-3">
                <div class="metric-icon text-success"><i class="fa fa-dollar-sign"></i></div>
                <div>
                    <div class="text-muted small">Valor Inventario</div>
                    <div class="fs-3 fw-bold">$<?= number_format($valorInventario, 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 d-flex flex-row align-items-center gap-3">
                <div class="metric-icon text-warning"><i class="fa fa-cart-shopping"></i></div>
                <div>
                    <div class="text-muted small">Ventas Hoy</div>
                    <div class="fs-3 fw-bold"><?= $cantVentasHoy ?></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 d-flex flex-row align-items-center gap-3">
                <div class="metric-icon text-danger"><i class="fa fa-money-bill-wave"></i></div>
                <div>
                    <div class="text-muted small">Ingresos Hoy</div>
                    <div class="fs-3 fw-bold">$<?= number_format($totalVentasHoy, 2) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Últimas ventas -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-clock-rotate-left me-2"></i>Últimas Ventas</span>
                    <a href="ventas.php" class="btn btn-sm btn-outline-light">Ver todas</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Total</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($ultimasVentas)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Sin ventas aún.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ultimasVentas as $v): ?>
                            <tr>
                                <td><?= htmlspecialchars($v['producto_nombre']) ?></td>
                                <td class="text-center"><?= $v['cantidad'] ?></td>
                                <td class="text-end fw-semibold text-success">$<?= number_format($v['total'], 2) ?></td>
                                <td class="small text-muted"><?= $v['fecha'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Alertas stock bajo -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <i class="fa fa-triangle-exclamation me-2"></i>Stock Bajo (≤ 5 unidades)
                </div>
                <div class="card-body p-0">
                    <?php if (empty($stockBajo)): ?>
                        <p class="text-center text-muted py-3 mb-0">
                            <i class="fa fa-circle-check text-success me-1"></i>Todos los productos tienen stock suficiente.
                        </p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($stockBajo as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?= htmlspecialchars($p['nombre']) ?></span>
                                <span class="badge bg-danger rounded-pill"><?= $p['stock'] ?> uds.</span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="p-2 text-end">
                            <a href="productos.php" class="btn btn-sm btn-outline-danger">Gestionar productos</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
