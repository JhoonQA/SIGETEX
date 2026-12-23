<?php
declare(strict_types=1);

/**
 * Prueba de humo de SIGETEX.
 * Uso: php tests/pruebas_smoke.php [http://127.0.0.1:8000]
 *
 * Recorre las páginas principales con cada rol, comprueba permisos,
 * la exportación CSV y la integridad de los datos de demostración.
 */

final class TestHttp
{
    private string $base;
    private array $cookies = [];
    public int $status = 0;
    public array $headers = [];
    public string $body = '';

    public function __construct(string $base)
    {
        $this->base = rtrim($base, '/');
    }

    public function get(string $path): string
    {
        return $this->request('GET', $path);
    }

    public function post(string $path, array $data): string
    {
        return $this->request('POST', $path, $data);
    }

    public function csrf(string $html): string
    {
        return preg_match('/name="_csrf" value="([^"]+)"/', $html, $match) ? $match[1] : '';
    }

    public function login(string $email, string $password): bool
    {
        $form = $this->get('index.php?r=login');
        $token = $this->csrf($form);
        if ($token === '') {
            return false;
        }
        $this->post('index.php?r=login', ['_csrf' => $token, 'correo' => $email, 'contrasena' => $password]);
        return $this->status === 302 && str_contains($this->header('Location'), 'r=dashboard');
    }

    public function header(string $name): string
    {
        foreach ($this->headers as $header) {
            if (stripos($header, $name . ':') === 0) {
                return trim(substr($header, strlen($name) + 1));
            }
        }
        return '';
    }

    private function request(string $method, string $path, ?array $data = null): string
    {
        $url = str_starts_with($path, 'http') ? $path : $this->base . '/' . ltrim($path, '/');
        $headers = "Accept: text/html,application/xhtml+xml,text/csv\r\nConnection: close\r\nUser-Agent: SIGETEX-Smoke-Test/1.0\r\n";
        if ($this->cookies !== []) {
            $pairs = [];
            foreach ($this->cookies as $name => $value) {
                $pairs[] = $name . '=' . $value;
            }
            $headers .= 'Cookie: ' . implode('; ', $pairs) . "\r\n";
        }
        $options = ['http' => [
            'method' => $method,
            'header' => $headers,
            'ignore_errors' => true,
            'follow_location' => 0,
            'max_redirects' => 0,
            'timeout' => 15,
        ]];
        if ($data !== null) {
            $options['http']['header'] .= "Content-Type: application/x-www-form-urlencoded\r\n";
            $options['http']['content'] = http_build_query($data, '', '&', PHP_QUERY_RFC3986);
        }
        $body = @file_get_contents($url, false, stream_context_create($options));
        $this->body = $body === false ? '' : $body;
        $this->headers = $http_response_header ?? [];
        $this->status = 0;
        foreach ($this->headers as $header) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $match)) {
                $this->status = (int)$match[1];
            }
            if (stripos($header, 'Set-Cookie:') === 0) {
                $pair = explode(';', trim(substr($header, 11)), 2)[0];
                if (str_contains($pair, '=')) {
                    [$name, $value] = explode('=', $pair, 2);
                    $this->cookies[trim($name)] = trim($value);
                }
            }
        }
        return $this->body;
    }
}

function env_value(string $key, string $default = ''): string
{
    static $values = null;
    if ($values === null) {
        $values = [];
        $path = dirname(__DIR__) . '/.env';
        if (is_file($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$name, $value] = explode('=', $line, 2);
                $values[trim($name)] = trim(trim($value), "\"'");
            }
        }
    }
    return $values[$key] ?? $default;
}

$base = $argv[1] ?? (getenv('APP_URL') ?: 'http://127.0.0.1:8000');
$base = rtrim($base, '/');
$total = 0;
$passed = 0;
$failed = 0;
$failures = [];

function check(string $name, bool $condition, string $detail = ''): void
{
    global $total, $passed, $failed, $failures;
    $total++;
    if ($condition) {
        $passed++;
        echo "[OK]    {$name}\n";
        return;
    }
    $failed++;
    $failures[] = $name . ($detail !== '' ? ' — ' . $detail : '');
    echo "[FALLA] {$name}" . ($detail !== '' ? ' — ' . $detail : '') . "\n";
}

