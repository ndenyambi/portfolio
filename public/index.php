<?php

session_start();

// Security Headers
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: no-referrer");

// Autoloader
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Get the requested URI and clean it
$request = $_SERVER['REQUEST_URI'];
$request = strtok($request, '?'); // Remove query string
$request = rtrim($request, '/'); // Remove trailing slash
$request = $request ?: '/'; // Default to home

// Initialize Router
$router = new Router();

// Define Routes
$router->add('/', 'HomeController@index');
$router->add('/about', 'AboutController@index');
$router->add('/resume', 'ResumeController@index');
$router->add('/services', 'ServicesController@index');
$router->add('/contact', 'ContactController@index');
$router->add('/api/contact', 'ContactController@submit');

// Dispatch the route
$router->dispatch($request);
