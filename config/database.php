<?php
declare(strict_types=1);

/** Lê config/.env uma única vez. */
function app_env(string $key, ?string $default = null): ?string
{
    static $env = null;
    if ($env === null) {
        $file = __DIR__ . '/.env';
        $env = is_file($file) ? (parse_ini_file($file, false, INI_SCANNER_RAW) ?: []) : [];
    }
    return $env[$key] ?? $default;
}

/** Conexão PDO única, com prepared statements reais (RS04). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            app_env('DB_HOST', 'localhost'),
            app_env('DB_NAME', 'chamados')
        );
        try {
            $pdo = new PDO($dsn, app_env('DB_USER', 'root'), app_env('DB_PASS', ''), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_FOUND_ROWS => true,
            ]);
        } catch (PDOException $e) {
            error_log('Falha na conexão com o banco: ' . $e->getMessage());
            http_response_code(500);
            exit('Erro interno. Tente novamente mais tarde.');
        }
    }
    return $pdo;
}
