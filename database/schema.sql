CREATE DATABASE IF NOT EXISTS urna_didatica
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE urna_didatica;

CREATE TABLE usuarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    perfil ENUM('ADMIN') NOT NULL DEFAULT 'ADMIN',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE eleicoes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(140) NOT NULL,
    descricao TEXT NOT NULL,
    status ENUM('RASCUNHO', 'EM_ANDAMENTO', 'ENCERRADA') NOT NULL DEFAULT 'RASCUNHO',
    data_inicio DATETIME NULL,
    data_fim DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE partidos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    sigla VARCHAR(12) NOT NULL UNIQUE,
    numero SMALLINT UNSIGNED NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE candidatos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    numero SMALLINT UNSIGNED NOT NULL,
    cargo VARCHAR(80) NOT NULL,
    foto VARCHAR(255) NULL,
    partido_id BIGINT UNSIGNED NOT NULL,
    eleicao_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_candidato_numero_eleicao UNIQUE (eleicao_id, numero),
    CONSTRAINT uq_candidato_eleicao_id UNIQUE (eleicao_id, id),
    CONSTRAINT fk_candidato_partido FOREIGN KEY (partido_id) REFERENCES partidos(id),
    CONSTRAINT fk_candidato_eleicao FOREIGN KEY (eleicao_id) REFERENCES eleicoes(id)
) ENGINE=InnoDB;

CREATE TABLE eleitores (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identificador VARCHAR(40) NOT NULL,
    nome VARCHAR(120) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    status ENUM('ATIVO', 'BLOQUEADO') NOT NULL DEFAULT 'ATIVO',
    votou BOOLEAN NOT NULL DEFAULT FALSE,
    eleicao_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_eleitor_identificador_eleicao UNIQUE (eleicao_id, identificador),
    CONSTRAINT uq_eleitor_eleicao_id UNIQUE (eleicao_id, id),
    CONSTRAINT fk_eleitor_eleicao FOREIGN KEY (eleicao_id) REFERENCES eleicoes(id)
) ENGINE=InnoDB;

CREATE TABLE votos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    eleicao_id BIGINT UNSIGNED NOT NULL,
    eleitor_id BIGINT UNSIGNED NOT NULL,
    candidato_id BIGINT UNSIGNED NULL,
    tipo ENUM('VALIDO', 'BRANCO', 'NULO') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_voto_eleitor_eleicao UNIQUE (eleicao_id, eleitor_id),
    CONSTRAINT fk_voto_eleicao FOREIGN KEY (eleicao_id) REFERENCES eleicoes(id),
    CONSTRAINT fk_voto_eleitor_eleicao FOREIGN KEY (eleicao_id, eleitor_id)
        REFERENCES eleitores(eleicao_id, id),
    CONSTRAINT fk_voto_candidato_eleicao FOREIGN KEY (eleicao_id, candidato_id)
        REFERENCES candidatos(eleicao_id, id),
    CONSTRAINT ck_voto_candidato_tipo CHECK (
        (tipo = 'VALIDO' AND candidato_id IS NOT NULL) OR
        (tipo IN ('BRANCO', 'NULO') AND candidato_id IS NULL)
    )
) ENGINE=InnoDB;

CREATE INDEX idx_eleicoes_status ON eleicoes(status);
CREATE INDEX idx_candidatos_eleicao ON candidatos(eleicao_id);
CREATE INDEX idx_votos_eleicao_tipo ON votos(eleicao_id, tipo);
