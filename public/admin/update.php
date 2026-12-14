<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

$usuario = require_role('admin');   // RS03
require_post();
csrf_require();                     // RS07

$id = ticket_id_from($_POST);
$chamado = $id === null ? null : find_ticket_for_user($id, $usuario);
if ($chamado === null) {
    abort(404, 'Chamado não encontrado.');
}

$novoStatus = input_str($_POST, 'status');
$resposta   = trim(input_str($_POST, 'resposta'));

// RS09: valida no servidor, independentemente do que o <select> oferecia.
if (!array_key_exists($novoStatus, TICKET_STATUS) || !ticket_transition_allowed($chamado['status'], $novoStatus)) {
    abort(422, 'Transição de status inválida. O fluxo é Pendente → Em atendimento → Resolvido.');
}
if (mb_strlen($resposta) > 5000) {
    flash_set('error', 'A resposta pode ter no máximo 5000 caracteres.');
    redirect('admin/manage.php?id=' . (int) $chamado['id']);
}

// O status antigo no WHERE evita sobrescrever uma mudança concorrente.
$st = db()->prepare('UPDATE tickets SET status = ?, resposta = ? WHERE id = ? AND status = ?');
$st->execute([
    $novoStatus,
    $resposta === '' ? null : $resposta,
    (int) $chamado['id'],
    $chamado['status'],
]);
if ($st->rowCount() === 0) {
    abort(409, 'O chamado foi alterado por outra pessoa. Recarregue a página e tente novamente.');
}

flash_set('success', 'Chamado atualizado.');
redirect('admin/manage.php?id=' . (int) $chamado['id']);