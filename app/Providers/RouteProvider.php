<?php
namespace Providers;

use Src\Provider\AbstractProvider;
use Src\Route;

class RouteProvider extends AbstractProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->app->bind('route', Route::single()->setPrefix($this->app->settings->getRootPath()));

        $routePath = __DIR__ . '/../..' . $this->app->settings->getRoutePath() . '/web.php';
        if (file_exists($routePath)) {
            require_once $routePath;
        }
    }
}