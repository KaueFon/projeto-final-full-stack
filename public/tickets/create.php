<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

$usuario = require_role('funcionario');

$erros = [];
$dados = ['titulo' => '', 'descricao' => '', 'categoria' => '', 'prioridade' => 'media'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    [$erros, $dados] = validate_ticket($_POST);

    if (!$erros) {
        // user_id vem da sessão (nunca do formulário); status nasce 'pendente' (RF04).
        $st = db()->prepare(
            "INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status)
             VALUES (?, ?, ?, ?, ?, 'pendente')"
        );
        $st->execute([
            (int) $usuario['id'], $dados['titulo'], $dados['descricao'],
            $dados['categoria'], $dados['prioridade'],
        ]);
        flash_set('success', 'Chamado aberto com sucesso.');
        redirect('tickets/index.php');
    }
}

$titulo = 'Abrir chamado';
$acao   = url('tickets/create.php');
$botao  = 'Abrir chamado';
require __DIR__ . '/../../templates/header.php';
?>
<main class="card">
  <h1>Abrir chamado</h1>
  <?php require __DIR__ . '/../../templates/ticket_form.php'; ?>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>