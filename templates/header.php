<?php $usuarioAtual = current_user(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101d35">
  <title><?= e($titulo ?? 'Chamados') ?> | Resolve</title>
  <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
  <script src="<?= e(url('assets/app.js')) ?>" defer></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(url('index.php')) ?>"><span class="brand-mark">R</span><span>resolve<small> CENTRAL DE SUPORTE</small></span></a>
  <?php if ($usuarioAtual): ?>
    <div class="top-user"><span class="user-avatar"><?= e(mb_strtoupper(mb_substr($usuarioAtual['nome'], 0, 1))) ?></span><span class="user-name"><?= e($usuarioAtual['nome']) ?><small><?= e($usuarioAtual['perfil'] === 'admin' ? 'Administrador' : 'Funcionário') ?></small></span>
      <form method="post" action="<?= e(url('logout.php')) ?>" class="inline"><?= csrf_field() ?><button type="submit" class="logout">Sair <span>↗</span></button></form>
    </div>
  <?php endif; ?>
</header>
<?php if ($usuarioAtual): ?>
<div class="app-layout">
  <aside class="sidebar">
    <div class="side-caption">MENU PRINCIPAL</div>
    <a class="side-link" href="<?= e(url('index.php')) ?>"><span>▦</span> Visão geral</a>
    <?php if ($usuarioAtual['perfil'] === 'admin'): ?>
      <a class="side-link" href="<?= e(url('admin/tickets.php')) ?>"><span>▤</span> Todos os chamados</a>
    <?php else: ?>
      <a class="side-link" href="<?= e(url('tickets/index.php')) ?>"><span>▤</span> Meus chamados</a>
      <a class="side-link side-primary" href="<?= e(url('tickets/create.php')) ?>"><span>＋</span> Abrir chamado</a>
    <?php endif; ?>
    <div class="sidebar-note"><span class="note-icon">✦</span><strong>Precisa de ajuda?</strong><small>Registre sua solicitação e acompanhe tudo por aqui.</small></div>
    <div class="side-foot">RESOLVE · SUPORTE INTERNO</div>
  </aside>
  <div class="main-area">
<?php endif; ?>
<?php foreach (flash_get() as $f): ?>
  <div class="alerta <?= $f['tipo'] === 'success' ? 'ok' : 'erro' ?>"><?= e($f['mensagem']) ?></div>
<?php endforeach; ?>
