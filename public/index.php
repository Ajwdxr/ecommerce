<?php

/**
 * Application Entry Point
 * Front Controller Pattern
 */

// Start session
session_start();

// Error reporting based on environment
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once dirname(__DIR__) . '/config/app.php';

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

// Load routes
$routes = require_once dirname(__DIR__) . '/routes/web.php';

// Get request URI
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = '/ecommerce/public';
$path = str_replace($basePath, '', parse_url($requestUri, PHP_URL_PATH));
$path = trim($path, '/');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Find matching route
$controllerName = null;
$actionName = null;

if (isset($routes[$path])) {
    [$controllerName, $actionName] = $routes[$path];
} else {
    // 404 - Route not found
    http_response_code(404);
    require_once APP_PATH . '/Views/errors/404.php';
    exit;
}

// Build controller class name
$controllerClass = 'App\\Controllers\\' . $controllerName;
$controllerFile = APP_PATH . '/Controllers/' . str_replace('\\', '/', $controllerName) . '.php';

// Check if controller file exists
if (!file_exists($controllerFile)) {
    if (APP_DEBUG) {
        die("Controller file not found: $controllerFile");
    }
    http_response_code(500);
    require_once APP_PATH . '/Views/errors/500.php';
    exit;
}

// Load base controller first
require_once APP_PATH . '/Controllers/Controller.php';

// Load controller
require_once $controllerFile;

// Check if class exists
if (!class_exists($controllerClass)) {
    if (APP_DEBUG) {
        die("Controller class not found: $controllerClass");
    }
    http_response_code(500);
    require_once APP_PATH . '/Views/errors/500.php';
    exit;
}

// Create controller instance and call action
try {
    $controller = new $controllerClass();

    if (!method_exists($controller, $actionName)) {
        if (APP_DEBUG) {
            die("Method not found: $controllerClass::$actionName");
        }
        http_response_code(500);
        require_once APP_PATH . '/Views/errors/500.php';
        exit;
    }

    $controller->$actionName();
} catch (Exception $e) {
    if (APP_DEBUG) {
        echo "<h1>Error</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        http_response_code(500);
        require_once APP_PATH . '/Views/errors/500.php';
    }
}
