<?php

use App\Core\Database;
use App\Controllers\ProductController;
use App\Controllers\InventoryController;
use App\Controllers\AuthController;

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

session_start();

// Session security improvements
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Set session timeout (30 minutes)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header('Location: ' . $baseDir . '/login?timeout=1');
    exit;
}
$_SESSION['last_activity'] = time();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalizar URI quitando el prefijo de la carpeta donde vive index.php
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$baseDir = rtrim(dirname($scriptName), '/');
if ($baseDir !== '' && strpos($uri, $baseDir) === 0) {
    $uri = substr($uri, strlen($baseDir));
}

$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/productos';
}

$db = Database::getConnection();

function requireAuth(?string $rol = null): void
{
    global $baseDir;

    if (empty($_SESSION['usuario'])) {
        header('Location: ' . $baseDir . '/login');
        exit;
    }

    if ($rol && ($_SESSION['usuario']['rol'] ?? null) !== $rol) {
        http_response_code(403);
        echo 'Acceso denegado';
        exit;
    }
}

switch ($uri) {
    case '/login':
        $controller = new AuthController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->loginPost();
        } else {
            $controller->loginForm();
        }
        break;

    case '/logout':
        $controller = new AuthController($db);
        $controller->logout();
        break;

    case '/productos':
        requireAuth();
        $controller = new ProductController($db);
        $controller->index();
        break;

    case '/productos/crear':
        requireAuth('administrador');
        $controller = new ProductController($db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            $controller->create();
        }
        break;

    default:
        if (preg_match('#^/productos/editar/(\d+)$#', $uri, $m)) {
            requireAuth('administrador');
            $controller = new ProductController($db);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->update((int)$m[1]);
            } else {
                $controller->edit((int)$m[1]);
            }
            break;
        }
        if (preg_match('#^/productos/eliminar/(\d+)$#', $uri, $m)) {
            requireAuth('administrador');
            $controller = new ProductController($db);
            $controller->delete((int)$m[1]);
            break;
        }
        if ($uri === '/movimientos') {
            requireAuth();
            $controller = new InventoryController($db);
            $controller->index();
            break;
        }
        if ($uri === '/movimientos/crear') {
            requireAuth();
            $controller = new InventoryController($db);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->store();
            } else {
                $controller->create();
            }
            break;
        }

        http_response_code(404);
        echo 'Ruta no encontrada';
}
