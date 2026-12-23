<?php
declare(strict_types=1);

/**
 * SIGETEX – Sistema Integral de Gestión para Talleres Textiles
 * Controlador frontal: todas las solicitudes ingresan por este archivo.
 */

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
session_start();

require dirname(__DIR__) . '/app/bootstrap.php';

$routes = [
    // público
    'home' => [HomeController::class, 'index'],
    'login' => [AuthController::class, 'login'],
    'logout' => [AuthController::class, 'logout'],
    'dashboard' => [DashboardController::class, 'index'],
    // inventario
    'inventory' => [InventoryController::class, 'index'],
    'inventory_create' => [InventoryController::class, 'create'],
    'inventory_edit' => [InventoryController::class, 'edit'],
    'inventory_save' => [InventoryController::class, 'save'],
    'inventory_toggle' => [InventoryController::class, 'toggle'],
    'inventory_label' => [InventoryController::class, 'label'],
    'inventory_labels' => [InventoryController::class, 'labels'],
    'conteo' => [InventoryController::class, 'conteo'],
    'conteo_save' => [InventoryController::class, 'conteo_save'],
    // movimientos
    'movements' => [MovementController::class, 'index'],
    'movement_create' => [MovementController::class, 'create'],
    'movement_save' => [MovementController::class, 'save'],
    // pedidos y clientes
    'orders' => [OrderController::class, 'index'],
    'order_create' => [OrderController::class, 'create'],
    'order_show' => [OrderController::class, 'show'],
    'order_save' => [OrderController::class, 'save'],
    'order_status' => [OrderController::class, 'status'],
    'customers' => [OrderController::class, 'customers'],
    'customer_save' => [OrderController::class, 'customer_save'],
    'customer_toggle' => [OrderController::class, 'customer_toggle'],
    // producción
    'production' => [ProductionController::class, 'index'],
    'production_create' => [ProductionController::class, 'create'],
    'production_assign' => [ProductionController::class, 'assign'],
    'production_advance' => [ProductionController::class, 'advance'],
    'times' => [ProductionController::class, 'times'],
    'times_save' => [ProductionController::class, 'times_save'],
    // reportes y respaldos
    'reports' => [ReportController::class, 'index'],
    'reports_export' => [ReportController::class, 'export'],
    'backup_create' => [ReportController::class, 'backup'],
    'backup_download' => [ReportController::class, 'backup_download'],
    // administración
    'users' => [UserController::class, 'index'],
    'user_create' => [UserController::class, 'create'],
    'user_edit' => [UserController::class, 'edit'],
    'user_save' => [UserController::class, 'save'],
    'user_toggle' => [UserController::class, 'toggle'],
    // cuenta
    'profile' => [ProfileController::class, 'index'],
    'profile_save' => [ProfileController::class, 'save'],
    'password_save' => [ProfileController::class, 'password'],
    'notifications' => [NotificationController::class, 'index'],
    'notification_read' => [NotificationController::class, 'read'],
    'notifications_read_all' => [NotificationController::class, 'read_all'],
];

$route = (string)($_GET['r'] ?? 'home');
$layout = current_user() ? 'app' : 'public';

try {
    if (!isset($routes[$route])) {
        http_response_code(404);
        render('errors/error', [
            'pageTitle' => 'Página no encontrada',
            'message' => 'La dirección solicitada no corresponde a una sección disponible del sistema.',
        ], $layout);
        exit;
    }

    [$controllerClass, $method] = $routes[$route];
    $controller = new $controllerClass();
    $controller->{$method}();
} catch (Throwable $exception) {
    error_log('SIGETEX: ' . $exception->getMessage() . ' en ' . $exception->getFile() . ':' . $exception->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    render('errors/error', [
        'pageTitle' => 'No fue posible completar la solicitud',
        'message' => Env::bool('APP_DEBUG')
            ? $exception->getMessage()
            : 'Ocurrió un inconveniente al procesar la solicitud. Verifique la conexión con la base de datos y la configuración del sistema.',
    ], $layout);
}
