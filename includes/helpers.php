<?php
declare(strict_types=1);

/** Escape de saída HTML (RS05). Use em TODO dado vindo do usuário ou do banco. */
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $caminho = ''): string
{
    $base = rtrim((string) app_env('APP_BASE', '/chamados/public'), '/');
    return $base . '/' . ltrim($caminho, '/');
}

function redirect(string $caminho): void
{
    header('Location: ' . url($caminho));
    exit;
}

function abort(int $codigo, string $mensagem): void
{
    http_response_code($codigo);
    $titulo = 'Erro ' . $codigo;
    require __DIR__ . '/../templates/header.php';
    echo '<main class="card"><h1>' . e($titulo) . '</h1><p>' . e($mensagem) . '</p>'
       . '<p><a href="' . e(url('index.php')) . '">Voltar ao início</a></p></main>';
    require __DIR__ . '/../templates/footer.php';
    exit;
}

function flash_set(string $tipo, string $mensagem): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function flash_get(): array
{
    $mensagens = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensagens;
}

function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        abort(405, 'Método não permitido.');
    }
}