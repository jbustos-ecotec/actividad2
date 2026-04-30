<?php

require_once __DIR__ . '/../config/database.php';

class Producto
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function listar(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM productos ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM productos WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function crear(array $datos): bool
    {
        $sql  = 'INSERT INTO productos (nombre, descripcion, precio, stock)
                 VALUES (:nombre, :descripcion, :precio, :stock)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nombre',      $datos['nombre']);
        $stmt->bindParam(':descripcion', $datos['descripcion']);
        $stmt->bindParam(':precio',      $datos['precio']);
        $stmt->bindParam(':stock',       $datos['stock'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql  = 'UPDATE productos
                 SET nombre = :nombre, descripcion = :descripcion,
                     precio = :precio, stock = :stock
                 WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nombre',      $datos['nombre']);
        $stmt->bindParam(':descripcion', $datos['descripcion']);
        $stmt->bindParam(':precio',      $datos['precio']);
        $stmt->bindParam(':stock',       $datos['stock'], PDO::PARAM_INT);
        $stmt->bindParam(':id',          $id,             PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM productos WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function totalProductos(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
    }

    public function valorInventario(): float
    {
        return (float) $this->pdo->query(
            'SELECT COALESCE(SUM(precio * stock), 0) FROM productos'
        )->fetchColumn();
    }

    public function productosStockBajo(int $limite = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM productos WHERE stock <= :limite ORDER BY stock ASC'
        );
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
