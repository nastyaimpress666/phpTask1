<?php

namespace Src;

class Route
{
    private static $routes = [];
    
    /**
     * Добавление маршрута
     */
    public static function add($methods, $uri, $action)
    {
        self::$routes[] = [
            'methods' => (array) $methods,
            'uri' => $uri,
            'action' => $action,
            'middlewares' => []
        ];
        
        return new self();
    }
    
    /**
     * Добавление middleware
     */
    public function middleware($name, $params = null)
    {
        $lastKey = array_key_last(self::$routes);
        self::$routes[$lastKey]['middlewares'][] = [
            'name' => $name,
            'params' => $params
        ];
        return $this;
    }
    
    /**
     * Запуск маршрутизации
     */
    public static function start()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Удаляем базовый путь
        $basePath = '/PHP-praktika-1-master/public';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        if ($uri === '') {
            $uri = '/';
        }
        
        // Ищем маршрут
        foreach (self::$routes as $route) {
            if (!in_array($method, $route['methods'])) {
                continue;
            }
            
            $pattern = self::convertUriToPattern($route['uri']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                
                // Проверка middleware
                if (!self::checkMiddlewares($route['middlewares'])) {
                    return false;
                }
                
                // Запуск контроллера
                return self::runController($route['action'], $matches);
            }
        }
        
        // 404
        http_response_code(404);
        echo "404 - Page not found";
        return false;
    }
    
    private static function convertUriToPattern($uri)
    {
        $pattern = preg_replace('/\{([a-z]+)\}/', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }
    
    private static function checkMiddlewares($middlewares)
    {
        foreach ($middlewares as $middleware) {
            if ($middleware['name'] === 'auth') {
                session_start();
                if (!isset($_SESSION['user_id'])) {
                    header('Location: /login');
                    exit();
                }
            }
            
            if ($middleware['name'] === 'role') {
                $requiredRoles = explode('|', $middleware['params']);
                $userRole = $_SESSION['role'] ?? 'reader';
                if (!in_array($userRole, $requiredRoles)) {
                    header('Location: /403');
                    exit();
                }
            }
        }
        return true;
    }
    
    private static function runController($action, $params)
    {
        $controller = new $action[0];
        return call_user_func_array([$controller, $action[1]], $params);
    }
}