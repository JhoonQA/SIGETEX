<?php
declare(strict_types=1);

function app_root(): string
{
    return dirname(__DIR__, 2);
}

function db_conn(): PDO
{
    static $pdo = null;
    if (!$pdo instanceof PDO) {
        $pdo = Database::connect();
    }
    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function route(string $name, array $params = []): string
{
    $query = ['r' => $name] + $params;
    return 'index.php?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

function redirect(string $name, array $params = []): never
{
    header('Location: ' . route($name, $params));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function consume_flash(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return is_array($items) ? $items : [];
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = (string)($_POST['_csrf'] ?? '');
    if ($submitted === '' || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        render('errors/error', [
            'pageTitle' => 'Solicitud caducada',
            'message' => 'La solicitud caducó o no pudo validarse. Actualice la página e inténtelo de nuevo.',
        ], 'app');
        exit;
    }
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('warning', 'Inicie sesión para continuar.');
        redirect('login');
    }
    return $user;
}

function require_role(string ...$roles): array
{
    $user = require_login();
    if (!in_array((string)($user['rol'] ?? ''), $roles, true)) {
        http_response_code(403);
        render('errors/error', [
            'pageTitle' => 'Acceso restringido',
            'message' => 'Su cuenta no tiene permisos para acceder a esta sección.',
        ], 'app');
        exit;
    }
    return $user;
}

function profile_name(): string
{
    $user = current_user();
    if (!$user) {
        return 'Visitante';
    }
    $name = trim((string)($user['nombre_mostrar'] ?? ''));
    return $name !== '' ? $name : (string)($user['correo'] ?? 'Usuario');
}

function current_role(): string
{
    return (string)(current_user()['rol'] ?? '');
}

function is_admin(): bool
{
    return current_role() === 'administrador';
}

function is_seller(): bool
{
    return current_role() === 'vendedor';
}

function is_warehouse(): bool
{
    return current_role() === 'almacen';
}

function is_operator(): bool
{
    return current_role() === 'operario';
}

function can_manage_inventory(): bool
{
    return in_array(current_role(), ['administrador', 'almacen'], true);
}

function can_manage_orders(): bool
{
    return in_array(current_role(), ['administrador', 'vendedor'], true);
}

function can_manage_production(): bool
{
    return in_array(current_role(), ['administrador', 'operario'], true);
}

function can_view_reports(): bool
{
    return in_array(current_role(), ['administrador', 'vendedor', 'almacen'], true);
}

function audit_event(?int $userId, string $action, string $entity, ?int $entityId = null, array $detail = []): void
{
    try {
        $stmt = db_conn()->prepare('INSERT INTO historial_auditoria (id_usuario, accion, entidad, entidad_id, detalle, ip_origen) VALUES (:uid, :accion, :entidad, :eid, :detalle, :ip)');
        $stmt->execute([
            'uid' => $userId,
            'accion' => $action,
            'entidad' => $entity,
            'eid' => $entityId,
            'detalle' => $detail ? json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'ip' => filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP) ? $_SERVER['REMOTE_ADDR'] : null,
        ]);
    } catch (Throwable $ignored) {
        error_log('SIGETEX: no se pudo registrar el evento de auditoría.');
    }
}

function notify_user(int $userId, string $type, string $message, ?string $entityType = null, ?int $entityId = null): void
{
    try {
        $stmt = db_conn()->prepare('INSERT INTO notificaciones (id_usuario, tipo, mensaje, entidad_tipo, entidad_id) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $type, mb_substr($message, 0, 500), $entityType, $entityId]);
    } catch (Throwable $ignored) {
        error_log('SIGETEX: no se pudo registrar la notificación.');
    }
}

function render(string $view, array $data = [], string $layout = 'app'): void
{
    $viewPath = app_root() . '/app/Views/' . $view . '.php';
    $layoutPath = app_root() . '/app/Views/layouts/' . $layout . '.php';
    if (!is_file($viewPath) || !is_file($layoutPath)) {
        throw new RuntimeException('No se encontró la vista solicitada: ' . $view);
    }
    extract($data, EXTR_SKIP);
    $pageTitle = $pageTitle ?? 'SIGETEX';
    ob_start();
    require $viewPath;
    $content = (string)ob_get_clean();
    require $layoutPath;
}

function format_date(?string $value): string
{
    if (!$value) {
        return '—';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('d/m/Y', $timestamp) : '—';
}

function format_datetime(?string $value): string
{
    if (!$value) {
        return '—';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '—';
}

function format_time(?string $value): string
{
    if (!$value) {
        return '—';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('H:i', $timestamp) : '—';
}

function money(float|int|string|null $value): string
{
    return 'S/ ' . number_format((float)$value, 2, '.', ',');
}

function quantity(float|int|string|null $value, string $unit = ''): string
{
    $number = (float)$value;
    $text = fmod($number, 1.0) === 0.0
        ? number_format($number, 0, '.', ',')
        : number_format($number, 2, '.', ',');
    return trim($text . ' ' . $unit);
}

function initials(string $names, string $surnames = ''): string
{
    $first = mb_substr(trim($names), 0, 1);
    $second = mb_substr(trim($surnames), 0, 1);
    return mb_strtoupper($first . $second ?: $first);
}

function status_label(string $status): string
{
    $labels = [
        'activo' => 'Activo', 'inactivo' => 'Inactivo', 'bloqueado' => 'Bloqueado',
        'pendiente' => 'Pendiente', 'en_produccion' => 'En producción', 'listo' => 'Listo',
        'entregado' => 'Entregado', 'anulado' => 'Anulado',
        'en_proceso' => 'En proceso', 'control_calidad' => 'Control de calidad',
        'conforme' => 'Conforme', 'reproceso' => 'Reproceso', 'terminada' => 'Terminada',
        'entrada' => 'Entrada', 'salida' => 'Salida', 'ajuste' => 'Ajuste',
        'administrador' => 'Administrador', 'vendedor' => 'Vendedor',
        'almacen' => 'Almacén', 'operario' => 'Operario',
        'corte' => 'Corte', 'confeccion' => 'Confección', 'acabado' => 'Acabado',
        'normal' => 'Normal', 'bajo' => 'Bajo', 'critico' => 'Crítico',
    ];
    return $labels[$status] ?? ucfirst(str_replace('_', ' ', $status));
}

function status_class(string $status): string
{
    return match ($status) {
        'activo', 'listo', 'entregado', 'conforme', 'terminada', 'entrada', 'normal' => 'status-success',
        'pendiente', 'en_produccion', 'en_proceso', 'control_calidad', 'reproceso', 'salida', 'bajo' => 'status-warning',
        'anulado', 'bloqueado', 'critico', 'inactivo' => 'status-danger',
        'ajuste' => 'status-info',
        default => 'status-neutral',
    };
}

/**
 * Clasifica el stock de un insumo frente a su mínimo.
 * @return array{label: string, class: string}
 */
function stock_status(float $stock, float $minimum): array
{
    if ($stock <= 0) {
        return ['label' => 'Agotado', 'class' => 'status-danger'];
    }
    if ($minimum > 0 && $stock <= $minimum * 0.5) {
        return ['label' => 'Crítico', 'class' => 'status-danger'];
    }
    if ($stock < $minimum) {
        return ['label' => 'Bajo', 'class' => 'status-warning'];
    }
    return ['label' => 'Normal', 'class' => 'status-success'];
}

function role_label(string $role): string
{
    return status_label($role);
}

function month_label(int $month): string
{
    $months = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio',
               'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return $months[$month] ?? '';
}

function days_between(?string $from, ?string $to): ?int
{
    if (!$from) {
        return null;
    }
    $start = strtotime($from);
    $end = $to ? strtotime($to) : time();
    if ($start === false || $end === false) {
        return null;
    }
    return (int)floor(($end - $start) / 86400);
}

/**
 * Envía una descarga CSV (con BOM para que Excel reconozca UTF-8).
 */
function export_csv(string $filename, array $headers, array $rows): never
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: no-store');
    $out = fopen('php://output', 'w');
    if ($out === false) {
        exit;
    }
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $headers, ';');
    foreach ($rows as $row) {
        fputcsv($out, array_map(static fn($v) => is_float($v) ? number_format($v, 2, '.', '') : $v, $row), ';');
    }
    fclose($out);
    exit;
}

function text_excerpt(?string $text, int $length = 120): string
{
    $clean = trim(preg_replace('/\s+/', ' ', (string)$text) ?? '');
    return mb_strlen($clean) <= $length ? $clean : rtrim(mb_substr($clean, 0, $length - 1)) . '…';
}
