<?php
declare(strict_types=1);
const ROOT = __DIR__ . '/..';
date_default_timezone_set('America/Sao_Paulo');
spl_autoload_register(function(string $class): void {
    if (str_starts_with($class, 'Rtc\\')) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) require $file;
    }
});
if (PHP_SAPI !== 'cli') {
    if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
        http_response_code(403); exit('Aplicação disponível somente nesta máquina.');
    }
    if (!preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/D', $_SERVER['HTTP_HOST'] ?? '')) {
        http_response_code(403); exit('Host não permitido.');
    }
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header('Cache-Control: no-store');
    ini_set('display_errors', '0');
    ini_set('session.use_strict_mode','1');
    session_name('rtc_local');
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Strict', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'path'=>rtrim(dirname($_SERVER['SCRIPT_NAME'], str_contains($_SERVER['SCRIPT_NAME'], '/api/') ? 2 : 1), '/') . '/']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
