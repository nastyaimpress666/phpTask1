<?php
namespace Src;

use Error;

class Settings
{
    private array $_settings;

    public function __construct(array $settings = [])
    {
        $this->_settings = $settings;
    }

    public function __get($key)
    {
        if (array_key_exists($key, $this->_settings)) {
            return $this->_settings[$key];
        }
        throw new Error('Accessing a non-existent property');
    }

    public function getRootPath(): string
    {
        return $this->path['root'] ?? '';
    }

    public function getViewsPath(): string
    {
        return $this->path['views'] ?? __DIR__ . '/../../views';
    }

    // ДОБАВИТЬ ЭТОТ МЕТОД
    public function getRoutePath(): string
    {
        return '/' . ($this->path['routes'] ?? 'routes');
    }

    public function getDbSetting(): array
    {
        return $this->db ?? [];
    }

    public function getAuthClassName(): string
    {
        return $this->app['auth'] ?? \Src\Auth\Auth::class;
    }

    public function getIdentityClassName(): string
    {
        return $this->app['identity'] ?? \Model\User::class;
    }

    // ДОБАВИТЬ ЭТОТ МЕТОД (если используется в RouteProvider)
    public function getAppSettings(): array
    {
        return $this->app ?? [];
    }
}