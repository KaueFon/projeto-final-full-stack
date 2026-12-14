# Sistema Seguro de Chamados — Full Stack 2026/2

MVP acadêmico para abertura e acompanhamento de chamados de suporte técnico, desenvolvido em PHP 8+ e MySQL/MariaDB.

## Requisitos
- PHP 8.0 ou superior, com extensões `pdo_mysql` e `mbstring` habilitadas.
- MySQL 8 ou MariaDB 10.4+.
- Apache (XAMPP é uma opção para execução local).

## Instalação local com XAMPP
1. Copie a pasta `FullStack-Resolve` para `C:\xampp\htdocs\chamados` (ou ajuste o caminho conforme sua instalação).
2. Inicie Apache e MySQL pelo painel do XAMPP.
3. Abra o phpMyAdmin e importe `sql/schema.sql`. O script cria o banco `chamados` e suas tabelas.
4. Copie `config/.env.example` para `config/.env` e ajuste `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` e `APP_BASE`. Para o caminho acima, use `APP_BASE=/chamados/public`.
5. No terminal, dentro da pasta do projeto, execute `C:\xampp\php\php.exe sql\seed.php`.
6. Anote as três senhas aleatórias exibidas no terminal. O seed cria Roberto (administrador), Carlos e Mariana (funcionários) e chamados fictícios. As senhas não são exibidas novamente.
7. Acesse `http://localhost/chamados/public/`.

Para outro ambiente, ajuste `APP_BASE` para o caminho público real. Configure o servidor web para expor somente a pasta `public/`; não deixe `config/`, `includes/` ou `sql/` acessíveis pela web.

## Perfis
- Funcionário: abre chamados, consulta os próprios e edita/exclui somente enquanto estiverem pendentes.
- Administrador: consulta todos, identifica o autor, avança o status no fluxo permitido, registra resposta e exclui chamados.
- O cadastro público sempre cria `funcionario`. A conta administrativa é criada pelo script CLI `sql/seed.php`.

## Estrutura
- `config/`: conexão PDO e configuração local.
- `includes/`: autenticação, autorização, CSRF, validação e regras dos chamados.
- `public/`: páginas acessíveis pelo navegador.
- `templates/`: componentes HTML.
- `sql/`: esquema e dados iniciais fictícios.

## Observações de segurança
Não versione `config/.env`, senhas, tokens ou dados reais. Em produção, use usuário MySQL com privilégios mínimos, HTTPS, senha forte e configuração adequada do servidor. Consulte `SEGURANCA.md` e `TESTES.md`.
