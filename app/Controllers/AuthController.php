<?php

namespace App\Controllers;

use PDO;

class AuthController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function loginForm(): void
    {
        $error = $_GET['error'] ?? null;
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function loginPost(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $stmt = $this->db->prepare(
            'SELECT u.*, r.nombre AS rol_nombre
             FROM usuarios u
             JOIN roles r ON r.id = u.rol_id
             WHERE u.usuario = :u AND u.activo = 1'
        );
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        // Validar credenciales (contraseña en texto plano en BD)
        if (!$user || $password !== $user['contrasena']) {
            $error = 'Usuario o contraseña inválidos';
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }

        $_SESSION['usuario'] = [
            'id'       => $user['id'],
            'usuario'  => $user['usuario'],
            'rol'      => $user['rol_nombre'],
        ];

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim(dirname($scriptName), '/');
        header('Location: ' . $baseDir . '/productos');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $baseDir = rtrim(dirname($scriptName), '/');
        header('Location: ' . $baseDir . '/login');
        exit;
    }
}
