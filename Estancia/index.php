<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===========================================
// 🏁 ARCHIVO PRINCIPAL (Router General)
// ===========================================

// Iniciar sesión global si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

}

// Rutas base
$basePath        = __DIR__;
$controllersPath = $basePath . '/app/controllers/';
$viewsPath       = $basePath . '/app/views/';
$configPath      = $basePath . '/config/';

// ===========================================
// ⚙️ Conexión a la base de datos (clase Database)
// ===========================================
require_once $configPath . 'database.php';
$db = new Database();
$connection = $db->connect();

// ===========================================
// 🚦 Parámetros de URL
// ===========================================
$controllerName = strtolower($_GET['controller'] ?? '');
$action         = $_GET['action'] ?? '';
$view           = $_GET['view'] ?? 'home';

// ===========================================
// 🧭 Cargar controlador (si se especifica)
// ===========================================
if (!empty($controllerName)) {
    $controllerFile = $controllersPath . ucfirst($controllerName) . 'Controller.php';

    if (file_exists($controllerFile)) {
        require_once $controllerFile;

        $controllerClass = ucfirst($controllerName) . 'Controller';
        $controllerInstance = new $controllerClass($connection);

        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->$action();
        } else {
            echo "Error 404: Acción '$action' no encontrada en el controlador '$controllerName'";
        }
    } else {
        echo "Error 404: Controlador '$controllerName' no encontrado.";
    }
    exit;
}

// ===========================================
// 🖥️ Cargar vista (por defecto o según 'view')
// ===========================================
// 🖥️ Cargar vista (por defecto o según 'view')
switch ($view) {

    case 'gestion_usuarios':
        // Carga controlada del dashboard de usuarios
        require_once $controllersPath . 'UserController.php';
        $controller = new UserController();
        $controller->index(); // Esto obtiene los datos y carga la vista
        break;

    default:
        // Carga las vistas normales (páginas públicas)
        $viewFile = $viewsPath . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "Error 404: Vista '$view' no encontrada.";
        }
        break;
}
