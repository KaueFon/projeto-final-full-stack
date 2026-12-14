<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
 
$usuario = require_role('funcionario');
 
$st = db()->prepare(
    'SELECT id, titulo, categoria, prioridade, status, created_at
       FROM tickets WHERE user_id = ? ORDER BY created_at DESC, id DESC'
);
$st->execute([(int) $usuario['id']]);
$chamados = $st->fetchAll();
 
$titulo = 'Meus chamados';
require __DIR__ . '/../../templates/header.php';
?>
<main class="card largo">
  <h1>Meus chamados</h1>
  <p><a href="<?= e(url('tickets/create.php')) ?>">+ Abrir novo chamado</a> |
     <a href="<?= e(url('index.php')) ?>">Início</a></p>
  <?php if (!$chamados): ?>
    <p>Você ainda não abriu nenhum chamado.</p>
  <?php else: ?>
  <table>
    <thead><tr><th>#</th><th>Título</th><th>Categoria</th><th>Prioridade</th><th>Status</th><th>Abertura</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($chamados as $c): ?>
      <tr>
        <td><?= (int) $c['id'] ?></td>
        <td><?= e($c['titulo']) ?></td>
        <td><?= e(TICKET_CATEGORIAS[$c['categoria']] ?? $c['categoria']) ?></td>
        <td><?= e(TICKET_PRIORIDADES[$c['prioridade']] ?? $c['prioridade']) ?></td>
        <td><span class="badge <?= e($c['status']) ?>"><?= e(TICKET_STATUS[$c['status']] ?? $c['status']) ?></span></td>
        <td><?= e(format_date($c['created_at'])) ?></td>
        <td class="acoes">
          <a href="<?= e(url('tickets/view.php?id=' . (int) $c['id'])) ?>">Ver</a>
          <?php if ($c['status'] === 'pendente'): /* apenas conveniência de UI; o servidor revalida */ ?>
            <a href="<?= e(url('tickets/edit.php?id=' . (int) $c['id'])) ?>">Editar</a>
            <form method="post" action="<?= e(url('tickets/delete.php')) ?>" class="inline"
                  data-confirm="Excluir este chamado?">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <button type="submit" class="perigo">Excluir</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>
 