echo "SIGETEX · prueba de humo\n";
echo "Servidor: {$base}\n";
echo str_repeat('-', 78) . "\n";

$public = new TestHttp($base);
$home = $public->get('index.php?r=home');
check('Inicio público responde 200', $public->status === 200, 'HTTP ' . $public->status);
check('Inicio contiene la marca SIGETEX', str_contains($home, 'SIGETEX'));
$public->get('index.php?r=login');
check('Formulario de acceso responde 200', $public->status === 200, 'HTTP ' . $public->status);
$public->get('index.php?r=no_existe');
check('Ruta inexistente devuelve 404', $public->status === 404, 'HTTP ' . $public->status);

$admin = new TestHttp($base);
check('Inicio de sesión del administrador', $admin->login('admin@sigetex.test', 'Sigetex2026!'));
$dashboard = $admin->get('index.php?r=dashboard');
check('Panel de control responde 200', $admin->status === 200, 'HTTP ' . $admin->status);
check('Panel muestra el resumen del taller', str_contains($dashboard, 'Resumen del taller'));

foreach ([
    'inventory' => 'Existencias registradas',
    'inventory_create' => 'Nuevo insumo',
    'conteo' => 'Conteo físico del almacén',
    'movements' => 'Historial de movimientos',
    'movement_create' => 'Registrar movimiento',
    'orders' => 'Listado de pedidos',
    'order_create' => 'Nuevo pedido',
    'order_show&id=7' => 'Pedido P-0007',
    'customers' => 'Clientes registrados',
    'production' => 'Tablero de órdenes de trabajo',
    'times' => 'Tiempos registrados',
    'reports' => 'Tabla comparativa de indicadores',
    'users' => 'Cuentas registradas',
    'user_create' => 'Nuevo usuario',
    'notifications' => 'Notificaciones',
    'profile' => 'Datos personales',
] as $route => $expected) {
    $page = $admin->get('index.php?r=' . $route);
    check('Página ' . $route . ' responde 200', $admin->status === 200, 'HTTP ' . $admin->status);
    check('Página ' . $route . ' contiene "' . $expected . '"', str_contains($page, $expected));
}

$label = $admin->get('index.php?r=inventory_label&id=1');
check('Etiqueta QR del insumo responde 200', $admin->status === 200, 'HTTP ' . $admin->status);
check('Etiqueta contiene el código del insumo', str_contains($label, 'INS-001'));

$csv = $admin->get('index.php?r=reports_export&tipo=inventario');
check('Exportación CSV responde 200', $admin->status === 200, 'HTTP ' . $admin->status);
check('CSV contiene cabecera', str_starts_with($csv, "\xEF\xBB\xBFCódigo;Insumo"));

$noToken = $admin->post('index.php?r=user_save', ['nombres' => 'Sin token']);
check('POST sin CSRF devuelve 419', $noToken !== '' && $admin->status === 419, 'HTTP ' . $admin->status);

$seller = new TestHttp($base);
check('Inicio de sesión del vendedor', $seller->login('vendedor@sigetex.test', 'Sigetex2026!'));
$seller->get('index.php?r=orders');
check('Vendedor accede a pedidos', $seller->status === 200, 'HTTP ' . $seller->status);
foreach (['production', 'users', 'movements', 'conteo'] as $route) {
    $seller->get('index.php?r=' . $route);
    check('Vendedor recibe 403 en ' . $route, $seller->status === 403, 'HTTP ' . $seller->status);
}

$warehouse = new TestHttp($base);
check('Inicio de sesión del almacén', $warehouse->login('almacen@sigetex.test', 'Sigetex2026!'));
$warehouse->get('index.php?r=movements');
check('Almacén accede a movimientos', $warehouse->status === 200, 'HTTP ' . $warehouse->status);
$warehouse->get('index.php?r=conteo');
check('Almacén accede al conteo', $warehouse->status === 200, 'HTTP ' . $warehouse->status);
$warehouse->get('index.php?r=users');
check('Almacén recibe 403 en usuarios', $warehouse->status === 403, 'HTTP ' . $warehouse->status);

