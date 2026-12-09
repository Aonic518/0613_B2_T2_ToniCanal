<?php
/** Router senzill amb suport per a rutes dinàmiques i basePath automàtic. */
class Router
{
    private array $routes = [];
    private string $basePath;

    public function __construct()
    {
        $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $this->basePath = ($directory === '/' || $directory === '.') ? '' : rtrim($directory, '/');
    }

    public static function url(string $path = '/'): string
    {
        $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $basePath = ($directory === '/' || $directory === '.') ? '' : rtrim($directory, '/');
        return $basePath . '/' . ltrim($path, '/');
    }

    public function get(string $path, callable $action): void
    {
        $this->add('GET', $path, $action);
    }

    public function post(string $path, callable $action): void
    {
        $this->add('POST', $path, $action);
    }

    private function add(string $method, string $path, callable $action): void
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'action' => $action];
    }

    /** Busca la ruta corresponent i executa la seva acció. */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if ($this->basePath !== '' && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }
        $uri = '/' . trim($uri, '/');
        if ($uri === '//') $uri = '/';

        // Les rutes fixes s'han registrat abans que les rutes amb paràmetres.
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $pattern = preg_replace('/\\\{([a-zA-Z][a-zA-Z0-9_]*)\\\}/', '([^/]+)', preg_quote($route['path'], '#'));
            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                array_shift($matches);
                call_user_func_array($route['action'], $matches);
                return;
            }
        }
        http_response_code(404);
        require __DIR__ . '/views/home/404.php';
    }
}
