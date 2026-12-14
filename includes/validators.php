<?php
declare(strict_types=1);

/** Devolve o campo como string; qualquer outro tipo (ex.: array injetado) vira ''. */
function input_str(array $dados, string $chave): string
{
    $valor = $dados[$chave] ?? '';
    return is_string($valor) ? $valor : '';
}

/**
 * Valida o cadastro (RS09). Note que 'perfil' NUNCA é lido aqui (RS10).
 * @return array{0: array<string,string>, 1: array<string,string>} [erros, dados limpos]
 */
function validate_registration(array $in): array
{
    $erros = [];
    $nome  = trim(input_str($in, 'nome'));
    $email = strtolower(trim(input_str($in, 'email')));
    $senha = input_str($in, 'senha');
    $conf  = input_str($in, 'confirmar_senha');

    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erros['nome'] = 'Informe um nome com 2 a 100 caracteres.';
    }
    if ($email === '' || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Informe um e-mail válido (até 150 caracteres).';
    }
    // bcrypt ignora bytes após o 72º, por isso o limite superior.
    if (strlen($senha) < 8) {
        $erros['senha'] = 'A senha deve ter pelo menos 8 caracteres.';
    } elseif (strlen($senha) > 72) {
        $erros['senha'] = 'A senha deve ter no máximo 72 caracteres.';
    }
    if (!hash_equals($senha, $conf)) {
        $erros['confirmar_senha'] = 'A confirmação não coincide com a senha.';
    }

    return [$erros, ['nome' => $nome, 'email' => $email, 'senha' => $senha]];
}