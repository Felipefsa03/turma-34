-- schema.sql — banco da Padaria da Vila (Aula 20)
-- Execute no MySQL: mysql -u root -p < schema.sql
-- Depois configure DB_USER / DB_PASS no ambiente, se necessário.

CREATE DATABASE IF NOT EXISTS padaria
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE padaria;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_clientes_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clientes de teste migrados do antigo usuarios.php.
-- Bruno Nunes: e-mail bruno@padaria.com / senha 123456
INSERT IGNORE INTO clientes (nome, email, senha) VALUES
    ('Bruno Nunes', 'bruno@padaria.com', '$2y$12$to.s8GvgWy8Q5JLGz9NyEeMuzfxa8f89ViyqmsoKCSkqShHnvheyO'),
    ('Wagner', 'wagner@coude.io', '$2y$12$oyL6sbZMGq8z4QlG8gRIwOaEonTLk.MyKMhkA92/jRvpppfZIaCHq'),
    ('Luis Felipe de Araujo Lima', 'limalipe355@gmail.com', '$2y$12$a2D4QI1stqqwo7fpHj4Ioe599A6cyJJ6OcSsSa7PugFaP8NnmTtWu');
