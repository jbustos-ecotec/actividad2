<?php
session_start();
require_once __DIR__ . '/../controllers/VentaController.php';
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Venta.php';

$controller = new VentaController();
$controller->manejarRequest();

$modeloProducto = new Producto();
$modeloVenta    = new Venta();

$productos = $modeloProducto->listar();
$ventas    = $modeloVenta->listar();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas | Inventario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .table thead th { background: #343a40; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand"><i class="fa fa-boxes-stacked me-2"></i>Inventario + Ventas</a>
    <div class="d-flex gap-3">
        <a href="index.php"     class="text-white text-decoration-none"><i class="fa fa-gauge me-1"></i>Dashboard</a>
        <a href="productos.php" class="text-white text-decoration-none"><i class="fa fa-box me-1"></i>Productos</a>
        <a href="ventas.php"    class="text-warning text-decoration-none fw-bold"><i class="fa fa-cart-shopping me-1"></i>Ventas</a>
    </div>
</nav>

<div class="container py-4">

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['tipo'] ?> alert-dismissible fade show" role="alert">
            <?= $flash['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Formulario nueva venta -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fa fa-plus me-2"></i>Nueva Venta</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="ventas.php?accion=registrar" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Producto <span class="text-danger">*</span></label>
                            <select name="producto_id" id="productoSelect" class="form-select" required onchange="actualizarInfo()">
                                <option value="">-- Seleccionar --</option>
                                <?php foreach ($productos as $p): ?>
                                    <option value="<?= $p['id'] ?>"
                                            data-precio="<?= $p['precio'] ?>"
                                            data-stock="<?= $p['stock'] ?>">
                                        <?= htmlspecialchars($p['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="infoProducto" class="alert alert-info py-2 small d-none">
                            Precio: <strong id="precioInfo">-</strong> |
                            Stock disponible: <strong id="stockInfo">-</strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" id="cantidadInput"
                                   class="form-control" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total estimado</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" id="totalEstimado" class="form-control bg-light" readonly value="0.00">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="fa fa-check me-1"></i> Registrar Venta
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Historial de ventas -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fa fa-list me-2"></i>Historial de Ventas</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Precio Unit.</th>
                                <th class="text-end">Total</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($ventas)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ventas as $v): ?>
                            <tr>
                                <td><?= $v['id'] ?></td>
                                <td><?= htmlspecialchars($v['producto_nombre']) ?></td>
                                <td class="text-center"><?= $v['cantidad'] ?></td>
                                <td class="text-end">$<?= number_format($v['precio_unitario'], 2) ?></td>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function actualizarInfo() {
    const select = document.getElementById('productoSelect');
    const opt    = select.options[select.selectedIndex];
    const info   = document.getElementById('infoProducto');
    const precio = parseFloat(opt.dataset.precio || 0);
    const stock  = parseInt(opt.dataset.stock  || 0);
    const cantIn = document.getElementById('cantidadInput');

    if (opt.value) {
        document.getElementById('precioInfo').textContent = '$' + precio.toFixed(2);
        document.getElementById('stockInfo').textContent  = stock;
        cantIn.max = stock;
        info.classList.remove('d-none');
    } else {
        info.classList.add('d-none');
        cantIn.removeAttribute('max');
    }
    calcularTotal();
}

function calcularTotal() {
    const select = document.getElementById('productoSelect');
    const opt    = select.options[select.selectedIndex];
    const precio = parseFloat(opt.dataset.precio || 0);
    const cant   = parseInt(document.getElementById('cantidadInput').value || 0);
    document.getElementById('totalEstimado').value = (precio * cant).toFixed(2);
}

document.getElementById('cantidadInput').addEventListener('input', calcularTotal);
</script>
</body>
</html>
