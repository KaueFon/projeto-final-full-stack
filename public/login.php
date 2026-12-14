<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$erro = '';
$email = '';

if (($_GET['msg'] ?? '') === 'logout') {          // texto fixo; nada do GET é exibido
    flash_set('success', 'Você saiu do sistema.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $email = trim(input_str($_POST, 'email'));
    $senha = input_str($_POST, 'senha');

    if (attempt_login($email, $senha)) {
        // Por enquanto todos vão ao painel; o conteúdo muda conforme o perfil (etapas seguintes).
        redirect('index.php');
    }
    // Mensagem genérica: não revela se o e-mail existe.
    $erro = 'E-mail ou senha inválidos.';
}

$titulo = 'Login';
require __DIR__ . '/../templates/header.php';
?>
<main class="card">
  <h1>Entrar</h1>
  <?php if ($erro !== ''): ?><p class="erro-campo"><?= e($erro) ?></p><?php endif; ?>
  <form method="post" action="<?= e(url('login.php')) ?>">
    <?= csrf_field() ?>
    <label for="email">E-mail</label>
    <input id="email" name="email" type="email" maxlength="150" value="<?= e($email) ?>" required>
    <label for="senha">Senha</label>
    <input id="senha" name="senha" type="password" autocomplete="current-password" required>
    <button type="submit">Entrar</button>
  </form>
  <p>Não tem conta? <a href="<?= e(url('register.php')) ?>">Cadastre-se</a></p>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>