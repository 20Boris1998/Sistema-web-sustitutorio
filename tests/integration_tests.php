<?php
// Pruebas de integración del sistema
error_reporting(E_ALL);
ini_set('display_errors', 1);

class IntegrationTests {
    private $database;
    private $results = [];
    private $testData = [];
    
    public function __construct() {
        require_once __DIR__ . '/../config.php';
        $this->database = Database::getInstance();
    }
    
    public function runAllTests() {
        echo "<h1>Pruebas de Integración - Sistema de Inventario</h1>";
        
        $this->setupTestData();
        $this->testCompleteProductFlow();
        $this->testCompleteMovementFlow();
        $this->testUserSessionManagement();
        $this->testStockConsistency();
        $this->testNavigationFlow();
        
        $this->cleanupTestData();
        $this->showResults();
    }
    
    private function setupTestData() {
        try {
            $db = $this->database->getConnection();
            
            // Crear usuario de prueba
            $stmt = $db->prepare("INSERT INTO usuarios (usuario, contrasena, rol) VALUES (?, ?, ?)");
            $stmt->execute(['testuser', password_hash('test123', PASSWORD_DEFAULT), 'empleado']);
            $this->testData['user_id'] = $db->lastInsertId();
            
            // Crear categoría de prueba
            $stmt = $db->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
            $stmt->execute(['Categoría Test', 'Categoría para pruebas']);
            $this->testData['categoria_id'] = $db->lastInsertId();
            
            // Crear producto de prueba
            $stmt = $db->prepare("INSERT INTO productos (codigo, nombre, categoria_id, stock, stock_minimo, precio_unitario) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(['TEST001', 'Producto Integración', $this->testData['categoria_id'], 50, 10, 100.00]);
            $this->testData['producto_id'] = $db->lastInsertId();
            
            $this->results['setup'] = ['status' => 'PASS', 'message' => 'Datos de prueba creados'];
        } catch (Exception $e) {
            $this->results['setup'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testCompleteProductFlow() {
        try {
            $db = $this->database->getConnection();
            
            // 1. Crear producto
            $stmt = $db->prepare("INSERT INTO productos (codigo, nombre, precio_unitario) VALUES (?, ?, ?)");
            $stmt->execute(['FLOW001', 'Producto Flujo', 150.00]);
            $productId = $db->lastInsertId();
            
            // 2. Leer producto
            $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            
            if (!$product) {
                throw new Exception('No se pudo leer el producto creado');
            }
            
            // 3. Actualizar producto
            $stmt = $db->prepare("UPDATE productos SET nombre = ? WHERE id = ?");
            $stmt->execute(['Producto Flujo Actualizado', $productId]);
            
            // 4. Verificar actualización
            $stmt = $db->prepare("SELECT nombre FROM productos WHERE id = ?");
            $stmt->execute([$productId]);
            $updatedName = $stmt->fetch()['nombre'];
            
            if ($updatedName !== 'Producto Flujo Actualizado') {
                throw new Exception('La actualización no se reflejó correctamente');
            }
            
            // 5. Eliminar producto (soft delete)
            $stmt = $db->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
            $stmt->execute([$productId]);
            
            // 6. Verificar que ya no aparezca en consultas
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM productos WHERE id = ? AND activo = 1");
            $stmt->execute([$productId]);
            $count = $stmt->fetch()['count'];
            
            if ($count > 0) {
                throw new Exception('El producto eliminado todavía aparece como activo');
            }
            
            $this->results['product_flow'] = ['status' => 'PASS', 'message' => 'Flujo completo de productos funcional'];
        } catch (Exception $e) {
            $this->results['product_flow'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testCompleteMovementFlow() {
        try {
            $db = $this->database->getConnection();
            
            // Obtener stock inicial
            $stmt = $db->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $initialStock = $stmt->fetch()['stock'];
            
            // 1. Registrar entrada
            $stmt = $db->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id, notas) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$this->testData['producto_id'], 'entrada', 20, $this->testData['user_id'], 'Entrada de prueba']);
            
            // 2. Actualizar stock
            $stmt = $db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
            $stmt->execute([20, $this->testData['producto_id']]);
            
            // 3. Verificar stock después de entrada
            $stmt = $db->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $stockAfterEntry = $stmt->fetch()['stock'];
            
            if ($stockAfterEntry !== $initialStock + 20) {
                throw new Exception('Stock no se actualizó correctamente después de entrada');
            }
            
            // 4. Registrar salida
            $stmt = $db->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id, notas) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$this->testData['producto_id'], 'salida', 10, $this->testData['user_id'], 'Salida de prueba']);
            
            // 5. Actualizar stock
            $stmt = $db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt->execute([10, $this->testData['producto_id']]);
            
            // 6. Verificar stock final
            $stmt = $db->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $finalStock = $stmt->fetch()['stock'];
            
            if ($finalStock !== $initialStock + 10) {
                throw new Exception('Stock no se actualizó correctamente después de salida');
            }
            
            // 7. Verificar historial de movimientos
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM movimientos WHERE producto_id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $movementCount = $stmt->fetch()['count'];
            
            if ($movementCount < 2) {
                throw new Exception('No se registraron todos los movimientos');
            }
            
            $this->results['movement_flow'] = ['status' => 'PASS', 'message' => 'Flujo completo de movimientos funcional'];
        } catch (Exception $e) {
            $this->results['movement_flow'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testUserSessionManagement() {
        try {
            // Simular login
            session_start();
            $_SESSION['user_id'] = $this->testData['user_id'];
            $_SESSION['username'] = 'testuser';
            $_SESSION['role'] = 'empleado';
            
            // Verificar que la sesión se estableció
            if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== $this->testData['user_id']) {
                throw new Exception('No se pudo establecer la sesión de usuario');
            }
            
            // Simular logout
            session_destroy();
            
            // Verificar que la sesión se destruyó
            if (session_status() === PHP_SESSION_ACTIVE) {
                throw new Exception('La sesión no se destruyó correctamente');
            }
            
            $this->results['session_management'] = ['status' => 'PASS', 'message' => 'Gestión de sesiones funcional'];
        } catch (Exception $e) {
            $this->results['session_management'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testStockConsistency() {
        try {
            $db = $this->database->getConnection();
            
            // Obtener todos los movimientos del producto de prueba
            $stmt = $db->prepare("SELECT tipo, cantidad FROM movimientos WHERE producto_id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $movements = $stmt->fetchAll();
            
            // Calcular stock esperado basado en movimientos
            $expectedStock = 50; // Stock inicial
            foreach ($movements as $movement) {
                if ($movement['tipo'] === 'entrada') {
                    $expectedStock += $movement['cantidad'];
                } else {
                    $expectedStock -= $movement['cantidad'];
                }
            }
            
            // Obtener stock actual
            $stmt = $db->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$this->testData['producto_id']]);
            $actualStock = $stmt->fetch()['stock'];
            
            if ($expectedStock !== $actualStock) {
                throw new Exception("Inconsistencia de stock: Esperado $expectedStock, Actual $actualStock");
            }
            
            $this->results['stock_consistency'] = ['status' => 'PASS', 'message' => 'Consistencia de stock verificada'];
        } catch (Exception $e) {
            $this->results['stock_consistency'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function testNavigationFlow() {
        try {
            // Verificar que todos los archivos principales existan
            $requiredFiles = [
                'index.php',
                'login.php',
                'logout.php',
                'productos.php',
                'producto_nuevo.php',
                'producto_editar.php',
                'movimientos.php',
                'movimiento_nuevo.php',
                'config.php'
            ];
            
            foreach ($requiredFiles as $file) {
                if (!file_exists(__DIR__ . '/../' . $file)) {
                    throw new Exception("Archivo requerido no encontrado: $file");
                }
            }
            
            // Verificar que las funciones principales estén definidas
            require_once __DIR__ . '/../config.php';
            
            if (!function_exists('isLoggedIn')) {
                throw new Exception('Función isLoggedIn no definida');
            }
            
            if (!function_exists('requireLogin')) {
                throw new Exception('Función requireLogin no definida');
            }
            
            if (!function_exists('logout')) {
                throw new Exception('Función logout no definida');
            }
            
            $this->results['navigation_flow'] = ['status' => 'PASS', 'message' => 'Navegación y estructura funcional'];
        } catch (Exception $e) {
            $this->results['navigation_flow'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function cleanupTestData() {
        try {
            $db = $this->database->getConnection();
            
            // Eliminar datos de prueba
            if (isset($this->testData['user_id'])) {
                $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ?");
                $stmt->execute([$this->testData['user_id']]);
            }
            
            if (isset($this->testData['producto_id'])) {
                $stmt = $db->prepare("DELETE FROM movimientos WHERE producto_id = ?");
                $stmt->execute([$this->testData['producto_id']]);
                
                $stmt = $db->prepare("DELETE FROM productos WHERE id = ?");
                $stmt->execute([$this->testData['producto_id']]);
            }
            
            if (isset($this->testData['categoria_id'])) {
                $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
                $stmt->execute([$this->testData['categoria_id']]);
            }
            
            $this->results['cleanup'] = ['status' => 'PASS', 'message' => 'Limpieza de datos completada'];
        } catch (Exception $e) {
            $this->results['cleanup'] = ['status' => 'FAIL', 'message' => $e->getMessage()];
        }
    }
    
    private function showResults() {
        echo "<h2>Resultados de Pruebas de Integración</h2>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Test</th><th>Estado</th><th>Mensaje</th></tr>";
        
        foreach ($this->results as $test => $result) {
            $color = $result['status'] == 'PASS' ? 'green' : 'red';
            echo "<tr style='color: $color;'>";
            echo "<td>" . htmlspecialchars($test) . "</td>";
            echo "<td>" . htmlspecialchars($result['status']) . "</td>";
            echo "<td>" . htmlspecialchars($result['message']) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        $pass = count(array_filter($this->results, fn($r) => $r['status'] == 'PASS'));
        $fail = count(array_filter($this->results, fn($r) => $r['status'] == 'FAIL'));
        
        echo "<h3>Resumen: $pass PASADOS, $fail FALLIDOS</h3>";
    }
}

// Ejecutar pruebas
if (isset($_GET['run_integration'])) {
    $tester = new IntegrationTests();
    $tester->runAllTests();
} else {
    echo "<h1>Pruebas de Integración</h1>";
    echo "<a href='?run_integration=1'>Ejecutar Pruebas de Integración</a>";
}
?>
