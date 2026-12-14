<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

$usuario = require_role('admin');

$id = ticket_id_from($_GET);
$chamado = $id === null ? null : find_ticket_for_user($id, $usuario);
if ($chamado === null) {
    abort(404, 'Chamado não encontrado.');
}

$proximo = TICKET_FLUXO[$chamado['status']] ?? null;

$titulo = 'Atender chamado #' . $chamado['id'];
require __DIR__ . '/../../templates/header.php';
?>
<main class="card largo">
  <h1>Chamado #<?= (int) $chamado['id'] ?>: <?= e($chamado['titulo']) ?></h1>
  <p>Aberto por <strong><?= e($chamado['autor_nome']) ?></strong> (<?= e($chamado['autor_email']) ?>)
     em <?= e(format_date($chamado['created_at'])) ?></p>
  <p>Categoria: <?= e(TICKET_CATEGORIAS[$chamado['categoria']] ?? $chamado['categoria']) ?>
     | Prioridade: <?= e(TICKET_PRIORIDADES[$chamado['prioridade']] ?? $chamado['prioridade']) ?></p>

  <h2>Descrição</h2>
  <div class="descricao"><?= nl2br(e($chamado['descricao'])) ?></div>

  <h2>Atendimento</h2>
  <form method="post" action="<?= e(url('admin/update.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

    <label for="status">Status</label>
    <select id="status" name="status">
      <option value="<?= e($chamado['status']) ?>" selected><?= e(TICKET_STATUS[$chamado['status']]) ?> (atual)</option>
      <?php if ($proximo !== null): ?>
        <option value="<?= e($proximo) ?>"><?= e(TICKET_STATUS[$proximo]) ?></option>
      <?php endif; ?>
    </select>

    <label for="resposta">Resposta ao funcionário</label>
    <textarea id="resposta" name="resposta" rows="5" maxlength="5000"><?= e((string) $chamado['resposta']) ?></textarea>

    <button type="submit">Salvar</button>
    <a href="<?= e(url('admin/tickets.php')) ?>">Voltar</a>
  </form>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>