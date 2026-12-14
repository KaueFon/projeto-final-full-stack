# TESTES.md
## Relatório de testes e auditoria de segurança

**Projeto:** Sistema de Chamados de Suporte  
**Tecnologias:** PHP, MySQL, PDO e HTML  
**Objetivo:** Verificar o funcionamento das funcionalidades e dos mecanismos de segurança da aplicação.

### 1. Acesso sem autenticação
**Procedimento:** Após realizar logout, foi tentado o acesso direto ao painel privado do funcionário.

**Resultado:** O sistema redirecionou o usuário para a página de login.

**Status:** APROVADO.

### 2. Credenciais inválidas
**Procedimento:** Foi realizada uma tentativa de login utilizando uma senha incorreta.

**Resultado:** O sistema apresentou mensagem de erro e impediu a autenticação.

**Status:** APROVADO.

### 3. Armazenamento de senhas
**Procedimento:** Foram inspecionados os registros da tabela de usuários no banco de dados.

**Resultado:** As senhas estavam armazenadas em formato de hash, sem exposição em texto puro.

**Status:** APROVADO.

### 4. Acesso a registros de terceiros (IDOR)
**Procedimento:** Utilizando a conta do funcionário Carlos, foi tentado o acesso a um chamado pertencente à funcionária Mariana, alterando o identificador do chamado.

**Resultado:** O sistema retornou erro 404 e impediu o acesso. O funcionário conseguiu visualizar normalmente seu próprio chamado.

**Status:** APROVADO.

### 5. Escalonamento de privilégios
**Procedimento:** Foi realizado o cadastro de um novo usuário e verificado seu perfil no banco de dados.

**Resultado:** O novo usuário recebeu automaticamente o perfil de funcionário, sem possibilidade de criação de um administrador pelo cadastro público.

**Status:** APROVADO.

### 6. Acesso administrativo indevido
**Procedimento:** Utilizando uma conta de funcionário, foi tentado o acesso direto à página administrativa de gerenciamento de chamados.

**Resultado:** O sistema retornou erro 404 e impediu o acesso.

**Status:** APROVADO.

### 7. Manipulação de status
**Procedimento:** Foi verificada a restrição de alteração de status para funcionários e a proteção da rota administrativa responsável pela atualização dos chamados.

**Resultado:** A alteração de status é restrita ao administrador por meio da verificação de perfil no back-end (`require_role('admin')`).

**Status:** APROVADO.

### 8. SQL Injection
**Procedimento:** Foi inserida uma sequência de teste SQL no campo de e-mail da tela de login.

**Resultado:** O sistema rejeitou a tentativa de autenticação. A análise do código também identificou o uso de consultas preparadas com PDO (`prepare()` e `execute()`).

**Status:** APROVADO.

### 9. Cross-Site Scripting (XSS)
**Procedimento:** Foi inserido o conteúdo `<script>alert('teste XSS')</script>` na descrição de um chamado.

**Resultado:** O conteúdo foi armazenado sem executar o JavaScript no navegador. A análise do código identificou o uso da função `e()` para escapar os dados antes da exibição.

**Status:** APROVADO.

### 10. CSRF
**Procedimento:** Foi removido o campo do token CSRF do formulário de exclusão e enviada a requisição sem o token.

**Resultado:** O servidor retornou erro 403, bloqueando a operação. O chamado permaneceu intacto.

**Status:** APROVADO.

### 11. Restrição de edição
**Procedimento:** Foi tentada a edição de um chamado em atendimento utilizando uma conta de funcionário. Também foi verificada a restrição de exclusão.

**Resultado:** O sistema impediu a edição e não disponibilizou a opção de exclusão na interface. A análise do arquivo `tickets/delete.php` confirmou a validação do status no servidor, com bloqueio por erro 403 para chamados que não estejam pendentes.

**Status:** APROVADO.

### 12. Encerramento da sessão
**Procedimento:** Foi realizado logout e, em seguida, tentado novamente o acesso a uma página privada.

**Resultado:** O sistema exigiu uma nova autenticação para permitir o acesso.

**Status:** APROVADO.

---

## Resultado geral da auditoria

| Resultado | Quantidade |
|---|---:|
| Aprovados | 12 |
| Reprovados | 0 |
| Não testados | 0 |
| **Total** | **12** |

## Conclusão

Os testes realizados demonstraram o funcionamento dos principais mecanismos de autenticação, autorização e proteção da aplicação.

Foram verificadas proteções contra acesso indevido, SQL Injection, XSS, CSRF, IDOR e escalonamento de privilégios, além das restrições de edição e exclusão de chamados conforme o perfil do usuário e o status do atendimento.

A auditoria contribuiu para validar o comportamento do sistema e identificar a importância de implementar as verificações de segurança no back-end, não dependendo apenas dos controles visuais da interface.

**Observação:** Os resultados registrados correspondem aos testes realizados e às verificações de código descritas neste documento.