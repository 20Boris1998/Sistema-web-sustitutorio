<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Procesar eliminación
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $db->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: productos.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        die("Error al eliminar producto: " . $e->getMessage());
    }
} else {
    header('Location: productos.php');
    exit;
}
?>
