<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

$usuario = require_login();               // funcionário (só os seus) ou admin (todos)

$id = ticket_id_from($_GET);
$chamado = $id === null ? null : find_ticket_for_user($id, $usuario);
if ($chamado === null) {
    abort(404, 'Chamado não encontrado.');   // 404 igual para "não existe" e "não é seu"
}

$ehDono = (int) $chamado['user_id'] === (int) $usuario['id'];

$titulo = 'Chamado #' . $chamado['id'];
require __DIR__ . '/../../templates/header.php';
?>
<main class="card largo">
  <h1>Chamado #<?= (int) $chamado['id'] ?>: <?= e($chamado['titulo']) ?></h1>
  <p>
    <span class="badge <?= e($chamado['status']) ?>"><?= e(TICKET_STATUS[$chamado['status']] ?? $chamado['status']) ?></span>
    | Categoria: <?= e(TICKET_CATEGORIAS[$chamado['categoria']] ?? $chamado['categoria']) ?>
    | Prioridade: <?= e(TICKET_PRIORIDADES[$chamado['prioridade']] ?? $chamado['prioridade']) ?>
  </p>
  <p>Aberto por <strong><?= e($chamado['autor_nome']) ?></strong> (<?= e($chamado['autor_email']) ?>)
     em <?= e(format_date($chamado['created_at'])) ?></p>

  <h2>Descrição</h2>
  <div class="descricao"><?= nl2br(e($chamado['descricao'])) ?></div>

  <h2>Resposta do atendimento</h2>
  <div class="descricao">
    <?= $chamado['resposta'] !== null && $chamado['resposta'] !== ''
        ? nl2br(e($chamado['resposta']))
        : 'Ainda sem resposta.' ?>
  </div>

  <p class="acoes">
    <a href="<?= e(url($usuario['perfil'] === 'admin' ? 'admin/tickets.php' : 'tickets/index.php')) ?>">Voltar</a>
    <?php if ($ehDono && $chamado['status'] === 'pendente'): ?>
      <a href="<?= e(url('tickets/edit.php?id=' . (int) $chamado['id'])) ?>">Editar</a>
    <?php endif; ?>
  </p>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>