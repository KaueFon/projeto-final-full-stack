<?php
/**
 * Script de inicialização: cria o administrador, dois funcionários e chamados fictícios.
 *
 * Uso (terminal do XAMPP, na raiz do projeto):
 *   C:\xampp\php\php.exe sql\seed.php
 *
 * - Só roda via linha de comando (não pode ser acionado pelo navegador).
 * - Gera senhas aleatórias e as exibe UMA vez no terminal; no banco fica só o hash.
 * - Se já houver usuários, aborta para não duplicar nem sobrescrever dados.
 * - Todos os dados são fictícios (domínio .test é reservado e nunca resolve).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Execute este script apenas pelo terminal.\n");
}

$envFile = __DIR__ . '/../config/.env';
if (!is_file($envFile)) {
    exit("Arquivo config/.env não encontrado. Copie config/.env.example para config/.env.\n");
}
$env = parse_ini_file($envFile, false, INI_SCANNER_RAW);
if ($env === false) {
    exit("Não foi possível ler config/.env.\n");
}

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'], $env['DB_NAME']),
        $env['DB_USER'],
        $env['DB_PASS'] ?? '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    exit("Falha na conexão com o banco. Verifique config/.env e se o schema.sql foi executado.\n");
}

if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
    exit("A tabela users já possui registros. Seed cancelado.\n");
}

function gerarSenha(int $tamanho = 12): string
{
    $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $senha = '';
    for ($i = 0; $i < $tamanho; $i++) {
        $senha .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
    }
    return $senha;
}

$usuarios = [
    ['nome' => 'Roberto Almeida', 'email' => 'roberto@empresa.test', 'perfil' => 'admin'],
    ['nome' => 'Carlos Souza',    'email' => 'carlos@empresa.test',  'perfil' => 'funcionario'],
    ['nome' => 'Mariana Lima',    'email' => 'mariana@empresa.test', 'perfil' => 'funcionario'],
];

// [e-mail do autor, título, descrição, categoria, prioridade, status, resposta]
$chamados = [
    ['carlos@empresa.test',  'Impressora indisponível',  'A impressora do setor financeiro não responde desde cedo.',      'hardware', 'alta',  'pendente',       null],
    ['carlos@empresa.test',  'Instalação de software',   'Preciso do editor de planilhas instalado no meu computador.',    'software', 'baixa', 'resolvido',      'Software instalado e licença ativada.'],
    ['carlos@empresa.test',  'Teclado com teclas falhando', 'Algumas teclas não registram o toque.',                       'hardware', 'media', 'pendente',       null],
    ['mariana@empresa.test', 'Falha de conexão',         'A internet cai a cada poucos minutos na minha mesa.',            'rede',     'media', 'em_atendimento', 'Técnico verificando o ponto de rede.'],
    ['mariana@empresa.test', 'Computador lento',         'O computador demora muito para iniciar e abrir programas.',      'software', 'media', 'pendente',       null],
    ['mariana@empresa.test', 'Acesso à pasta compartilhada', 'Não consigo abrir a pasta do departamento.',                 'outros',   'baixa', 'resolvido',      'Permissão concedida.'],
];

$ids = [];
$credenciais = [];

try {
    $pdo->beginTransaction();

    $insUser = $pdo->prepare(
        'INSERT INTO users (nome, email, password_hash, perfil) VALUES (?, ?, ?, ?)'
    );
    foreach ($usuarios as $u) {
        $senha = gerarSenha();
        $insUser->execute([$u['nome'], $u['email'], password_hash($senha, PASSWORD_DEFAULT), $u['perfil']]);
        $ids[$u['email']] = (int) $pdo->lastInsertId();
        $credenciais[] = [$u['perfil'], $u['email'], $senha];
    }

    $insTicket = $pdo->prepare(
        'INSERT INTO tickets (user_id, titulo, descricao, categoria, prioridade, status, resposta)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($chamados as [$email, $titulo, $descricao, $categoria, $prioridade, $status, $resposta]) {
        $insTicket->execute([$ids[$email], $titulo, $descricao, $categoria, $prioridade, $status, $resposta]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    exit("Erro ao popular o banco; nada foi gravado.\n");
}

echo "Seed concluído. Anote as senhas abaixo (não serão exibidas novamente):\n\n";
foreach ($credenciais as [$perfil, $email, $senha]) {
    printf("  %-12s %-24s %s\n", $perfil, $email, $senha);
}
echo "\n";
