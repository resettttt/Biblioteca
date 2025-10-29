<?php
session_start();

// Load configuration
require_once 'config/database.php';
require_once 'controllers/Controller.php';
require_once 'controllers/LibroController.php';
require_once 'controllers/AutorController.php';

// Create database connection
try {
    $db = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8",
        $config['username'],
        $config['password']
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Get controller and action from URL
$controller = isset($_GET['controller']) ? strtolower($_GET['controller']) : 'libro';
$action = isset($_GET['action']) ? strtolower($_GET['action']) : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Initialize the appropriate controller
try {
    switch ($controller) {
        case 'libro':
            $controller = new LibroController($db);
            break;
        case 'autor':
            $controller = new AutorController($db);
            break;
        default:
            throw new Exception("Controlador no válido");
    }

    // Call the action
    if (method_exists($controller, $action)) {
        if ($id !== null) {
            $controller->$action($id);
        } else {
            $controller->$action();
        }
    } else {
        throw new Exception("Acción no válida");
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}