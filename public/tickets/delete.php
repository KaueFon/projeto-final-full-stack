<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

$usuario = require_role('funcionario');
require_post();            // exclusão nunca via GET
csrf_require();            // RS07

$id = ticket_id_from($_POST);
$chamado = $id === null ? null : find_ticket_for_user($id, $usuario);   // RS06
if ($chamado === null) {
    abort(404, 'Chamado não encontrado.');
}
if ($chamado['status'] !== 'pendente') {                                 // RF04
    abort(403, 'Chamados em atendimento ou resolvidos não podem ser excluídos.');
}

$st = db()->prepare("DELETE FROM tickets WHERE id = ? AND user_id = ? AND status = 'pendente'");
$st->execute([(int) $chamado['id'], (int) $usuario['id']]);
if ($st->rowCount() === 0) {
    abort(409, 'O chamado não pode mais ser excluído (o status foi alterado).');
}

flash_set('success', 'Chamado excluído.');
redirect('tickets/index.php');