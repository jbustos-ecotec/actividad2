<?php

require_once __DIR__ . '/../config/database.php';

class Venta
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function registrar(int $productoId, int $cantidad, float $precioUnitario): bool
    {
        $total = round($cantidad * $precioUnitario, 2);
        $sql   = 'INSERT INTO ventas (producto_id, cantidad, precio_unitario, total)
                  VALUES (:producto_id, :cantidad, :precio_unitario, :total)';
        $stmt  = $this->pdo->prepare($sql);
        $stmt->bindParam(':producto_id',     $productoId,     PDO::PARAM_INT);
        $stmt->bindParam(':cantidad',        $cantidad,       PDO::PARAM_INT);
        $stmt->bindParam(':precio_unitario', $precioUnitario);
        $stmt->bindParam(':total',           $total);
        return $stmt->execute();
    }

    public function listar(): array
    {
        $sql = 'SELECT v.*, p.nombre AS producto_nombre
                FROM ventas v
                JOIN productos p ON p.id = v.producto_id
                ORDER BY v.fecha DESC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function totalHoy(): float
    {
        $sql = 'SELECT COALESCE(SUM(total), 0) FROM ventas WHERE DATE(fecha) = CURDATE()';
        return (float) $this->pdo->query($sql)->fetchColumn();
    }

    public function cantidadHoy(): int
    {
        $sql = 'SELECT COUNT(*) FROM ventas WHERE DATE(fecha) = CURDATE()';
        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    public function ultimasVentas(int $limite = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT v.*, p.nombre AS producto_nombre
             FROM ventas v
             JOIN productos p ON p.id = v.producto_id
             ORDER BY v.fecha DESC
             LIMIT :limite'
        );
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
