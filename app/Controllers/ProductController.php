<?php

namespace App\Controllers;

use App\Models\ProductModel;
use PDO;

class ProductController
{
    private ProductModel $productModel;

    public function __construct(PDO $db)
    {
        $this->productModel = new ProductModel($db);
    }

    public function index(): void
    {
        $filters = [
            'q'           => $_GET['q'] ?? null,
            'category_id' => $_GET['category_id'] ?? null,
            'stock_lt'    => $_GET['stock_lt'] ?? null,
        ];

        $products   = $this->productModel->all($filters);
        $categories = $this->productModel->categories();

        require __DIR__ . '/../Views/products/index.php';
    }

    public function create(): void
    {
        $categories = $this->productModel->categories();
        $errors = [];
        $old = [];
        require __DIR__ . '/../Views/products/create.php';
    }

    public function store(): void
    {
        $data = [
            'code'        => trim($_POST['code'] ?? ''),
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category_id' => $_POST['category_id'] ?? null,
            'unit_price'  => (float)($_POST['unit_price'] ?? 0),
            'unit_measure'=> trim($_POST['unit_measure'] ?? 'unidad'),
            'stock'       => (int)($_POST['stock'] ?? 0),
            'min_stock'   => (int)($_POST['min_stock'] ?? 0),
        ];

        $errors = $this->validate($data, true);

        if (!empty($errors)) {
            $categories = $this->productModel->categories();
            $old = $data;
            require __DIR__ . '/../Views/products/create.php';
            return;
        }

        $this->productModel->create($data);

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim(dirname($scriptName), '/');
        header('Location: ' . $baseDir . '/productos?msg=created');
        exit;
    }

    public function edit(int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            http_response_code(404);
            echo 'Producto no encontrado';
            return;
        }

        $categories = $this->productModel->categories();
        $errors = [];
        $old = $product;

        require __DIR__ . '/../Views/products/edit.php';
    }

    public function update(int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            http_response_code(404);
            echo 'Producto no encontrado';
            return;
        }

        $data = [
            'code'        => trim($_POST['code'] ?? ''),
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category_id' => $_POST['category_id'] ?? null,
            'unit_price'  => (float)($_POST['unit_price'] ?? 0),
            'unit_measure'=> trim($_POST['unit_measure'] ?? 'unidad'),
            'stock'       => (int)($_POST['stock'] ?? 0),
            'min_stock'   => (int)($_POST['min_stock'] ?? 0),
        ];

        $errors = $this->validate($data, false, $id);

        if (!empty($errors)) {
            $categories = $this->productModel->categories();
            $old = $data;
            $old['id'] = $id;
            require __DIR__ . '/../Views/products/edit.php';
            return;
        }

        $this->productModel->update($id, $data);

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim(dirname($scriptName), '/');
        header('Location: ' . $baseDir . '/productos?msg=updated');
        exit;
    }

    public function delete(int $id): void
    {
        $this->productModel->delete($id);

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim(dirname($scriptName), '/');
        header('Location: ' . $baseDir . '/productos?msg=deleted');
        exit;
    }

    private function validate(array $data, bool $isCreate = true, ?int $id = null): array
    {
        $errors = [];

        if ($data['code'] === '') {
            $errors['code'] = 'El código es obligatorio.';
        }
        if ($data['name'] === '') {
            $errors['name'] = 'El nombre es obligatorio.';
        }
        if ($data['unit_price'] < 0) {
            $errors['unit_price'] = 'El precio unitario no puede ser negativo.';
        }
        if ($data['stock'] < 0) {
            $errors['stock'] = 'El stock no puede ser negativo.';
        }

        if ($data['code'] !== '') {
            $existing = $this->productModel->findByCode($data['code']);
            if ($existing && ($isCreate || (int)$existing['id'] !== $id)) {
                $errors['code'] = 'El código ya existe para otro producto.';
            }
        }

        return $errors;
    }
}
