<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';

require_role('admin');
require_post();
csrf_require();

$id = ticket_id_from($_POST);
if ($id === null) {
    abort(404, 'Chamado não encontrado.');
}

$st = db()->prepare('DELETE FROM tickets WHERE id = ?');
$st->execute([$id]);
if ($st->rowCount() === 0) {
    abort(404, 'Chamado não encontrado.');
}

flash_set('success', 'Chamado #' . $id . ' excluído.');
redirect('admin/tickets.php');