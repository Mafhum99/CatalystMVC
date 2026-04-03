<?php
/**
 * Catalyst - PHP Native MVC Framework
 * Entry Point
 */

// Start session
session_start();

// Error handling (production: display_errors = false)
error_reporting(E_ALL);
ini_set('display_errors', true);

// Custom error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    http_response_code(500);
    include 'app/views/errors/500.php';
    exit;
});

// Custom exception handler
set_exception_handler(function($exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    include 'app/views/errors/500.php';
    exit;
});

// Autoload core files
require_once 'config/Database.php';
require_once 'core/Router.php';
require_once 'core/functions.php';

// Set base path untuk subdirectory
// Ubah sesuai nama folder project kamu
setBasePath('/CatalystMVC');

// Autoload controllers & models
spl_autoload_register(function (string $class): void {
    $paths = [
        'app/controllers/',
        'app/models/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Initialize Router
$router = new Router();

// Set base path untuk router
$router->setBasePath(basePath());

// ==================== ROUTES ====================

// Public Pages
$router->get('/', 'PageController@home');
$router->get('/about', 'PageController@about');
$router->get('/manual', 'PageController@manual');

// Authentication
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Admin Pages
$router->get('/admin/dashboard', 'AdminController@dashboard');
$router->get('/admin/users', 'AdminController@users');

// ==================== RESOLVE ROUTE ====================

$router->resolve();
