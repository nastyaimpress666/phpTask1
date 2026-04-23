<?php

namespace Src;

class Middleware
{
    /**
     * Добавляет middleware к маршруту
     */
    public static function addMiddlewareToRoute($route, $middlewareName)
    {
        if (!isset($route->middlewares)) {
            $route->middlewares = [];
        }
        
        $route->middlewares[] = $middlewareName;
    }
    
    /**
     * Проверка middleware перед выполнением маршрута
     */
    public static function check($middlewareName)
    {
        switch ($middlewareName) {
            case 'auth':
                return self::checkAuth();
            default:
                return true;
        }
    }
    
    /**
     * Проверка авторизации
     */
    private static function checkAuth()
    {
        session_start();
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit();
        }
        
        return true;
    }
}