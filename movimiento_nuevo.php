<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Obtener productos
$stmt = $db->query("SELECT id, codigo, nombre, stock FROM productos WHERE activo = 1 ORDER BY nombre");
$productos = $stmt->fetchAll();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = $_POST['producto_id'];
    $tipo = $_POST['tipo'];
    $cantidad = $_POST['cantidad'];
    $notas = $_POST['notas'];
    
    try {
        $db->beginTransaction();
        
        // Insertar movimiento
        $stmt = $db->prepare("
            INSERT INTO movimientos (producto_id, tipo, cantidad, usuario_id, notas) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$producto_id, $tipo, $cantidad, $_SESSION['user_id'], $notas]);
        
        // Actualizar stock del producto
        if ($tipo === 'entrada') {
            $stmt = $db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        } else {
            $stmt = $db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        }
        $stmt->execute([$cantidad, $producto_id]);
        
        $db->commit();
        
        header('Location: movimientos.php?msg=created');
        exit;
    } catch (PDOException $e) {
        $db->rollBack();
        $error = "Error al crear movimiento: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Movimiento - Sistema de Inventario</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: #007bff; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 24px; }
        .nav-buttons { display: flex; gap: 10px; }
        .btn { padding: 8px 16px; background: white; color: #007bff; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: #f8f9fa; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #218838; }
        .container { max-width: 800px; margin: 20px auto; padding: 0 20px; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-header { padding: 20px; border-bottom: 1px solid #eee; }
        .card-body { padding: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; 
        }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
        .user-info { color: #f8f9fa; margin-right: 15px; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 10px; background: #f8d7da; border-radius: 5px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 10px; }
            .nav-buttons { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Nuevo Movimiento</h1>
            <span class="user-info">Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        </div>
        <div class="nav-buttons">
            <a href="index.php" class="btn">Inicio</a>
            <a href="productos.php" class="btn">Productos</a>
            <a href="movimientos.php" class="btn">Movimientos</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Registrar Movimiento de Inventario</h2>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label for="producto">Producto *</label>
                        <select id="producto" name="producto_id" required>
                            <option value="">Seleccione un producto</option>
                            <?php foreach ($productos as $producto): ?>
                            <option value="<?php echo $producto['id']; ?>">
                                <?php echo htmlspecialchars($producto['codigo'] . ' - ' . $producto['nombre'] . ' (Stock: ' . $producto['stock'] . ')'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="tipo">Tipo de Movimiento *</label>
                        <select id="tipo" name="tipo" required>
                            <option value="entrada">Entrada (aumenta stock)</option>
                            <option value="salida">Salida (reduce stock)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="cantidad">Cantidad *</label>
                        <input type="number" id="cantidad" name="cantidad" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="notas">Notas</label>
                        <textarea id="notas" name="notas" rows="3" placeholder="Motivo del movimiento..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Registrar Movimiento</button>
                        <a href="movimientos.php" class="btn">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
