<?php

namespace App\Controllers;

use App\Core\Database;
use PDO;
use PDOException;

class InventoryController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): void
    {
        $sql = "SELECT m.id, m.creado_en, m.cantidad AS quantity, m.observaciones AS notes,
                       p.codigo AS producto_codigo, p.nombre AS producto_nombre,
                       u.usuario,
                       tm.nombre AS type
                FROM movimientos_inventario m
                JOIN productos p ON p.id = m.producto_id
                JOIN usuarios u ON u.id = m.usuario_id
                JOIN tipos_movimiento tm ON tm.id = m.tipo_id
                ORDER BY m.creado_en DESC";
        $stmt = $this->db->query($sql);
        $movements = $stmt->fetchAll();

        require __DIR__ . '/../Views/movements/index.php';
    }

    public function create(): void
    {
        $products = $this->db->query('SELECT id, codigo, nombre FROM productos ORDER BY nombre')->fetchAll();
        $errors = [];
        $old = [];
        require __DIR__ . '/../Views/movements/create.php';
    }

    public function store(): void
    {
        $data = [
            'product_id' => (int)($_POST['product_id'] ?? 0),
            'type'       => $_POST['type'] ?? 'entrada',
            'quantity'   => (int)($_POST['quantity'] ?? 0),
            'notes'      => trim($_POST['notes'] ?? ''),
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $products = $this->db->query('SELECT id, codigo, nombre FROM productos ORDER BY nombre')->fetchAll();
            $old = $data;
            require __DIR__ . '/../Views/movements/create.php';
            return;
        }

        $userId = $_SESSION['usuario']['id'] ?? null;

        try {
            $this->db->beginTransaction();

            // Obtener tipo_id a partir del nombre de tipo ('entrada'/'salida')
            $stmt = $this->db->prepare('SELECT id FROM tipos_movimiento WHERE nombre = :n');
            $stmt->execute([':n' => $data['type']]);
            $tipo = $stmt->fetch();
            if (!$tipo) {
                throw new \RuntimeException('Tipo de movimiento no válido');
            }
            $tipoId = (int)$tipo['id'];

            $stmt = $this->db->prepare('SELECT stock FROM productos WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $data['product_id']]);
            $product = $stmt->fetch();

            if (!$product) {
                throw new \RuntimeException('Producto no encontrado');
            }

            $currentStock = (int)$product['stock'];
            if ($data['type'] === 'salida' && $data['quantity'] > $currentStock) {
                throw new \RuntimeException('No hay stock suficiente para la salida solicitada');
            }

            $newStock = $currentStock + ($data['type'] === 'entrada' ? $data['quantity'] : -$data['quantity']);

            $stmt = $this->db->prepare('UPDATE productos SET stock = :s WHERE id = :id');
            $stmt->execute([
                ':s'  => $newStock,
                ':id' => $data['product_id'],
            ]);

            $stmt = $this->db->prepare('INSERT INTO movimientos_inventario (producto_id, usuario_id, tipo_id, cantidad, observaciones) VALUES (:p, :u, :t, :q, :n)');
            $stmt->execute([
                ':p' => $data['product_id'],
                ':u' => $userId,
                ':t' => $tipoId,
                ':q' => $data['quantity'],
                ':n' => $data['notes'],
            ]);

            $this->db->commit();

            $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
            $baseDir = rtrim(dirname($scriptName), '/');
            header('Location: ' . $baseDir . '/movimientos?msg=created');
            exit;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            $products = $this->db->query('SELECT id, codigo, nombre FROM productos ORDER BY nombre')->fetchAll();
            $old = $data;
            $errors['general'] = $e->getMessage();
            require __DIR__ . '/../Views/movements/create.php';
        }
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['product_id'] <= 0) {
            $errors['product_id'] = 'Debe seleccionar un producto.';
        }
        if (!in_array($data['type'], ['entrada', 'salida'], true)) {
            $errors['type'] = 'Tipo de movimiento inválido.';
        }
        if ($data['quantity'] <= 0) {
            $errors['quantity'] = 'La cantidad debe ser mayor que cero.';
        }

        return $errors;
    }
}
