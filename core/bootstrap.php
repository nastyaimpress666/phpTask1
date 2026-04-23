<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Src\Route;

// Загрузка маршрутов
require_once __DIR__ . '/../routes/web.php';

// Запуск маршрутизации
Route::start();