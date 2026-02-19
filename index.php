<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/config/app.php';

// Obtener la URL solicitada
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Rutas públicas (no requieren autenticación)
$publicRoutes = ['', 'landing', 'login', 'logout'];
$currentRoute = $url[0];

// Si es la raíz, mostrar landing page
if (empty($currentRoute)) {
    require __DIR__ . '/app/views/landing.php';
    exit;
}

// Si es login, mostrar página de login
if ($currentRoute === 'login') {
    require_once __DIR__ . '/app/controllers/AuthController.php';
    $authController = new AuthController();
    $authController->login();
    exit;
}

// Si es logout
if ($currentRoute === 'logout') {
    require_once __DIR__ . '/app/controllers/AuthController.php';
    $authController = new AuthController();
    $authController->logout();
    exit;
}

// Verificar autenticación para rutas protegidas
if (!in_array($currentRoute, $publicRoutes) && !isset($_SESSION['user_id'])) {
    header('Location: ' . url('login'));
    exit;
}

// Determinar el controlador y la acción
$controllerName = (isset($url[0]) && !empty($url[0])) ? ucfirst($url[0]) . 'Controller' : 'HomeController';
$action = isset($url[1]) ? $url[1] : 'index';
$id = isset($url[2]) ? $url[2] : null;

// Cargar el controlador
$controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    
    if (method_exists($controller, $action)) {
        $controller->$action($id);
    } else {
        echo "Acción no encontrada: $action";
    }
} else {
    echo "Controlador no encontrado: $controllerName";
}
?>