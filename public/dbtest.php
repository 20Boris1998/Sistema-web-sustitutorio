<?php
// Test de conexión a la base de datos
try {
    require_once __DIR__ . '/../app/Core/Database.php';
    $db = App\Core\Database::getConnection();
    echo "Conexión a base de datos: OK\n";
    
    // Test de consulta
    $stmt = $db->query("SELECT COUNT(*) as count FROM usuarios");
    $result = $stmt->fetch();
    echo "Usuarios en BD: " . $result['count'] . "\n";
    
} catch (Exception $e) {
    echo "Error de conexión: " . $e->getMessage() . "\n";
}

// Test de rutas
echo "\nRuta base: " . __DIR__ . "\n";
echo "URL esperada: http://localhost/ExamenSustitutorio/public/\n";
?>
