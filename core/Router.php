<?php
/**
 * Simple Router Class
 * Handle routing untuk semua request HTTP
 */

class Router {
    private array $routes = [];
    private string $basePath = '/php-native-noframework';
    
    /**
     * Set base path untuk subdirectory
     */
    public function setBasePath(string $path): void {
        $this->basePath = rtrim($path, '/');
    }
    
    /**
     * Get base path
     */
    public function getBasePath(): string {
        return $this->basePath;
    }
    
    /**
     * Register GET route
     */
    public function get(string $path, mixed $callback): void {
        $this->routes['GET'][$path] = $callback;
    }
    
    /**
     * Register POST route
     */
    public function post(string $path, mixed $callback): void {
        $this->routes['POST'][$path] = $callback;
    }
    
    /**
     * Resolve route dan execute callback
     */
    public function resolve(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Get path and strip base path
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Strip base path if exists
        if (!empty($this->basePath) && strpos($path, $this->basePath) === 0) {
            $path = substr($path, strlen($this->basePath));
        }
        
        // Normalize path
        $path = $path === '/' ? '/' : '/' . trim($path, '/');
        
        // Remove query string from path
        if (($pos = strpos($path, '?')) !== false) {
            $path = substr($path, 0, $pos);
        }
        
        $callback = $this->routes[$method][$path] ?? null;
        
        if ($callback === null) {
            $this->showError(404);
            return;
        }
        
        try {
            if (is_callable($callback)) {
                // Closure/anonymous function
                call_user_func($callback);
            } else {
                // Controller@method format
                $parts = explode('@', $callback);
                $controller = $parts[0];
                $method = $parts[1] ?? 'index';
                
                if (!class_exists($controller)) {
                    throw new Exception("Controller {$controller} not found");
                }
                
                if (!method_exists($controller, $method)) {
                    throw new Exception("Method {$method} not found in {$controller}");
                }
                
                $controllerInstance = new $controller();
                $controllerInstance->$method();
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            $this->showError(500);
        }
    }
    
    /**
     * Show error page
     */
    private function showError(int $code): void {
        http_response_code($code);
        $file = "app/views/errors/{$code}.php";
        
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<h1>Error {$code}</h1>";
        }
        exit;
    }
}
