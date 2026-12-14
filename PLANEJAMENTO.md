# Planejamento técnico

## Problema e objetivo do MVP
Centralizar solicitações internas de suporte, permitindo acompanhar o andamento e restringindo cada operação ao perfil e à propriedade do registro.

## Histórias de usuário
- Como funcionário, quero me cadastrar e autenticar para acessar o sistema.
- Como funcionário, quero abrir um chamado com título, descrição, categoria e prioridade.
- Como funcionário, quero consultar somente meus chamados e acompanhar o status e a resposta.
- Como funcionário, quero corrigir ou excluir meu chamado enquanto estiver pendente.
- Como administrador, quero visualizar todos os chamados e identificar seus autores.
- Como administrador, quero avançar o status e registrar uma resposta.
- Como administrador, quero excluir qualquer chamado.

## Escopo priorizado (MoSCoW)
**Must:** cadastro, login/logout, perfis, banco relacional, CRUD de chamados, painel/contadores, fluxo de status e controles RS01–RS10.

**Should:** mensagens de retorno, confirmação visual de exclusão e layout responsivo básico.

**Could (adicionais):** bloqueio temporário de login, trilha de auditoria, expiração por inatividade, busca, filtros, paginação e testes automatizados.

**Won't nesta versão:** notificações externas, anexos, integração com e-mail e múltiplos níveis administrativos.

## Backlog técnico e dependências
1. Criar schema `users` e `tickets` (base para todas as funcionalidades).
2. Implementar conexão PDO e configuração local (depende do banco).
3. Implementar sessão, autenticação, autorização e CSRF (depende da conexão).
4. Implementar cadastro e login (depende de autenticação/validação).
5. Implementar abertura e consulta de chamados (depende de sessão e schema).
6. Implementar edição/exclusão condicionadas à propriedade e status pendente.
7. Implementar painel e área administrativa (depende de consultas e autorização por perfil).
8. Executar auditoria e testes manuais de segurança.
9. Consolidar documentação, evidências e histórico Git.

## Arquitetura e decisões
Aplicação PHP server-rendered, organizada em `public/` (rotas), `includes/` (regras e serviços), `config/` (infraestrutura) e `templates/` (apresentação). PDO com prepared statements e emulação desativada. MySQL/MariaDB relacional.

As entidades são `users` e `tickets`, em relação 1:N. `tickets.user_id` é chave estrangeira para `users.id`. Os perfis são `funcionario` e `admin`. O status inicia em `pendente` e segue `pendente → em_atendimento → resolvido`.

## Critérios de aceitação
- E-mail único; cadastro público nunca define o perfil.
- Senhas persistidas somente como hash.
- Rotas privadas exigem sessão e rotas administrativas exigem perfil admin.
- Funcionário só lista/abre/consulta/edita/exclui os próprios chamados; edição e exclusão somente pendentes.
- Somente administrador altera status e registra resposta.
- Indicadores são calculados no banco e respeitam o usuário autenticado.
- POSTs que alteram dados exigem token CSRF.
- Entradas são validadas no servidor e saídas HTML escapadas.
- Testes manuais documentam resultado real, sem declarar como aprovado o que não foi executado.
