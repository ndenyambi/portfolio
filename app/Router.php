<?php

class Router
{
    private $routes = [];

    public function add($route, $handler)
    {
        $this->routes[$route] = $handler;
    }

    public function dispatch($uri)
    {
        // Check if route exists
        if (!array_key_exists($uri, $this->routes)) {
            $this->notFound();
            return;
        }

        // Parse handler
        $handler = $this->routes[$uri];
        list($controller, $method) = explode('@', $handler);

        // Instantiate controller and call method
        $controllerFile = __DIR__ . '/controllers/' . $controller . '.php';

        if (!file_exists($controllerFile)) {
            $this->notFound();
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controller)) {
            $this->notFound();
            return;
        }

        $controllerInstance = new $controller();

        if (!method_exists($controllerInstance, $method)) {
            $this->notFound();
            return;
        }

        $controllerInstance->$method();
    }

    private function notFound()
    {
        http_response_code(404);
        require_once __DIR__ . '/views/404.php';
    }
}
