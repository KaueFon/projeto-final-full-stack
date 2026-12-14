<?php
declare(strict_types=1);

/**
 * ÚNICO lugar onde autenticação e autorização são decididas (RS02, RS03, RS08).
 * O usuário é sempre recarregado do banco a partir do ID da sessão, então o
 * perfil nunca vem do navegador e uma conta removida perde o acesso na hora.
 */
function current_user(bool $recarregar = false): ?array
{
    static $usuario = null;
    static $carregado = false;

    if ($recarregar) {
        $usuario = null;
        $carregado = false;
    }
    if (!$carregado) {
        $carregado = true;
        if (!empty($_SESSION['user_id'])) {
            $st = db()->prepare('SELECT id, nome, email, perfil FROM users WHERE id = ?');
            $st->execute([(int) $_SESSION['user_id']]);
            $usuario = $st->fetch() ?: null;
            if ($usuario === null) {
                unset($_SESSION['user_id']);
            }
        }
    }
    return $usuario;
}

function require_login(): array
{
    $usuario = current_user();
    if ($usuario === null) {
        flash_set('error', 'Faça login para continuar.');
        redirect('login.php');
    }
    return $usuario;
}

function require_role(string $perfil): array
{
    $usuario = require_login();
    if ($usuario['perfil'] !== $perfil) {
        abort(403, 'Você não tem permissão para acessar este recurso.');
    }
    return $usuario;
}

function login_user(int $id): void
{
    session_regenerate_id(true);          // RS08: novo ID após login (anti session fixation)
    unset($_SESSION['csrf_token']);       // token novo para a sessão autenticada
    $_SESSION['user_id'] = $id;
    current_user(true);
}

function attempt_login(string $email, string $senha): bool
{
    if (strlen($senha) > 1000) {
        return false;
    }
    $st = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $st->execute([strtolower(trim($email))]);
    $linha = $st->fetch();

    if (!$linha) {
        password_hash($senha, PASSWORD_DEFAULT); // gasta tempo similar, dificulta enumerar e-mails
        return false;
    }
    if (!password_verify($senha, $linha['password_hash'])) {
        return false;
    }
    if (password_needs_rehash($linha['password_hash'], PASSWORD_DEFAULT)) {
        $up = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $up->execute([password_hash($senha, PASSWORD_DEFAULT), $linha['id']]);
    }
    login_user((int) $linha['id']);
    return true;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();                    // RS08: invalida a sessão no servidor
    current_user(true);
}
