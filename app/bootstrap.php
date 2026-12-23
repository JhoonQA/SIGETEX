<?php
declare(strict_types=1);

$root = dirname(__DIR__);

require_once $root . '/src/Env.php';
require_once $root . '/src/Database.php';
require_once $root . '/src/AuthValidation.php';
require_once $root . '/src/CodeGenerator.php';
require_once __DIR__ . '/Core/functions.php';
require_once __DIR__ . '/Core/Controller.php';

foreach (['User', 'Supply', 'Movement', 'Count', 'Customer', 'Order', 'WorkOrder', 'Notification', 'Indicator', 'Backup'] as $model) {
    require_once __DIR__ . '/Models/' . $model . '.php';
}

foreach (['HomeController', 'AuthController', 'DashboardController', 'InventoryController',
          'MovementController', 'OrderController', 'ProductionController', 'ReportController',
          'UserController', 'ProfileController', 'NotificationController'] as $controller) {
    require_once __DIR__ . '/Controllers/' . $controller . '.php';
}

Env::load($root . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'America/Lima'));
