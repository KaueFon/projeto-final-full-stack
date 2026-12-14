-- =====================================================================
-- Sistema Seguro de Chamados - criação do banco de dados
-- Compatível com MariaDB 10.4 (XAMPP)
-- Execute no phpMyAdmin (aba SQL) ou: mysql -u root < sql/schema.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS chamados
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE chamados;

-- ---------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,  -- bcrypt hoje; 255 acomoda algoritmos futuros
  perfil        ENUM('funcionario','admin') NOT NULL DEFAULT 'funcionario',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),    -- RF01: e-mail único (collation ci = sem distinção de caixa)
  CONSTRAINT ck_users_nome_nao_vazio CHECK (CHAR_LENGTH(TRIM(nome)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- tickets
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tickets (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    INT UNSIGNED NOT NULL,
  titulo     VARCHAR(150) NOT NULL,
  descricao  TEXT NOT NULL,
  categoria  ENUM('hardware','software','rede','outros') NOT NULL,
  prioridade ENUM('baixa','media','alta') NOT NULL DEFAULT 'media',
  status     ENUM('pendente','em_atendimento','resolvido') NOT NULL DEFAULT 'pendente',
  resposta   TEXT NULL,                 -- NULL até o administrador responder
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_tickets_user (user_id),       -- acelera "meus chamados" e a checagem de dono (IDOR)
  KEY idx_tickets_status (status),      -- acelera os contadores do painel
  CONSTRAINT fk_tickets_user FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT ck_tickets_titulo_nao_vazio CHECK (CHAR_LENGTH(TRIM(titulo)) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- OPCIONAL (recomendado): usuário de banco com privilégios mínimos.
-- A aplicação não deve rodar como root. Troque a senha antes de executar
-- e use o mesmo valor em config/.env.
-- ---------------------------------------------------------------------
-- CREATE USER 'chamados_app'@'localhost' IDENTIFIED BY 'TROQUE_ESTA_SENHA';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON chamados.* TO 'chamados_app'@'localhost';
-- FLUSH PRIVILEGES;
