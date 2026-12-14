<?php
declare(strict_types=1);

const TICKET_CATEGORIAS  = ['hardware' => 'Hardware', 'software' => 'Software', 'rede' => 'Rede', 'outros' => 'Outros'];
const TICKET_PRIORIDADES = ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'];
const TICKET_STATUS      = ['pendente' => 'Pendente', 'em_atendimento' => 'Em atendimento', 'resolvido' => 'Resolvido'];

function format_date(string $data): string
{
    $ts = strtotime($data);
    return $ts === false ? '' : date('d/m/Y H:i', $ts);
}

/** Lê ?id= como inteiro positivo; qualquer outra coisa (texto, array, 0) vira null. */
function ticket_id_from(array $origem): ?int
{
    $id = filter_var($origem['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/**
 * RS06 (IDOR): ÚNICO ponto de busca de um chamado por ID.
 * - admin: qualquer chamado.
 * - funcionário: somente se user_id for o dele. Do contrário devolve null
 *   (as páginas respondem 404, sem revelar se o chamado existe).
 */
function find_ticket_for_user(int $id, array $usuario): ?array
{
    $sql = 'SELECT t.*, u.nome AS autor_nome, u.email AS autor_email
              FROM tickets t
              JOIN users u ON u.id = t.user_id
             WHERE t.id = ?';
    $params = [$id];
    if ($usuario['perfil'] !== 'admin') {
        $sql .= ' AND t.user_id = ?';
        $params[] = (int) $usuario['id'];
    }
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetch() ?: null;
}

/**
 * Validação no servidor (RS09) para criar/editar chamado.
 * Status, user_id e resposta NÃO são lidos daqui: o funcionário não os controla.
 * @return array{0: array<string,string>, 1: array<string,string>}
 */
function validate_ticket(array $in): array
{
    $erros = [];
    $dados = [
        'titulo'     => trim(input_str($in, 'titulo')),
        'descricao'  => trim(input_str($in, 'descricao')),
        'categoria'  => input_str($in, 'categoria'),
        'prioridade' => input_str($in, 'prioridade'),
    ];

    if (mb_strlen($dados['titulo']) < 3 || mb_strlen($dados['titulo']) > 150) {
        $erros['titulo'] = 'O título deve ter de 3 a 150 caracteres.';
    }
    if (mb_strlen($dados['descricao']) < 10 || mb_strlen($dados['descricao']) > 5000) {
        $erros['descricao'] = 'A descrição deve ter de 10 a 5000 caracteres.';
    }
    if (!array_key_exists($dados['categoria'], TICKET_CATEGORIAS)) {
        $erros['categoria'] = 'Selecione uma categoria válida.';
    }
    if (!array_key_exists($dados['prioridade'], TICKET_PRIORIDADES)) {
        $erros['prioridade'] = 'Selecione uma prioridade válida.';
    }
    return [$erros, $dados];
}

/** RF04: fluxo único e sequencial; não há como pular etapas nem voltar. */
const TICKET_FLUXO = ['pendente' => 'em_atendimento', 'em_atendimento' => 'resolvido'];

/** Permite manter o mesmo status (ex.: só registrar resposta) ou avançar uma etapa. */
function ticket_transition_allowed(string $de, string $para): bool
{
    return $de === $para || (TICKET_FLUXO[$de] ?? null) === $para;
}