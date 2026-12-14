<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
$usuario = require_login();

if ($usuario['perfil'] === 'admin') {
    redirect('admin/tickets.php');
}
$st = db()->prepare('SELECT status, COUNT(*) AS total FROM tickets WHERE user_id = ? GROUP BY status');
$st->execute([(int) $usuario['id']]);
$indicadores = ['pendente' => 0, 'em_atendimento' => 0, 'resolvido' => 0];
foreach ($st->fetchAll() as $item) { $indicadores[$item['status']] = (int) $item['total']; }

$titulo = 'Início';
require __DIR__ . '/../templates/header.php';
?>
<main class="card largo">
  <h1>Olá, <?= e($usuario['nome']) ?>!</h1>
  <p>Acompanhe seus chamados de suporte técnico.</p>
  <section class="indicadores">
    <article><strong><?= $indicadores['pendente'] ?></strong><span>Pendentes</span></article>
    <article><strong><?= $indicadores['em_atendimento'] ?></strong><span>Em atendimento</span></article>
    <article><strong><?= $indicadores['resolvido'] ?></strong><span>Resolvidos</span></article>
  </section>
  <p><a href="<?= e(url('tickets/create.php')) ?>">+ Abrir chamado</a> | <a href="<?= e(url('tickets/index.php')) ?>">Meus chamados</a></p>
</main>
<?php require __DIR__ . '/../templates/footer.php'; ?>
