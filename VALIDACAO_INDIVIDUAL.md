# Validação individual da aprendizagem — respostas de estudo

1. **Qual é a diferença entre autenticação e autorização?** Autenticação confirma quem é o usuário, normalmente por e-mail e senha. Autorização define o que esse usuário pode acessar ou executar conforme seu perfil e propriedade dos dados.
2. **Por que as senhas não devem ser armazenadas em texto puro?** Porque uma invasão ou vazamento do banco exporia diretamente as credenciais. O sistema armazena hashes e verifica a senha informada com `password_verify()`.
3. **Qual é a diferença entre hashing e criptografia?** Hashing é uma transformação unidirecional usada para verificar uma senha sem recuperar o valor original. Criptografia é reversível com uma chave, permitindo recuperar o conteúdo.
4. **Como o sistema identifica o usuário autenticado?** A sessão guarda o identificador `user_id`; em cada requisição, `current_user()` consulta o banco para obter os dados e o perfil atuais.
5. **Em qual arquivo é realizada a verificação das permissões?** Principalmente em `includes/auth.php`, nas funções `require_login()` e `require_role()`, chamadas pelas páginas e operações.
6. **Por que ocultar um botão não impede uma operação indevida?** Porque o usuário pode chamar a URL ou enviar uma requisição diretamente. Por isso o servidor precisa validar a permissão em cada operação.
7. **O que acontece se um funcionário alterar o ID de um chamado na URL?** A consulta inclui o `user_id` da sessão; se o chamado pertencer a outra pessoa, não será encontrado para aquele funcionário e a página retorna 404.
8. **Como prepared statements ajudam a prevenir SQL Injection?** Mantêm o comando SQL separado dos valores enviados pelo usuário, tratando esses valores como dados e não como parte executável da consulta.
9. **Qual é a finalidade de um token CSRF?** Garantir que uma requisição que altera dados foi enviada a partir de um formulário da sessão legítima, dificultando ações forjadas por outro site.
10. **Como sua aplicação impede que um funcionário se torne administrador?** O cadastro público não lê o campo `perfil`; grava explicitamente `funcionario`. O administrador é criado pelo script de inicialização executado no terminal.
11. **Por que a validação de formulários no front-end não é suficiente?** Porque o navegador pode ser manipulado e requisições podem ser enviadas sem a interface. A validação obrigatória precisa ocorrer no servidor.
12. **Como você garante que o logout encerra a sessão?** O logout exige POST e CSRF, limpa os dados de sessão, expira o cookie e chama `session_destroy()`.
13. **Qual vulnerabilidade a IA identificou durante a auditoria?** Nesta revisão foram identificados problemas de integração/estrutura: funções do domínio não eram carregadas pelo bootstrap, a listagem administrativa estava incompleta e o CSS apontava para um caminho inexistente. Isso não deve ser apresentado como uma vulnerabilidade de segurança confirmada.
14. **Qual decisão sugerida pela IA você precisou revisar ou modificar?** Resposta pessoal: descreva uma sugestão que você efetivamente revisou durante o desenvolvimento. Não invente uma decisão que não ocorreu.
15. **Como você demonstraria que o controle de acesso funciona corretamente?** Entraria como Carlos e tentaria acessar um chamado de Mariana e uma rota administrativa; ambas as tentativas devem ser bloqueadas no servidor. Depois repetiria com o administrador e verificaria que ele acessa os chamados permitidos.

**Atenção:** use estas respostas como roteiro de estudo e adapte a 13 e a 14 ao que você realmente observou e fez no projeto. Você precisa conseguir explicar cada decisão com suas próprias palavras.
