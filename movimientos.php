<?php
require_once 'config.php';
requireLogin();

$db = Database::getInstance()->getConnection();

// Obtener movimientos con productos
$stmt = $db->prepare("
    SELECT m.*, p.codigo, p.nombre as producto_nombre, u.usuario 
    FROM movimientos m
    JOIN productos p ON m.producto_id = p.id
    JOIN usuarios u ON m.usuario_id = u.id
    ORDER BY m.creado_en DESC
    LIMIT 50
");
$stmt->execute();
$movimientos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimientos - Sistema de Inventario</title>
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
        .card { background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-header { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: bold; }
        .entrada { color: #28a745; font-weight: bold; }
        .salida { color: #dc3545; font-weight: bold; }
        .user-info { color: #f8f9fa; margin-right: 15px; }
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 10px; }
            .nav-buttons { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Movimientos de Inventario</h1>
            <span class="user-info">Usuario: <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
        </div>
        <div class="nav-buttons">
            <a href="index.php" class="btn">Inicio</a>
            <a href="productos.php" class="btn">Productos</a>
            <a href="movimiento_nuevo.php" class="btn btn-primary">Nuevo Movimiento</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Historial de Movimientos</h2>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Usuario</th>
                            <th>Notas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $movimiento): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($movimiento['creado_en'])); ?></td>
                            <td><?php echo htmlspecialchars($movimiento['codigo'] . ' - ' . $movimiento['producto_nombre']); ?></td>
                            <td class="<?php echo $movimiento['tipo']; ?>">
                                <?php echo ucfirst($movimiento['tipo']); ?>
                            </td>
                            <td><?php echo $movimiento['cantidad']; ?></td>
                            <td><?php echo htmlspecialchars($movimiento['usuario']); ?></td>
                            <td><?php echo htmlspecialchars($movimiento['notas'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
