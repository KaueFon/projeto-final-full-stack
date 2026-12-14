# Prompts utilizados / roteiro de uso da IA

Este documento registra prompts de referência alinhados às etapas solicitadas na atividade. Ajuste-o para refletir literalmente os prompts efetivamente utilizados durante o desenvolvimento.

## 1. Planejamento
"Analise os requisitos do Sistema Seguro de Chamados. Organize um backlog priorizado, identifique dependências, proponha arquitetura PHP e MySQL e critérios de aceitação. Não escreva código antes de apresentar as decisões."

## 2. Modelagem
"Com base nos requisitos, modele as entidades users e tickets em MySQL. Justifique tipos, chaves primárias/estrangeiras, restrições e valores padrão. Gere schema SQL e seed com um administrador, dois funcionários e chamados fictícios."

## 3. Implementação incremental
"Implemente a próxima funcionalidade do backlog sem alterar o que já foi validado. Respeite PHP, MySQL, PDO e os requisitos RS01–RS10. Ao final, liste arquivos alterados e forneça passos de teste manual."

## 4. Auditoria
"Atue como auditor de segurança. Analise autenticação, autorização, SQL Injection, XSS, CSRF, IDOR, sessão e escalonamento de privilégios. Aponte falhas concretas com arquivo, gravidade e teste reproduzível. Não declare seguro sem evidências."

## 5. Correção e validação
"Corrija somente as falhas aprovadas, preserve as funcionalidades existentes e repita os testes afetados. Atualize a documentação para distinguir o que foi implementado, o que foi testado e o que permanece pendente."
