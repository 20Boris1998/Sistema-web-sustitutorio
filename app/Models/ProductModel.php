<?php

namespace App\Models;

use PDO;

class ProductModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(array $filters = []): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= " AND (p.codigo LIKE :q OR p.nombre LIKE :q)";
            $params[':q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $params[':categoria_id'] = (int)$filters['category_id'];
        }

        if (!empty($filters['stock_lt'])) {
            $sql .= " AND p.stock < :stock_lt";
            $params[':stock_lt'] = (int)$filters['stock_lt'];
        }

        $sql .= " ORDER BY p.creado_en DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nombre AS categoria_nombre
             FROM productos p
             LEFT JOIN categorias c ON c.id = p.categoria_id
             WHERE p.id = :id"
        );
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE codigo = :codigo");
        $stmt->execute([':codigo' => $code]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO productos
                (codigo, nombre, descripcion, categoria_id, precio_unitario, unidad_medida, stock, stock_minimo)
                VALUES (:codigo, :nombre, :descripcion, :categoria_id, :precio_unitario, :unidad_medida, :stock, :stock_minimo)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':codigo'         => $data['code'],
            ':nombre'         => $data['name'],
            ':descripcion'    => $data['description'] ?? null,
            ':categoria_id'   => $data['category_id'] ?: null,
            ':precio_unitario'=> $data['unit_price'],
            ':unidad_medida'  => $data['unit_measure'] ?? 'unidad',
            ':stock'          => $data['stock'] ?? 0,
            ':stock_minimo'   => $data['min_stock'] ?? 0,
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE productos SET
                    codigo = :codigo,
                    nombre = :nombre,
                    descripcion = :descripcion,
                    categoria_id = :categoria_id,
                    precio_unitario = :precio_unitario,
                    unidad_medida = :unidad_medida,
                    stock = :stock,
                    stock_minimo = :stock_minimo
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':code'        => $data['code'],
            ':name'        => $data['name'],
            ':description' => $data['description'] ?? null,
            ':category_id' => $data['category_id'] ?: null,
            ':unit_price'  => $data['unit_price'],
            ':unit_measure'=> $data['unit_measure'] ?? 'unidad',
            ':stock'       => $data['stock'] ?? 0,
            ':min_stock'   => $data['min_stock'] ?? 0,
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function categories(): array
    {
        $stmt = $this->db->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }
}
