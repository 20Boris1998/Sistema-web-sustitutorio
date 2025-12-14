<?php
// Pruebas unitarias para la aplicación
error_reporting(E_ALL);
ini_set('display_errors', 1);

class TestManager {
    private $database;
    private $results = [];
    
    public function __construct() {
        require_once __DIR__ . '/../config.php';
        $this->database = Database::getInstance();
    }
    
    public function runAllTests() {
        echo "<h1>Pruebas Unitarias - Sistema de Inventario</h1>";
        
        $this->testDatabaseConnection();
        $this->testUserAuthentication();
        $this->testProductCRUD();
        $this->testMovementCRUD();
        $this->testStockUpdates();
        
        $this->showResults();
    }
    
    private function testDatabaseConnection() {
        try {
            $db = $this->database->getConnection();
            $stmt = $db->query("SELECT 1");
            $this->results['database'] = ['status' => 'PASS', 'message' => 'Conexión a BD exitosa'];
        } catch (Exception $e) {
            $this->results['database'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testUserAuthentication() {
        try {
            // Test login con credenciales correctas
            $db = $this->database->getConnection();
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $stmt->execute(['admin']);
            $user = $stmt->fetch();
            
            if ($user && password_verify('admin123', $user['contrasena'])) {
                $this->results['auth'] = ['status' => 'PASS', 'message' => 'Autenticación funcional'];
            } else {
                $this->results['auth'] = ['status' => 'FAIL', 'message' => 'Autenticación fallida'];
            }
        } catch (Exception $e) {
            $this->results['auth'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testProductCRUD() {
        try {
            $db = $this->database->getConnection();
            
            // Test Create
            $stmt = $db->prepare("INSERT INTO productos (codigo, nombre, precio_unitario) VALUES (?, ?, ?)");
            $stmt->execute(['TEST001', 'Producto Test', 100.00]);
            $productId = $db->lastInsertId();
            
            // Test Read
            $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            
            // Test Update
            $stmt = $db->prepare("UPDATE productos SET nombre = ? WHERE id = ?");
            $stmt->execute(['Producto Test Actualizado', $productId]);
            
            // Test Delete (soft delete)
            $stmt = $db->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
            $stmt->execute([$productId]);
            
            $this->results['product_crud'] = ['status' => 'PASS', 'message' => 'CRUD de productos funcional'];
        } catch (Exception $e) {
            $this->results['product_crud'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testMovementCRUD() {
        try {
            $db = $this->database->getConnection();
            
            // Obtener producto para test
            $stmt = $db->prepare("SELECT id FROM productos WHERE activo = 1 LIMIT 1");
            $stmt->execute();
            $product = $stmt->fetch();
            
            if (!$product) {
                $this->results['movement_crud'] = ['status' => 'SKIP', 'message' => 'No hay productos para test'];
                return;
            }
            
            // Test Create Movement
            $stmt = $db->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product['id'], 'entrada', 10, 1]);
            $movementId = $db->lastInsertId();
            
            // Test Read Movement
            $stmt = $db->prepare("SELECT * FROM movimientos WHERE id = ?");
            $stmt->execute([$movementId]);
            $movement = $stmt->fetch();
            
            $this->results['movement_crud'] = ['status' => 'PASS', 'message' => 'CRUD de movimientos funcional'];
        } catch (Exception $e) {
            $this->results['movement_crud'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testStockUpdates() {
        try {
            $db = $this->database->getConnection();
            
            // Obtener producto para test
            $stmt = $db->prepare("SELECT id, stock FROM productos WHERE activo = 1 LIMIT 1");
            $stmt->execute();
            $product = $stmt->fetch();
            
            if (!$product) {
                $this->results['stock_updates'] = ['status' => 'SKIP', 'message' => 'No hay productos para test'];
                return;
            }
            
            $originalStock = $product['stock'];
            
            // Test entrada
            $db->beginTransaction();
            $stmt = $db->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$product['id'], 'entrada', 5, 1]);
            $stmt = $db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $stmt->execute([5, $product['id']]);
            $db->commit();
            
            // Verificar stock actualizado
            $stmt = $db->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$product['id']]);
            $newStock = $stmt->fetch()['stock'];
            
            if ($newStock == $originalStock + 5) {
                $this->results['stock_updates'] = ['status' => 'PASS', 'message' => 'Actualización de stock funcional'];
            } else {
                $this->results['stock_updates'] = ['status' => 'FAIL', 'message' => 'Stock no se actualizó correctamente'];
            }
        } catch (Exception $e) {
            $this->results['stock_updates'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function showResults() {
        echo "<h2>Resultados de Pruebas</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Test</th><th>Estado</th><th>Mensaje</th></tr>";
        
        foreach ($this->results as $test => $result) {
            $color = $result['status'] == 'PASS' ? 'green' : ($result['status'] == 'SKIP' ? 'orange' : 'red');
            echo "<tr style='color: $color;'>";
            echo "<td>" . htmlspecialchars($test) . "</td>";
            echo "<td>" . htmlspecialchars($result['status']) . "</td>";
            echo "<td>" . htmlspecialchars($result['message']) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        $pass = count(array_filter($this->results, fn($r) => $r['status'] == 'PASS'));
        $fail = count(array_filter($this->results, fn($r) => $r['status'] == 'FAIL'));
        $skip = count(array_filter($this->results, fn($r) => $r['status'] == 'SKIP'));
        
        echo "<h3>Resumen: $pass PASADOS, $fail FALLIDOS, $skip OMITIDOS</h3>";
    }
}

// Ejecutar pruebas
if (isset($_GET['run_tests'])) {
    $tester = new TestManager();
    $tester->runAllTests();
} else {
    echo "<h1>Pruebas Unitarias</h1>";
    echo "<a href='?run_tests=1'>Ejecutar Todas las Pruebas</a>";
}
?>
