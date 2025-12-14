<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Obtener productos
$stmt = $db->prepare("
    SELECT p.*, c.nombre as categoria_nombre 
    FROM productos p 
    LEFT JOIN categorias c ON p.categoria_id = c.id 
    WHERE p.activo = 1 
    ORDER BY p.nombre
");
$stmt->execute();
$productos = $stmt->fetchAll();

// Estadísticas
$stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
$total_productos = $stmt->fetch()['total'];

$stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE stock < stock_minimo AND activo = 1");
$stock_bajo = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Inventario</title>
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
        .container { max-width: 1200px; margin: 20px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 36px; font-weight: bold; color: #007bff; }
        .stat-label { color: #666; margin-top: 5px; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card-header { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: bold; }
        .actions { display: flex; gap: 5px; }
        .user-info { color: #f8f9fa; margin-right: 15px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 10px; }
            .nav-buttons { flex-wrap: wrap; justify-content: center; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Sistema de Inventario</h1>
            <span class="user-info">Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        </div>
        <div class="nav-buttons">
            <a href="productos.php" class="btn">Productos</a>
            <a href="movimientos.php" class="btn">Movimientos</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_productos; ?></div>
                <div class="stat-label">Total Productos</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stock_bajo; ?></div>
                <div class="stat-label">Stock Bajo</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Productos Recientes</h2>
                <a href="productos.php" class="btn btn-primary">Ver Todos</a>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Stock</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($productos, 0, 5) as $producto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                            <td><?php echo $producto['stock']; ?></td>
                            <td>$<?php echo number_format($producto['precio_unitario'], 2); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="producto_editar.php?id=<?php echo $producto['id']; ?>" class="btn">Editar</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
