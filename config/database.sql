-- Cria o banco de dados se ele não existir
CREATE DATABASE IF NOT EXISTS sgm_dev
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Seleciona o banco de dados para uso
USE sgm_dev;

-- Cria a tabela de colaboradores se ela não existir
CREATE TABLE IF NOT EXISTS colaboradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    nif VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- Exemplos de operações CRUD em SQL puro
-- ========================================

-- CREATE (Inserir novo colaborador)
-- -------------------------------
INSERT INTO colaboradores (nome, nif, email, senha) 
VALUES ('João Silva', '123456789', 'joao@email.com', '$2y$10$HxI0H9lGkE9P9MZ5kF7yQeAz');

-- READ (Selecionar colaboradores)
-- -------------------------------
-- Listar todos os colaboradores
SELECT * FROM colaboradores;

-- Buscar um colaborador específico
SELECT * FROM colaboradores WHERE id = 1;

-- Buscar por nome (usando LIKE)
SELECT * FROM colaboradores WHERE nome LIKE '%Silva%';

-- UPDATE (Atualizar colaborador)
-- -------------------------------
-- Atualizar todos os campos
UPDATE colaboradores 
SET nome = 'João Silva Jr',
    nif = '987654321',
    email = 'joao.jr@email.com',
    senha = '$2y$10$newHash'
WHERE id = 1;

-- Atualizar apenas alguns campos
UPDATE colaboradores 
SET nome = 'João Silva Jr',
    email = 'joao.jr@email.com'
WHERE id = 1;

-- DELETE (Remover colaborador)
-- -------------------------------
-- Remover um colaborador específico
DELETE FROM colaboradores WHERE id = 1;

-- Remover vários colaboradores
DELETE FROM colaboradores WHERE id IN (1, 2, 3);

-- ========================================
-- Consultas mais elaboradas (exemplos)
-- ========================================

-- Contar total de colaboradores
SELECT COUNT(*) as total FROM colaboradores;

-- Buscar colaboradores ordenados por nome
SELECT * FROM colaboradores ORDER BY nome ASC;

-- Buscar os 10 colaboradores mais recentes
SELECT * FROM colaboradores 
ORDER BY criado_em DESC 
LIMIT 10;

-- Buscar colaboradores criados hoje
SELECT * FROM colaboradores 
WHERE DATE(criado_em) = CURDATE();
