<?php
/**
 * LoteIron Front Controller
 */

// Start session
session_start();

// Load autoloader
require_once __DIR__ . '/../app/Core/Autoloader.php';

Autoloader::register();
Autoloader::addNamespace('App', __DIR__ . '/../app');

// Load helpers
require_once __DIR__ . '/../app/Core/helpers.php';

// Check if installed
if (!file_exists(__DIR__ . '/../config.php')) {
    header('Location: /install/install.php');
    exit;
}

// Error handling
$config = require __DIR__ . '/../config.php';

if ($config['app']['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set($config['app']['timezone']);

// Initialize router
$router = new App\Core\Router();

// Load routes
require_once __DIR__ . '/../routes.php';

// Dispatch request
try {
    $router->dispatch();
} catch (Exception $e) {
    if ($config['app']['debug']) {
        die($e->getMessage());
    }

    http_response_code(500);
    echo '<h1>500 Internal Server Error</h1>';
    error_log($e->getMessage());
}
