<?php
// Script temporal para crear/actualizar un usuario administrador en la tabla `usuarios`.
// USO:
// 1) Abrir en el navegador: http://localhost/ExamenSustitutorio/crear_usuario_admin.php
// 2) Ver el mensaje de resultado.
// 3) (Opcional pero recomendado) Borrar este archivo cuando ya no lo necesites.

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = '127.0.0.1';
$db   = 'inventarios_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Throwable $e) {
    echo "Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage());
    exit;
}

// Datos del usuario a crear/actualizar
$usuario         = 'juanboris';
$contrasenaPlana = '1234567890';
$nombreCompleto = 'Juan Boris';
$correo        = 'juan.boris@example.com';
$rolNombre     = 'administrador';

try {
    // Obtener id del rol administrador
    $stmtRol = $pdo->prepare('SELECT id FROM roles WHERE nombre = :nombre');
    $stmtRol->execute([':nombre' => $rolNombre]);
    $rol = $stmtRol->fetch();

    if (!$rol) {
        echo "No existe el rol 'administrador' en la tabla roles. Ejecuta primero el script db_schema.sql.";
        exit;
    }

    $rolId = (int)$rol['id'];

    // Verificar si ya existe el usuario
    $stmtExiste = $pdo->prepare('SELECT id FROM usuarios WHERE usuario = :u');
    $stmtExiste->execute([':u' => $usuario]);
    $existe = $stmtExiste->fetch();

    if ($existe) {
        $stmtUpd = $pdo->prepare('UPDATE usuarios
            SET contrasena = :p, nombre_completo = :n, correo = :c, rol_id = :r, activo = 1
            WHERE usuario = :u');
        $stmtUpd->execute([
            ':p' => $contrasenaPlana,
            ':n' => $nombreCompleto,
            ':c' => $correo,
            ':r' => $rolId,
            ':u' => $usuario,
        ]);
        echo "Usuario '" . htmlspecialchars($usuario) . "' ACTUALIZADO correctamente.\n";
    } else {
        $stmtIns = $pdo->prepare('INSERT INTO usuarios (usuario, contrasena, nombre_completo, correo, rol_id, activo)
            VALUES (:u, :p, :n, :c, :r, 1)');
        $stmtIns->execute([
            ':u' => $usuario,
            ':p' => $contrasenaPlana,
            ':n' => $nombreCompleto,
            ':c' => $correo,
            ':r' => $rolId,
        ]);
        echo "Usuario '" . htmlspecialchars($usuario) . "' CREADO correctamente.\n";
    }

    echo "\nAhora puedes iniciar sesión con:\n";
    echo "Usuario: " . htmlspecialchars($usuario) . "<br>";
    echo "Contraseña: " . htmlspecialchars($contrasenaPlana) . "<br><br>";
    echo "IMPORTANTE: Borra el archivo crear_usuario_admin.php cuando ya no lo necesites.";

} catch (Throwable $e) {
    echo "Error al crear/actualizar el usuario: " . htmlspecialchars($e->getMessage());
    exit;
}
