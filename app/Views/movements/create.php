<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nuevo movimiento</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:0;padding:0;background:#f4f4f4}
        header{background:#2c3e50;color:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
        header h1{margin:0;font-size:18px}
        header .nav-buttons{display:flex;gap:8px}
        .container{max-width:800px;margin:20px auto;padding:10px}
        .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
        label{display:block;margin-bottom:8px;font-weight:500}
        input,select,textarea{width:100%;padding:8px;font-size:14px;border:1px solid #ddd;border-radius:4px;box-sizing:border-box}
        .btn{display:inline-block;padding:8px 12px;border-radius:4px;text-decoration:none;border:1px solid #2c3e50;color:#2c3e50;font-size:14px;cursor:pointer;transition:all 0.2s}
        .btn:hover{background:#f8f9fa}
        .btn-primary{background:#2c3e50;color:#fff;border-color:#2c3e50}
        .btn-primary:hover{background:#34495e}
        .error{color:#c0392b;font-size:13px;padding:8px;background:#fdf2f2;border-radius:4px;border-left:4px solid #c0392b}
        .field{margin-bottom:16px}
        .form-footer{display:flex;gap:8px;margin-top:20px}
        .user-info{color:#ecf0f1;font-size:14px;margin-right:12px}
        @media (max-width:768px){
            header{flex-direction:column;gap:10px;padding:16px}
            header .nav-buttons{flex-wrap:wrap;justify-content:center}
            .form-footer{flex-direction:column}
        }
    </style>
</head>
<body>
<header>
    <div>
        <h1>Nuevo movimiento de inventario</h1>
    </div>
    <div class="nav-buttons">
        <span class="user-info">Usuario: <?= htmlspecialchars($_SESSION['usuario']['usuario'] ?? '') ?> (<?= htmlspecialchars($_SESSION['usuario']['rol'] ?? '') ?>)</span>
        <a class="btn" href="movimientos">← Volver</a>
        <a class="btn" href="productos">Productos</a>
        <a class="btn" href="logout">Cerrar sesión</a>
    </div>
</header>
<div class="container">
    <div class="card">
        <?php if (!empty($errors['general'])): ?><div class="error"><?= htmlspecialchars($errors['general']) ?></div><?php endif; ?>
        <form method="post" action="movimientos/crear">
            <div class="field">
                <label>Producto *</label>
                <select name="product_id">
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= (!empty($old['product_id']) && $old['product_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['codigo'] . ' - ' . $p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['product_id'])): ?><div class="error"><?= htmlspecialchars($errors['product_id']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Tipo *</label>
                <select name="type">
                    <option value="entrada" <?= (empty($old['type']) || $old['type'] === 'entrada') ? 'selected' : '' ?>>Entrada</option>
                    <option value="salida" <?= (!empty($old['type']) && $old['type'] === 'salida') ? 'selected' : '' ?>>Salida</option>
                </select>
                <?php if (!empty($errors['type'])): ?><div class="error"><?= htmlspecialchars($errors['type']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Cantidad *</label>
                <input type="number" name="quantity" value="<?= htmlspecialchars($old['quantity'] ?? '0') ?>">
                <?php if (!empty($errors['quantity'])): ?><div class="error"><?= htmlspecialchars($errors['quantity']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Notas</label>
                <textarea name="notes" rows="3"><?= htmlspecialchars($old['notes'] ?? '') ?></textarea>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn" href="movimientos">Volver</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
