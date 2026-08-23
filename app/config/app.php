<?php
declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__, 2));
define('APP_NAME', 'Tunisie Telecom Avantages');
$envFile = BASE_PATH . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value, " \t\"'");
    }
}
function env(string $key, string $default = ''): string { return $_ENV[$key] ?? getenv($key) ?: $default; }
function url(string $path = ''): string { return rtrim(env('APP_URL', '/tunisie-telecom-offres/public'), '/') . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function view(string $name, array $data = []): void { extract($data); require BASE_PATH . '/app/views/layouts/header.php'; require BASE_PATH . '/app/views/' . $name . '.php'; require BASE_PATH . '/app/views/layouts/footer.php'; }
spl_autoload_register(function (string $class): void { foreach (['controllers','models','middleware','services'] as $directory) { $file = BASE_PATH . '/app/' . $directory . '/' . $class . '.php'; if (is_file($file)) { require_once $file; return; } } });
require_once BASE_PATH . '/app/helpers/security.php';
require_once BASE_PATH . '/app/helpers/validation.php';
require_once BASE_PATH . '/app/helpers/formatting.php';
require_once BASE_PATH . '/app/config/session.php';
require_once BASE_PATH . '/app/config/database.php';
