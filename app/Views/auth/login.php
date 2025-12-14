<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login - Inventarios</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family:Arial,Helvetica,sans-serif;margin:0;padding:0;background:#f4f4f4}
        header{background:#2c3e50;color:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
        header h1{margin:0;font-size:18px}
        header .nav-buttons{display:flex;gap:8px}
        .container{max-width:400px;margin:60px auto;padding:10px}
        .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
        h1{text-align:center;font-size:20px;margin-bottom:16px}
        label{display:block;margin-bottom:8px;font-weight:500}
        input{width:100%;padding:8px;margin-top:2px;border:1px solid #ddd;border-radius:4px;box-sizing:border-box}
        .btn{display:inline-block;padding:8px 12px;border-radius:4px;border:1px solid #2c3e50;background:#2c3e50;color:#fff;text-align:center;text-decoration:none;cursor:pointer;transition:background-color 0.2s}
        .btn:hover{background:#34495e}
        .btn-outline{background:transparent;color:#2c3e50}
        .btn-outline:hover{background:#2c3e50;color:#fff}
        .error{color:#c0392b;font-size:13px;margin-bottom:8px;padding:8px;background:#fdf2f2;border-radius:4px;border-left:4px solid #c0392b}
        .form-group{margin-bottom:16px}
        .form-footer{display:flex;gap:8px;margin-top:20px}
        .form-footer .btn{flex:1}
        @media (max-width:480px){
            .container{margin:20px auto;padding:5px}
            header{flex-direction:column;gap:10px;padding:16px}
            header .nav-buttons{flex-wrap:wrap;justify-content:center}
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Ingreso al sistema</h1>
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($_GET['timeout'])): ?>
            <div class="error">Tu sesión ha expirado por inactividad. Por favor ingresa nuevamente.</div>
        <?php endif; ?>
        <form method="post" action="login">
            <div class="form-group">
                <label for="username">Usuario</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-footer">
                <button class="btn" type="submit">Ingresar</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
