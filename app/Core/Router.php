<?php
namespace App\Core;

class Router
{
    protected $routes = [];

    public function get($path, $handler)
    {
        $this->add('GET', $path, $handler);
    }

    public function post($path, $handler)
    {
        $this->add('POST', $path, $handler);
    }

    protected function add($method, $path, $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function dispatch($method, $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
        if ($basePath !== '' && $basePath !== '.' && $basePath !== '/') {
            if (strpos($path, $basePath) === 0) {
                $path = substr($path, strlen($basePath));
            }
        }
        if ($path === '') {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                return $this->runHandler($route['handler']);
            }
        }
        http_response_code(404);
        include __DIR__ . '/../Views/errors/404.php';
    }

    protected function runHandler($handler)
    {
        if (is_callable($handler)) return call_user_func($handler);
        if (is_string($handler) && strpos($handler, '@') !== false) {
            [$class, $method] = explode('@', $handler);
            if (class_exists($class)) {
                $obj = new $class();
                return call_user_func([$obj, $method]);
            }
        }
        throw new \Exception('Invalid route handler');
    }
}
