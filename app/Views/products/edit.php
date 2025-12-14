<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar producto</title>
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
        <h1>Editar producto</h1>
    </div>
    <div class="nav-buttons">
        <span class="user-info">Usuario: <?= htmlspecialchars($_SESSION['usuario']['usuario'] ?? '') ?> (<?= htmlspecialchars($_SESSION['usuario']['rol'] ?? '') ?>)</span>
        <a class="btn" href="productos">← Volver</a>
        <a class="btn" href="movimientos">Movimientos</a>
        <a class="btn" href="logout">Cerrar sesión</a>
    </div>
</header>
<div class="container">
    <div class="card">
        <form method="post" action="productos/editar/<?= (int)$old['id'] ?>">
            <div class="field">
                <label>Código *</label>
                <input type="text" name="code" value="<?= htmlspecialchars($old['code'] ?? '') ?>">
                <?php if (!empty($errors['code'])): ?><div class="error"><?= htmlspecialchars($errors['code']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Nombre *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
                <?php if (!empty($errors['name'])): ?><div class="error"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Categoría</label>
                <select name="category_id">
                    <option value="">-- Seleccionar --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (!empty($old['category_id']) && $old['category_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Precio unitario *</label>
                <input type="number" step="0.01" name="unit_price" value="<?= htmlspecialchars($old['unit_price'] ?? '0.00') ?>">
                <?php if (!empty($errors['unit_price'])): ?><div class="error"><?= htmlspecialchars($errors['unit_price']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Unidad de medida</label>
                <input type="text" name="unit_measure" value="<?= htmlspecialchars($old['unit_measure'] ?? 'unidad') ?>">
            </div>
            <div class="field">
                <label>Stock</label>
                <input type="number" name="stock" value="<?= htmlspecialchars($old['stock'] ?? '0') ?>">
                <?php if (!empty($errors['stock'])): ?><div class="error"><?= htmlspecialchars($errors['stock']) ?></div><?php endif; ?>
            </div>
            <div class="field">
                <label>Stock mínimo</label>
                <input type="number" name="min_stock" value="<?= htmlspecialchars($old['min_stock'] ?? '0') ?>">
            </div>
            <div class="field">
                <label>Descripción</label>
                <textarea name="description" rows="3"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a class="btn" href="productos">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
