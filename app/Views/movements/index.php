<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Movimientos de inventario</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:0;padding:0;background:#f4f4f4}
        header{background:#2c3e50;color:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
        header h1{margin:0;font-size:18px}
        header .nav-buttons{display:flex;gap:8px}
        .container{max-width:1100px;margin:20px auto;padding:10px}
        .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-bottom:16px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        th{background:#f8f9fa;font-weight:600}
        .btn{display:inline-block;padding:8px 12px;border-radius:4px;text-decoration:none;border:1px solid #2c3e50;color:#2c3e50;font-size:14px;cursor:pointer;transition:all 0.2s}
        .btn:hover{background:#f8f9fa}
        .btn-primary{background:#2c3e50;color:#fff;border-color:#2c3e50}
        .btn-primary:hover{background:#34495e}
        .user-info{color:#ecf0f1;font-size:14px;margin-right:12px}
        .msg{padding:12px;background:#e0ffe0;border:1px solid #8bc34a;border-radius:4px;margin-bottom:10px;color:#2e7d32}
        @media (max-width:768px){
            header{flex-direction:column;gap:10px;padding:16px}
            header .nav-buttons{flex-wrap:wrap;justify-content:center}
            table{font-size:14px}
            th,td{padding:8px}
        }
    </style>
</head>
<body>
<header>
    <div><strong>Movimientos de inventario</strong></div>
    <div class="nav-buttons">
        <span class="user-info">Usuario: <?= htmlspecialchars($_SESSION['usuario']['usuario'] ?? '') ?> (<?= htmlspecialchars($_SESSION['usuario']['rol'] ?? '') ?>)</span>
        <a class="btn" href="productos">Productos</a>
        <a class="btn" href="logout">Cerrar sesión</a>
    </div>
</header>
<div class="container">
    <div class="card">
        <a class="btn btn-primary" href="movimientos/crear">Nuevo movimiento</a>
    </div>
    <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'created'): ?>
        <div class="msg">Movimiento registrado correctamente.</div>
    <?php endif; ?>
    <div class="card">
        <h2>Listado</h2>
        <table>
            <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Usuario</th>
                <th>Notas</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($movements)): ?>
                <tr><td colspan="6">No hay movimientos registrados.</td></tr>
            <?php else: ?>
                <?php foreach ($movements as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['creado_en']) ?></td>
                        <td><?= htmlspecialchars($m['producto_codigo'] . ' - ' . $m['producto_nombre']) ?></td>
                        <td><?= htmlspecialchars($m['type']) ?></td>
                        <td><?= (int)$m['quantity'] ?></td>
                        <td><?= htmlspecialchars($m['usuario']) ?></td>
                        <td><?= htmlspecialchars($m['notes']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
