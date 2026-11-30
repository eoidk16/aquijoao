CREATE DATABASE IF NOT EXISTS crud_contatos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE crud_contatos;

CREATE TABLE IF NOT EXISTS contatos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telefone VARCHAR(20) DEFAULT NULL,
  cidade VARCHAR(60) DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO contatos (nome, email, telefone, cidade) VALUES
('Maria Silva', 'maria@email.com', '(11) 91234-5678', 'São Paulo'),
('João Souza', 'joao@email.com', '(19) 99876-5432', 'Campinas');
