<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$erros = [];
$dados = ['nome' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    [$erros, $dados] = validate_registration($_POST);

    if (!$erros) {
        try {
            $st = db()->prepare(
                'INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, ?)'
            );
            // RS10: o perfil é fixo no servidor; $_POST['perfil'] é ignorado.
            $st->execute([
                $dados['nome'],
                $dados['email'],
                password_hash($dados['senha'], PASSWORD_DEFAULT),
                'funcionario',
            ]);
            flash_set('success', 'Cadastro realizado. Faça login.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {          // violação de UNIQUE (e-mail)
                $erros['email'] = 'Este e-mail já está cadastrado.';
            } else {
                error_log('Erro no cadastro: ' . $ex->getMessage());
                $erros['geral'] = 'Não foi possível concluir o cadastro.';
            }
        }
    }
}

$titulo = 'Cadastro';
require __DIR__ . '/../templates/header.php';
?>
<main class="card">
  <h1>Cadastro de funcionário</h1>
  <?php if (isset($erros['geral'])): ?><p class="erro-campo"><?= e($erros['geral']) ?></p><?php endif; ?>
  <form method="post" action="<?= e(url('register.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <label for="nome">Nome</label>
    <input id="nome" name="nome" type="text" maxlength="100" value="<?= e($dados['nome']) ?>" required>
    <?php if (isset($erros['nome'])): ?><span class="erro-campo"><?= e($erros['nome']) ?></span><?php endif; ?>

    <label for="email">E-mail</label>
    <input id="email" name="email" type="email" maxlength="150" value="<?= e($dados['email']) ?>" required>
    <?php if (isset($erros['email'])): ?><span class="erro-campo"><?= e($erros['email']) ?></span><?php endif; ?>

    <label for="senha">Senha</label>
    <input id="senha" name="senha" type="password" autocomplete="new-password" required>
    <?php if (isset($erros['senha'])): ?><span class="erro-campo"><?= e($erros['senha']) ?></span><?php endif; ?>

    <label for="confirmar_senha">Confirmar senha</label>
    <input id="confirmar_senha" name="confirmar_senha" type="password" autocomplete="new-password" required>
    <?php if (isset($erros['confirmar_senha'])): ?><span class="erro-campo"><?= e($erros['confirmar_senha']) ?></span><?php endif; ?>

    <button type="submit">Cadastrar</button>
  </form>
  <p>Já tem conta? <a href="<?= e(url('login.php')) ?>">Entrar</a></p>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
