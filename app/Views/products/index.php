<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Productos - Listado</title>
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
        .btn-danger{background:#c0392b;color:#fff;border-color:#c0392b}
        .btn-danger:hover{background:#e74c3c}
        .filters label{display:block;margin-bottom:6px;font-size:14px;font-weight:500}
        .filters input,.filters select{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;box-sizing:border-box}
        .grid{display:grid;grid-template-columns:2fr 1fr;gap:16px}
        .msg{padding:12px;background:#e0ffe0;border:1px solid #8bc34a;border-radius:4px;margin-bottom:10px;color:#2e7d32}
        .user-info{color:#ecf0f1;font-size:14px;margin-right:12px}
        @media (max-width:768px){
            .grid{grid-template-columns:1fr}
            header{flex-direction:column;gap:10px;padding:16px}
            header .nav-buttons{flex-wrap:wrap;justify-content:center}
            .actions{flex-direction:column}
            table{font-size:14px}
            th,td{padding:8px}
        }
    </style>
</head>
<body>
<header>
    <div><strong>Gestión de Productos</strong></div>
    <div class="nav-buttons">
        <span class="user-info">Usuario: <?= htmlspecialchars($_SESSION['usuario']['usuario'] ?? '') ?> (<?= htmlspecialchars($_SESSION['usuario']['rol'] ?? '') ?>)</span>
        <a class="btn" href="movimientos">Movimientos</a>
        <a class="btn" href="logout">Cerrar sesión</a>
    </div>
</header>
<div class="container">
    <div class="card">
        <a href="productos/crear" class="btn btn-primary">Nuevo producto</a>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="msg">
            <?php if ($_GET['msg'] === 'created') echo 'Producto creado correctamente.'; ?>
            <?php if ($_GET['msg'] === 'updated') echo 'Producto actualizado correctamente.'; ?>
            <?php if ($_GET['msg'] === 'deleted') echo 'Producto eliminado correctamente.'; ?>
        </div>
    <?php endif; ?>

    <div class="grid">
        <div class="card">
            <h2>Listado de productos</h2>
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
                <?php if (empty($products)): ?>
                    <tr><td colspan="6">No hay productos registrados.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['codigo']) ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['categoria_nombre'] ?? '—') ?></td>
                            <td><?= (int)$p['stock'] ?></td>
                            <td><?= number_format($p['precio_unitario'], 2) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn" href="productos/editar/<?= (int)$p['id'] ?>">Editar</a>
                                    <a class="btn btn-danger" href="productos/eliminar/<?= (int)$p['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <aside class="card">
            <h3>Filtros</h3>
            <form method="get" class="filters">
                <label>
                    Buscar (código/nombre):
                    <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </label>
                <label>
                    Categoría:
                    <select name="category_id">
                        <option value="">-- Todas --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= (!empty($_GET['category_id']) && $_GET['category_id'] == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Stock menor que:
                    <input type="number" name="stock_lt" value="<?= htmlspecialchars($_GET['stock_lt'] ?? '') ?>">
                </label>
                <button class="btn btn-primary" type="submit">Aplicar filtros</button>
            </form>
        </aside>
    </div>
</div>
</body>
</html>