$operator = new TestHttp($base);
check('Inicio de sesión del operario', $operator->login('operario1@sigetex.test', 'Sigetex2026!'));
$operator->get('index.php?r=production');
check('Operario accede a producción', $operator->status === 200, 'HTTP ' . $operator->status);
foreach (['users', 'movements', 'reports'] as $route) {
    $operator->get('index.php?r=' . $route);
    check('Operario recibe 403 en ' . $route, $operator->status === 403, 'HTTP ' . $operator->status);
}

try {
    $dsn = 'mysql:host=' . env_value('DB_HOST', '127.0.0.1')
        . ';port=' . env_value('DB_PORT', '3306')
        . ';dbname=' . env_value('DB_NAME', 'sigetex')
        . ';charset=' . env_value('DB_CHARSET', 'utf8mb4');
    $pdo = new PDO($dsn, env_value('DB_USER'), env_value('DB_PASSWORD'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $counts = $pdo->query('SELECT
        (SELECT COUNT(*) FROM usuarios) usuarios,
        (SELECT COUNT(*) FROM roles) roles,
        (SELECT COUNT(*) FROM insumos) insumos,
        (SELECT COUNT(*) FROM clientes) clientes,
        (SELECT COUNT(*) FROM pedidos) pedidos')->fetch();
    check('Dataset: 6 usuarios', (int)$counts['usuarios'] === 6, 'Actual: ' . $counts['usuarios']);
    check('Dataset: 4 roles', (int)$counts['roles'] === 4, 'Actual: ' . $counts['roles']);
    check('Dataset: 15 insumos', (int)$counts['insumos'] === 15, 'Actual: ' . $counts['insumos']);
    check('Dataset: 5 clientes', (int)$counts['clientes'] === 5, 'Actual: ' . $counts['clientes']);
    check('Dataset: 8 pedidos', (int)$counts['pedidos'] === 8, 'Actual: ' . $counts['pedidos']);

    $negative = (int)$pdo->query('SELECT COUNT(*) FROM insumos WHERE stock_actual < 0')->fetchColumn();
    check('Sin stock negativo', $negative === 0, 'Insumos: ' . $negative);

    $chain = (int)$pdo->query('SELECT COUNT(*) FROM insumos i
        JOIN (SELECT id_insumo, stock_resultante FROM movimientos_inventario m
              WHERE id_movimiento = (SELECT MAX(id_movimiento) FROM movimientos_inventario WHERE id_insumo = m.id_insumo)) last
        ON last.id_insumo = i.id_insumo
        WHERE ABS(last.stock_resultante - i.stock_actual) > 0.001')->fetchColumn();
    check('El último movimiento coincide con el stock actual', $chain === 0, 'Incoherentes: ' . $chain);

    $totals = (int)$pdo->query('SELECT COUNT(*) FROM pedidos p
        WHERE ABS(p.total - (SELECT COALESCE(SUM(d.subtotal), 0) FROM pedido_detalle d WHERE d.id_pedido = p.id_pedido)) > 0.001')->fetchColumn();
    check('Totales de pedidos coherentes con su detalle', $totals === 0, 'Incoherentes: ' . $totals);

    $overload = $pdo->query('SELECT MAX(porcentaje_carga) FROM vw_carga_operarios')->fetchColumn();
    check('Vista de carga de operarios disponible', $overload !== false);
    $kpis = $pdo->query('SELECT * FROM vw_resumen_indicadores')->fetch();
    check('Vista de resumen de indicadores disponible', is_array($kpis) && array_key_exists('cumplimiento_plazos', $kpis));
} catch (Throwable $exception) {
    check('Conexión de verificación con MySQL', false, $exception->getMessage());
}

echo str_repeat('-', 78) . "\n";
echo "Resultado: {$passed}/{$total} comprobaciones aprobadas.\n";
if ($failed > 0) {
    echo "Fallos:\n";
    foreach ($failures as $failure) {
        echo ' - ' . $failure . "\n";
    }
    exit(1);
}
echo "Todas las comprobaciones pasaron.\n";
exit(0);
