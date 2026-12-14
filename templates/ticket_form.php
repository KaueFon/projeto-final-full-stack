<?php /** Espera: $acao (URL), $botao, $dados, $erros */ ?>
<form method="post" action="<?= e($acao) ?>" novalidate>
  <?= csrf_field() ?>
  <label for="titulo">Título</label>
  <input id="titulo" name="titulo" type="text" maxlength="150" value="<?= e($dados['titulo']) ?>" required>
  <?php if (isset($erros['titulo'])): ?><span class="erro-campo"><?= e($erros['titulo']) ?></span><?php endif; ?>

  <label for="descricao">Descrição do problema</label>
  <textarea id="descricao" name="descricao" rows="6" maxlength="5000" required><?= e($dados['descricao']) ?></textarea>
  <?php if (isset($erros['descricao'])): ?><span class="erro-campo"><?= e($erros['descricao']) ?></span><?php endif; ?>

  <label for="categoria">Categoria</label>
  <select id="categoria" name="categoria" required>
    <option value="">Selecione...</option>
    <?php foreach (TICKET_CATEGORIAS as $valor => $rotulo): ?>
      <option value="<?= e($valor) ?>" <?= $dados['categoria'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($erros['categoria'])): ?><span class="erro-campo"><?= e($erros['categoria']) ?></span><?php endif; ?>

  <label for="prioridade">Prioridade</label>
  <select id="prioridade" name="prioridade" required>
    <?php foreach (TICKET_PRIORIDADES as $valor => $rotulo): ?>
      <option value="<?= e($valor) ?>" <?= $dados['prioridade'] === $valor ? 'selected' : '' ?>><?= e($rotulo) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($erros['prioridade'])): ?><span class="erro-campo"><?= e($erros['prioridade']) ?></span><?php endif; ?>

  <button type="submit"><?= e($botao) ?></button>
  <a href="<?= e(url('tickets/index.php')) ?>">Cancelar</a>
</form>