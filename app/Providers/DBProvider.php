<?php
namespace Providers;

use Src\Provider\AbstractProvider;
use Illuminate\Container\Container;
use Illuminate\Events\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

class DBProvider extends AbstractProvider
{
    private Capsule $dbManager;

    public function register(): void
    {
        $this->dbManager = new Capsule();
    }

    public function boot(): void
    {
        $dbSettings = $this->app->settings->getDbSetting();
        if (!empty($dbSettings)) {
            $this->dbManager->addConnection($dbSettings);
            $this->dbManager->setEventDispatcher(new Dispatcher(new Container));
            $this->dbManager->setAsGlobal();
            $this->dbManager->bootEloquent();
            $this->app->bind('db', $this->dbManager);
        }
    }
}