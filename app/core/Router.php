<?php
/**
 * Router Class
 * 
 * Handles routing, middleware, and clean URLs
 */

namespace App\Core;

class Router
{
    private $routes = [];
    private $middleware = [];
    private $notFoundCallback;

    /**
     * Add GET route
     * 
     * @param string $path
     * @param string|callable $handler Controller@method or callback
     * @param array $middleware
     * @return void
     */
    public function get(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    /**
     * Add POST route
     * 
     * @param string $path
     * @param string|callable $handler
     * @param array $middleware
     * @return void
     */
    public function post(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    /**
     * Add PUT route
     * 
     * @param string $path
     * @param string|callable $handler
     * @param array $middleware
     * @return void
     */
    public function put(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    /**
     * Add DELETE route
     * 
     * @param string $path
     * @param string|callable $handler
     * @param array $middleware
     * @return void
     */
    public function delete(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    /**
     * Add route
     * 
     * @param string $method
     * @param string $path
     * @param string|callable $handler
     * @param array $middleware
     * @return void
     */
    private function addRoute(string $method, string $path, $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    /**
     * Set 404 handler
     * 
     * @param callable $callback
     * @return void
     */
    public function notFound(callable $callback): void
    {
        $this->notFoundCallback = $callback;
    }

    /**
     * Dispatch request
     * 
     * @return void
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Handle method spoofing for PUT/DELETE via _method field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        
        $uri = $this->getUri();

        foreach ($this->routes as $route) {
            // Ensure $params is always an array to satisfy type-hint in matchRoute
            $params = [];

            if ($route['method'] === $method && $this->matchRoute($route['path'], $uri, $params)) {
                // Run middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    if (!$middleware->handle()) {
                        return; // Middleware blocked the request
                    }
                }

                // Execute handler
                $this->executeHandler($route['handler'], $params);
                return;
            }
        }

        // No route found
        if ($this->notFoundCallback) {
            call_user_func($this->notFoundCallback);
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }

    /**
     * Match route pattern with URI
     * 
     * @param string $pattern
     * @param string $uri
     * @param array $params
     * @return bool
     */
    private function matchRoute(string $pattern, string $uri, array &$params = []): bool
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            $params = $matches;
            return true;
        }

        return false;
    }

    /**
     * Execute route handler
     * 
     * @param string|callable $handler
     * @param array $params
     * @return void
     */
    private function executeHandler($handler, array $params = []): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
        } elseif (is_string($handler) && strpos($handler, '@') !== false) {
            [$controller, $method] = explode('@', $handler);
            $controllerClass = "App\\Controllers\\{$controller}";
            
            if (class_exists($controllerClass)) {
                $controllerInstance = new $controllerClass();
                if (method_exists($controllerInstance, $method)) {
                    call_user_func_array([$controllerInstance, $method], $params);
                }
            }
        }
    }

    /**
     * Get current URI
     * 
     * @return string
     */
    private function getUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove base path if in subdirectory
        $basePath = '/5million/realEstate%20adimin%20portal/public';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        return $uri ?: '/';
    }
}

