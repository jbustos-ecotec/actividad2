<?php
session_start();
require_once __DIR__ . '/../controllers/ProductoController.php';

$controller = new ProductoController();
$controller->manejarRequest();

$modelo    = new Producto();
$productos = $modelo->listar();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$productoEditar = null;
if (isset($_GET['accion']) && $_GET['accion'] === 'form_editar' && isset($_GET['id'])) {
    $productoEditar = $modelo->buscarPorId((int)$_GET['id']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Inventario</title>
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
        <a href="productos.php" class="text-warning text-decoration-none fw-bold"><i class="fa fa-box me-1"></i>Productos</a>
        <a href="ventas.php"    class="text-white text-decoration-none"><i class="fa fa-cart-shopping me-1"></i>Ventas</a>
    </div>
</nav>

<div class="container py-4">

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['tipo'] ?> alert-dismissible fade show" role="alert">
            <?= $flash['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="fa fa-box me-2 text-primary"></i>Gestión de Productos</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto">
            <i class="fa fa-plus me-1"></i> Nuevo Producto
        </button>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th class="text-end">Precio</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($productos)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay productos registrados.</td></tr>
                <?php else: ?>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($p['descripcion'] ?? '') ?></td>
                        <td class="text-end fw-semibold">$<?= number_format($p['precio'], 2) ?></td>
                        <td class="text-center">
                            <span class="badge <?= $p['stock'] <= 5 ? 'bg-danger' : 'bg-success' ?>">
                                <?= $p['stock'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="productos.php?accion=form_editar&id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                <i class="fa fa-pen"></i>
                            </a>
                            <a href="productos.php?accion=eliminar&id=<?= $p['id'] ?>"
                               class="btn btn-sm btn-outline-danger" title="Eliminar"
                               onclick="return confirm('¿Eliminar el producto \'<?= htmlspecialchars($p['nombre'], ENT_QUOTES) ?>\'?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="modalProducto" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="productos.php?accion=crear" class="modal-content" novalidate>
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fa fa-plus me-2"></i>Nuevo Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Precio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="precio" class="form-control" step="0.01" min="0.01" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" min="0" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i>Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar -->
<?php if ($productoEditar): ?>
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="productos.php?accion=editar" class="modal-content" novalidate>
            <input type="hidden" name="id" value="<?= $productoEditar['id'] ?>">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fa fa-pen me-2"></i>Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" required maxlength="100"
                           value="<?= htmlspecialchars($productoEditar['nombre']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($productoEditar['descripcion'] ?? '') ?></textarea>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Precio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="precio" class="form-control" step="0.01" min="0.01" required
                                   value="<?= $productoEditar['precio'] ?>">
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" min="0" required
                               value="<?= $productoEditar['stock'] ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="productos.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-warning"><i class="fa fa-save me-1"></i>Actualizar</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('modalEditar')).show();
    });
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
