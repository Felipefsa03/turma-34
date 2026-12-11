-- schema.sql — projeto `produtos` (Aula 20)
-- Execute no MySQL: mysql -u root -p < schema.sql
-- Depois configure DB_USER / DB_PASS no ambiente, se necessário.

CREATE DATABASE IF NOT EXISTS loja_pdo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE loja_pdo;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados de teste dos slides (slide 5).
INSERT INTO produtos (nome, preco) VALUES
    ('Mouse', 49.90),
    ('Teclado', 129.90),
    ('Monitor', 899.90);
