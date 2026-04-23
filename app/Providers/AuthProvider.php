<?php
namespace Providers;

use Src\Provider\AbstractProvider;

class AuthProvider extends AbstractProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $authClass = $this->app->settings->getAuthClassName();
        $identityClass = $this->app->settings->getIdentityClassName();

        if ($authClass && $identityClass && class_exists($authClass) && class_exists($identityClass)) {
            $authClass::init(new $identityClass);
            $this->app->bind('auth', new $authClass);
        }
    }
}