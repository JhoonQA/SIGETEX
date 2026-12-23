<?php
declare(strict_types=1);

/**
 * Controlador base: utilidades comunes para vistas, base de datos y validación.
 */
abstract class Controller
{
    protected function view(string $name, array $data = [], string $layout = 'app'): void
    {
        render($name, $data, $layout);
    }

    protected function db(): PDO
    {
        return db_conn();
    }

    protected function user(): ?array
    {
        return current_user();
    }

    protected function loginRequired(): array
    {
        return require_login();
    }

    protected function roleRequired(string ...$roles): array
    {
        return require_role(...$roles);
    }

    /** Verifica método POST y token CSRF. */
    protected function postOnly(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método no permitido.');
        }
        verify_csrf();
    }

    protected function text(string $key, int $max = 255): string
    {
        $value = trim((string)($_POST[$key] ?? ''));
        return mb_substr($value, 0, $max);
    }

    protected function upper(string $key, int $max = 30): string
    {
        return mb_strtoupper($this->text($key, $max));
    }

    protected function intPost(string $key): int
    {
        return filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
    }

    protected function floatPost(string $key): float
    {
        $value = str_replace(',', '.', trim((string)($_POST[$key] ?? '')));
        return is_numeric($value) ? max(0.0, (float)$value) : 0.0;
    }

    protected function intParam(string $key): int
    {
        return filter_var($_GET[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    }

    protected function textParam(string $key, int $max = 100): string
    {
        return mb_substr(trim((string)($_GET[$key] ?? '')), 0, $max);
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function notFound(string $message = 'El registro solicitado no existe.'): never
    {
        http_response_code(404);
        render('errors/error', ['pageTitle' => 'No encontrado', 'message' => $message],
            $this->user() ? 'app' : 'public');
        exit;
    }
}
