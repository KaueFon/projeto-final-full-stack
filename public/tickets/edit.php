<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
 
$usuario = require_role('funcionario');
 
$id = ticket_id_from($_GET);
$chamado = $id === null ? null : find_ticket_for_user($id, $usuario);   // RS06
if ($chamado === null) {
    abort(404, 'Chamado não encontrado.');
}
if ($chamado['status'] !== 'pendente') {                                 // RF04
    abort(403, 'Chamados em atendimento ou resolvidos não podem ser editados.');
}
 
$erros = [];
$dados = [
    'titulo' => $chamado['titulo'], 'descricao' => $chamado['descricao'],
    'categoria' => $chamado['categoria'], 'prioridade' => $chamado['prioridade'],
];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    [$erros, $dados] = validate_ticket($_POST);
 
    if (!$erros) {
        // Dono e status repetidos no WHERE: protege também contra corrida (admin mudou o status
        // entre a leitura e a gravação). Com FOUND_ROWS, 0 linhas = condição não atendida.
        $st = db()->prepare(
            "UPDATE tickets SET titulo = ?, descricao = ?, categoria = ?, prioridade = ?
              WHERE id = ? AND user_id = ? AND status = 'pendente'"
        );
        $st->execute([
            $dados['titulo'], $dados['descricao'], $dados['categoria'], $dados['prioridade'],
            (int) $chamado['id'], (int) $usuario['id'],
        ]);
        if ($st->rowCount() === 0) {
            abort(409, 'O chamado não pode mais ser editado (o status foi alterado).');
        }
        flash_set('success', 'Chamado atualizado.');
        redirect('tickets/view.php?id=' . (int) $chamado['id']);
    }
}
 
$titulo = 'Editar chamado';
$acao   = url('tickets/edit.php?id=' . (int) $chamado['id']);
$botao  = 'Salvar alterações';
require __DIR__ . '/../../templates/header.php';
?>
<main class="card">
  <h1>Editar chamado #<?= (int) $chamado['id'] ?></h1>
  <?php require __DIR__ . '/../../templates/ticket_form.php'; ?>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>
 