<?php
// Diagnóstico completo del sistema
echo "<h1>Diagnóstico del Sistema</h1>";

echo "<h2>1. Información del Servidor</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' . "<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] ?? 'Unknown' . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] ?? 'Unknown' . "<br>";

echo "<h2>2. Configuración de URLs</h2>";
$baseDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
echo "Base Directory: " . $baseDir . "<br>";
echo "Current URL: " . (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] . "<br>";

echo "<h2>3. Test de .htaccess</h2>";
if (file_exists('.htaccess')) {
    echo ".htaccess: EXISTE<br>";
    echo "Contenido:<br><pre>" . htmlspecialchars(file_get_contents('.htaccess')) . "</pre>";
} else {
    echo ".htaccess: NO EXISTE<br>";
}

echo "<h2>4. Test de Base de Datos</h2>";
try {
    require_once __DIR__ . '/../app/Core/Database.php';
    $db = App\Core\Database::getConnection();
    echo "BD Connection: OK<br>";
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM usuarios");
    $result = $stmt->fetch();
    echo "Usuarios en BD: " . $result['count'] . "<br>";
} catch (Exception $e) {
    echo "BD Error: " . $e->getMessage() . "<br>";
}

echo "<h2>5. Enlaces de prueba</h2>";
echo '<a href="' . $baseDir . '/login">Test Login</a><br>';
echo '<a href="' . $baseDir . '/productos">Test Productos</a><br>';
echo '<a href="' . $baseDir . '/logout">Test Logout</a><br>';
?>
