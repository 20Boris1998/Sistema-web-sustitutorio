<?php
// Script para configurar la base de datos
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS inventario");
    $pdo->exec("USE inventario");
    
    // Leer y ejecutar el archivo SQL
    $sql = file_get_contents('database_new.sql');
    $pdo->exec($sql);
    
    echo "Base de datos configurada correctamente<br>";
    
    // Actualizar contraseña del admin a hash
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE usuarios SET contrasena = ? WHERE usuario = 'admin'")->execute([$hash]);
    
    echo "Usuario admin configurado correctamente<br>";
    echo "<a href='login.php'>Ir al login</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
