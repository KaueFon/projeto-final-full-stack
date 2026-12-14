# Segurança — medidas e justificativas

| ID | Controle previsto | Implementação no projeto |
|---|---|---|
| RS01 | Proteção de senhas | `password_hash()` no cadastro/seed e `password_verify()` no login; rehash quando necessário. |
| RS02 | Páginas privadas | `require_login()` valida a sessão no servidor e recarrega o usuário no banco. |
| RS03 | Permissões | `require_role()` protege rotas por perfil; verificações também ocorrem nas operações. |
| RS04 | SQL Injection | PDO, parâmetros vinculados e `ATTR_EMULATE_PREPARES=false`. |
| RS05 | XSS | `e()` aplica `htmlspecialchars` nas saídas dinâmicas; descrições usam escape antes de `nl2br`. |
| RS06 | IDOR | `find_ticket_for_user()` filtra por `user_id` para funcionários; UPDATE/DELETE repetem dono e status no WHERE. |
| RS07 | CSRF | Token aleatório na sessão, comparado com `hash_equals()` em operações POST. |
| RS08 | Sessão | Strict mode, cookies HttpOnly/SameSite, regeneração do ID após login e destruição no logout. HTTPS deve ser habilitado no ambiente publicado. |
| RS09 | Validação | Funções de validação no servidor verificam tamanho, formato e valores permitidos. |
| RS10 | Privilégios | Cadastro ignora qualquer `perfil` recebido e grava explicitamente `funcionario`; administrador é criado pelo seed CLI. |

## Limitações e cuidados operacionais
- O sistema deve ser servido por HTTPS fora do ambiente local.
- A aplicação deve usar usuário MySQL de privilégios mínimos, não `root` em produção.
- `config/.env` deve permanecer fora do Git e fora da raiz pública.
- O seed é de uso inicial: aborta se a tabela `users` já tiver registros e mostra senhas aleatórias apenas no terminal. Guarde-as com segurança.
- Não há nesta versão limitação de tentativas de login, auditoria de ações ou expiração por inatividade; são desafios adicionais do enunciado, não requisitos obrigatórios.
- A revisão estática do código não substitui os testes dinâmicos descritos em `TESTES.md`.
