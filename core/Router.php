<?php

/**
 * Core Router — Query String Mode
 *
 * TIDAK butuh mod_rewrite. Bekerja dengan:
 * http://localhost/sales-order/public/index.php?url=products/create
 *
 * APP_URL di config.php = 'http://localhost/sales-order/public/index.php'
 * Kompatibel: PHP 7.3+
 */
class Router
{
    /** @var array */
    private $routes = [];

    /**
     * @param string $method
     * @param string $path
     * @param string $controller
     * @param string $action
     */
    public function add($method, $path, $controller, $action)
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => trim($path, '/'),
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        // Ambil URL dari query string ?url=...
        $requestPath = isset($_GET['url']) ? trim($_GET['url'], '/') : '';

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $route['path'] === $requestPath) {
                $this->resolve($route['controller'], $route['action']);
                return;
            }
        }

        // Kalau kosong (akses index.php tanpa ?url=), redirect ke login
        if ($requestPath === '') {
            header('Location: ' . APP_URL . '?url=login');
            exit;
        }

        $this->notFound();
    }

    private function resolve($controllerName, $action)
    {
        $controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            $this->notFound();
            return;
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $action)) {
            $this->notFound();
            return;
        }

        $controller->{$action}();
    }

    private function notFound()
    {
        http_response_code(404);
        require_once VIEW_PATH . '/errors/404.php';
        exit;
    }
}
