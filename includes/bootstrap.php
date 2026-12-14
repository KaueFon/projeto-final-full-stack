<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/validators.php';
require_once __DIR__ . '/tickets.php';
require_once __DIR__ . '/auth.php';

// Erros vão para o log do Apache (xampp/apache/logs/error.log), nunca para a tela.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Cabeçalhos de segurança (defesa em profundidade; a defesa principal contra XSS é e()).
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");

// Sessão segura (RS08)
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
if (session_status() === PHP_SESSION_NONE) {
    session_name('CHAMADOSSESS');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off' && $_SERVER['HTTPS'] !== '',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
