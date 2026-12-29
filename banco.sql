-- ============================================
-- BOLÃO COPA DO MUNDO 2026
-- ============================================

CREATE DATABASE IF NOT EXISTS bolao_copa_2026
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bolao_copa_2026;

-- ============================================
-- TABELA: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
  id       INT          NOT NULL AUTO_INCREMENT,
  nome     VARCHAR(100) NOT NULL,
  email    VARCHAR(150) NOT NULL UNIQUE,
  senha    VARCHAR(255) NOT NULL,
  criado_em DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABELA: participantes
-- ============================================
CREATE TABLE IF NOT EXISTS participantes (
  id        INT          NOT NULL AUTO_INCREMENT,
  nome      VARCHAR(100) NOT NULL,
  email     VARCHAR(150) NOT NULL UNIQUE,
  telefone  VARCHAR(20),
  criado_em DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABELA: jogos
-- ============================================
CREATE TABLE IF NOT EXISTS jogos (
  id            INT          NOT NULL AUTO_INCREMENT,
  selecao_casa  VARCHAR(60)  NOT NULL,
  selecao_fora  VARCHAR(60)  NOT NULL,
  data_jogo     DATETIME     NOT NULL,
  gols_casa     TINYINT      DEFAULT NULL,
  gols_fora     TINYINT      DEFAULT NULL,
  status        ENUM('agendado','em_andamento','finalizado') NOT NULL DEFAULT 'agendado',
  criado_em     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABELA: palpites
-- ============================================
CREATE TABLE IF NOT EXISTS palpites (
  id              INT     NOT NULL AUTO_INCREMENT,
  participante_id INT     NOT NULL,
  jogo_id         INT     NOT NULL,
  palpite_casa    TINYINT NOT NULL,
  palpite_fora    TINYINT NOT NULL,
  criado_em       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_palpite (participante_id, jogo_id),
  CONSTRAINT fk_palpite_participante
    FOREIGN KEY (participante_id) REFERENCES participantes(id) ON DELETE CASCADE,
  CONSTRAINT fk_palpite_jogo
    FOREIGN KEY (jogo_id) REFERENCES jogos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DADOS DE TESTE
-- ============================================

-- Senha: 123456  →  password_hash('123456', PASSWORD_BCRYPT)
INSERT INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@bolao.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Participantes
INSERT INTO participantes (nome, email, telefone) VALUES
('Carlos Silva',    'carlos@email.com',  '(11) 91234-5678'),
('Ana Souza',       'ana@email.com',     '(11) 92345-6789'),
('Roberto Lima',    'roberto@email.com', '(21) 93456-7890'),
('Fernanda Costa',  'fernanda@email.com','(31) 94567-8901'),
('Paulo Mendes',    'paulo@email.com',   '(41) 95678-9012');

-- Jogos
INSERT INTO jogos (selecao_casa, selecao_fora, data_jogo, gols_casa, gols_fora, status) VALUES
('Brasil',    'Argentina', '2026-06-15 16:00:00', 2, 1, 'finalizado'),
('França',    'Alemanha',  '2026-06-16 13:00:00', 1, 1, 'finalizado'),
('Espanha',   'Portugal',  '2026-06-17 19:00:00', NULL, NULL, 'agendado'),
('Inglaterra','Itália',    '2026-06-18 16:00:00', NULL, NULL, 'agendado'),
('Holanda',   'Bélgica',   '2026-06-19 13:00:00', NULL, NULL, 'agendado');

-- Palpites
INSERT INTO palpites (participante_id, jogo_id, palpite_casa, palpite_fora) VALUES
(1, 1, 2, 1), (1, 2, 2, 0), (1, 3, 1, 0),
(2, 1, 1, 0), (2, 2, 1, 1), (2, 3, 2, 1),
(3, 1, 3, 1), (3, 2, 0, 1), (3, 3, 0, 0),
(4, 1, 2, 1), (4, 2, 1, 1), (4, 3, 1, 2),
(5, 1, 1, 2), (5, 2, 2, 1), (5, 3, 1, 1);
