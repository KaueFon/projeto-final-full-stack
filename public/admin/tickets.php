<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
$usuario = require_role('admin');

$st = db()->query(
    "SELECT t.id, t.titulo, t.categoria, t.prioridade, t.status, t.created_at, u.nome AS autor_nome
       FROM tickets t JOIN users u ON u.id = t.user_id
      ORDER BY FIELD(t.status, 'pendente', 'em_atendimento', 'resolvido'), t.created_at DESC, t.id DESC"
);
$chamados = $st->fetchAll();
$contagens = db()->query("SELECT status, COUNT(*) AS total FROM tickets GROUP BY status")->fetchAll();
$indicadores = ['pendente' => 0, 'em_atendimento' => 0, 'resolvido' => 0];
foreach ($contagens as $item) { $indicadores[$item['status']] = (int) $item['total']; }

$titulo = 'Todos os chamados';
require __DIR__ . '/../../templates/header.php';
?>
<main class="card largo">
  <h1>Painel administrativo</h1>
  <p>Olá, <?= e($usuario['nome']) ?>. Aqui você acompanha os chamados de todos os funcionários.</p>
  <section class="indicadores">
    <article><strong><?= $indicadores['pendente'] ?></strong><span>Pendentes</span></article>
    <article><strong><?= $indicadores['em_atendimento'] ?></strong><span>Em atendimento</span></article>
    <article><strong><?= $indicadores['resolvido'] ?></strong><span>Resolvidos</span></article>
  </section>
  <p><a href="<?= e(url('index.php')) ?>">Início</a></p>
  <?php if (!$chamados): ?><p>Nenhum chamado cadastrado.</p><?php else: ?>
  <table>
    <thead><tr><th>#</th><th>Chamado</th><th>Funcionário</th><th>Prioridade</th><th>Status</th><th>Abertura</th><th>Ações</th></tr></thead>
    <tbody>
    <?php foreach ($chamados as $c): ?>
      <tr>
        <td><?= (int) $c['id'] ?></td>
        <td><?= e($c['titulo']) ?></td>
        <td><?= e($c['autor_nome']) ?></td>
        <td><?= e(TICKET_PRIORIDADES[$c['prioridade']] ?? $c['prioridade']) ?></td>
        <td><span class="badge <?= e($c['status']) ?>"><?= e(TICKET_STATUS[$c['status']] ?? $c['status']) ?></span></td>
        <td><?= e(format_date($c['created_at'])) ?></td>
        <td class="acoes">
          <a href="<?= e(url('admin/manage.php?id=' . (int) $c['id'])) ?>">Atender</a>
          <form method="post" action="<?= e(url('admin/delete.php')) ?>" class="inline" data-confirm="Excluir definitivamente este chamado?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button type="submit" class="perigo">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/../../templates/footer.php'; ?>
