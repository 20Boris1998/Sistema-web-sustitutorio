<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Obtener producto
if (!isset($_GET['id'])) {
    header('Location: productos.php');
    exit;
}

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM productos WHERE id = ? AND activo = 1");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: productos.php');
    exit;
}

// Obtener categorías
$stmt = $db->query("SELECT * FROM categorias ORDER BY nombre");
$categorias = $stmt->fetchAll();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $categoria_id = $_POST['categoria_id'] ?: null;
    $stock = $_POST['stock'];
    $stock_minimo = $_POST['stock_minimo'];
    $precio = $_POST['precio'];
    $unidad = $_POST['unidad'];
    $descripcion = $_POST['descripcion'];
    
    try {
        $stmt = $db->prepare("
            UPDATE productos 
            SET codigo = ?, nombre = ?, categoria_id = ?, stock = ?, stock_minimo = ?, 
                precio_unitario = ?, unidad_medida = ?, descripcion = ?
            WHERE id = ?
        ");
        $stmt->execute([$codigo, $nombre, $categoria_id, $stock, Weird response format.flare</think>
	$precio,": "product</div>
”; $unidad, $descripcion, $id]);
        
        header('Location: productos.php?msg=updated');
        exit;
    } catch (PDOException $e) {
        $error = "Error al actualizar producto: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Sistema de Inventario</title>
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
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
        .user-info { color: #f8f9fa; margin-right: 15px; }
        .error { color: #dc3545; margin-bottom: 15px; padding: 10px; background: #f8d7da; border-radius: 5px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 10px; }
            .nav-buttons { flex-wrap: wrap; justify-content: center; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Editar Producto</h1>
            <span class="user-info">Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        </div>
        <div class="nav-buttons">
            <a href="index.php" class="btn">Inicio</a>
            <a href="productos.php" class="btn">Productos</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Editar Producto</h2>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="post">
                    <div class="form-group">
                        <label for="codigo">Código *</label>
                        <input type="text" id="codigo" name="codigo" value="<?php echo htmlspecialchars($producto['codigo']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria">Categoría</label>
                        <select id="categoria" name="categoria_id">
                            <option value="">Sin categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>" <?php echo ($producto['categoria_id'] == $categoria['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="stock">Stock</label>
                            <input type="number" id="stock" name="stock" value="<?php echo $producto['stock']; ?>" min="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock_minimo">Stock Mínimo</label>
                            <input type="number" id="stock_minimo" name="stock_minimo" value="<?php echo $producto['stock_minimo']; ?>" min="0">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="precio">Precio Unitario *</label>
                        <input type="number" id="precio" name="precio" value="<?php echo $producto['precio_unitario']; ?>" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="unidad">Unidad de Medida</label>
                        <input type="text" id="unidad" name="unidad" value="<?php echo htmlspecialchars($producto['unidad_medida']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                        <a href="productos.php" class="btn">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
