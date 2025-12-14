<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Obtener productos con búsqueda y filtros
$where = "WHERE p.activo = 1";
$params = [];

if (!empty($_GET['buscar'])) {
    $where .= " AND (p.codigo LIKE ? OR p.nombre LIKE ?)";
    $params[] = '%' . $_GET['buscar'] . '%';
    $params[] = '%' . $_GET['buscar'] . '%';
}

if (!empty($_GET['categoria'])) {
    $where .= " AND p.categoria_id = ?";
    $params[] = $_GET['categoria'];
}

$stmt = $db->prepare("
    SELECT p.*, c.nombre as categoria_nombre 
    FROM productos p 
    LEFT JOIN categorias c ON p.categoria_id = c.id 
    $where 
    ORDER BY p.nombre
");
$stmt->execute($params);
$productos = $stmt->fetchAll();

// Obtener categorías
$stmt = $db->query("SELECT * FROM categorias ORDER BY nombre");
$categorias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Sistema de Inventario</title>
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
        .filters { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { margin-bottom: 5px; font-weight: bold; }
        .filter-group input, .filter-group select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-header { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: bold; }
        .actions { display: flex; gap: 5px; }
        .user-info { color: #f8f9fa; margin-right: 15px; }
        .stock-bajo { color: #dc3545; font-weight: bold; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 10px; }
            .nav-buttons { flex-wrap: wrap; justify-content: center; }
            .filter-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Productos</h1>
            <span class="user-info">Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        </div>
        <div class="nav-buttons">
            <a href="index.php" class="btn">Inicio</a>
            <a href="movimientos.php" class="btn">Movimientos</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="filters">
            <form method="get">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="buscar">Buscar:</label>
                        <input type="text" id="buscar" name="buscar" value="<?php echo htmlspecialchars($_GET['buscar'] ?? ''); ?>" placeholder="Código o nombre...">
                    </div>
                    <div class="filter-group">
                        <label for="categoria">Categoría:</label>
                        <select id="categoria" name="categoria">
                            <option value="">Todas</option>
                            <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>" <?php echo (isset($_GET['categoria']) && $_GET['categoria'] == $categoria['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Lista de Productos</h2>
                <a href="producto_nuevo.php" class="btn btn-primary">Nuevo Producto</a>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Stock</th>
                            <th>Stock Mínimo</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                            <td class="<?php echo ($producto['stock'] < $producto['stock_minimo']) ? 'stock-bajo' : ''; ?>">
                                <?php echo $producto['stock']; ?>
                            </td>
                            <td><?php echo $producto['stock_minimo']; ?></td>
                            <td>$<?php echo number_format($producto['precio_unitario'], 2); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="producto_editar.php?id=<?php echo $producto['id']; ?>" class="btn">Editar</a>
                                    <a href="producto_eliminar.php?id=<?php echo $producto['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este producto?');">Eliminar</a>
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
