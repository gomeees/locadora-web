DROP DATABASE IF EXISTS locadora;
CREATE DATABASE locadora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE locadora;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    cpf CHAR(11) NOT NULL UNIQUE,
    data_nascimento DATE NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefone VARCHAR(20),
    ativo BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE filmes (
    id_filme INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    ano INT NOT NULL,
    diretor VARCHAR(255) NOT NULL,
    pais VARCHAR(100) NOT NULL,
    genero VARCHAR(50) NOT NULL,
    duracao_min INT NOT NULL,
    classificacao VARCHAR(5) NOT NULL,
    sinopse TEXT,
    imagem_url VARCHAR(255)
);

CREATE TABLE estantes (
    codigo VARCHAR(10) PRIMARY KEY,
    setor VARCHAR(50) NOT NULL
);

CREATE TABLE exemplares (
    id_exemplar INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT NOT NULL,
    estante_codigo VARCHAR(10) NOT NULL,
    midia ENUM('DVD', 'Blu-ray', 'VHS') NOT NULL,
    status ENUM('Disponível', 'Alugado', 'Vendido', 'Danificado') NOT NULL DEFAULT 'Disponível',
    diaria DECIMAL(10, 2) NOT NULL,
    preco_venda DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (filme_id) REFERENCES filmes(id_filme) ON DELETE CASCADE,
    FOREIGN KEY (estante_codigo) REFERENCES estantes(codigo)
);

CREATE TABLE locacoes (
    id_locacao INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    exemplar_id INT NOT NULL,
    data_retirada DATETIME NOT NULL,
    data_prevista_devolucao DATE NOT NULL,
    data_devolucao DATETIME NULL,
    valor_diaria DECIMAL(10, 2) NOT NULL,
    valor_multa DECIMAL(10, 2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(10, 2),
    pago BOOLEAN NOT NULL DEFAULT FALSE,
    forma_pagamento ENUM('Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito') NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id_cliente),
    FOREIGN KEY (exemplar_id) REFERENCES exemplares(id_exemplar) ON DELETE CASCADE
);

CREATE TABLE vendas (
    id_venda INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NULL,
    exemplar_id INT NOT NULL UNIQUE,
    data_venda DATETIME NOT NULL,
    valor DECIMAL(10, 2) NOT NULL,
    forma_pagamento ENUM('Dinheiro', 'Pix', 'Cartão de débito', 'Cartão de crédito') NOT NULL,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id_cliente),
    FOREIGN KEY (exemplar_id) REFERENCES exemplares(id_exemplar) ON DELETE CASCADE
);

INSERT INTO estantes (codigo, setor) VALUES
('A1', 'Terror'),
('A2', 'Terror'),
('B1', 'Ficção científica'),
('C1', 'Clássicos');

INSERT INTO filmes (titulo, ano, diretor, pais, genero, duracao_min, classificacao, sinopse, imagem_url) VALUES
('O Enigma de Outro Mundo', 1982, 'John Carpenter', 'Estados Unidos', 'Terror', 109, '18',
 'Na Antártida, uma equipe de pesquisadores encontra uma criatura alienígena capaz de assumir a forma de qualquer ser vivo.',
 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIiuQpaG3_xbfAcSeopJAWVBRI4y4_rZQfeNNMgg2FYw&s=10'),
('Mangue Negro', 2008, 'Rodrigo Aragão', 'Brasil', 'Terror', 105, '18',
 'Numa comunidade de catadores de caranguejo, os mortos começam a se levantar do mangue.',
 'https://m.media-amazon.com/images/M/MV5BZTcwMzY0MmEtYjMwNS00MGIwLTk5N2QtNTJjNjE5YWEyZjU3XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg'),
('[REC]', 2007, 'Jaume Balagueró', 'Espanha', 'Terror', 78, '16',
 'Uma repórter e seu cinegrafista ficam presos num prédio isolado durante um surto misterioso.',
 'https://upload.wikimedia.org/wikipedia/pt/4/4b/Rec_poster.jpg'),
('Psicose', 1960, 'Alfred Hitchcock', 'Estados Unidos', 'Suspense', 109, '14', NULL,
 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/76/Psycho_%281960%29_theatrical_poster_%28retouched%29.jpg/500px-Psycho_%281960%29_theatrical_poster_%28retouched%29.jpg');

INSERT INTO exemplares (filme_id, estante_codigo, midia, status, diaria, preco_venda) VALUES
(1, 'A1', 'DVD', 'Disponível', 8.50, 39.90),
(1, 'A1', 'Blu-ray', 'Alugado', 10.00, 59.90),
(1, 'A2', 'DVD', 'Vendido', 8.50, 39.90),
(1, 'C1', 'VHS', 'Danificado', 6.00, 25.00),
(2, 'A1', 'DVD', 'Disponível', 6.00, 29.90),
(3, 'A2', 'DVD', 'Disponível', 7.50, 34.90),
(3, 'A2', 'Blu-ray', 'Disponível', 9.00, 49.90),
(4, 'C1', 'DVD', 'Alugado', 7.00, 35.00);

INSERT INTO clientes (nome, cpf, data_nascimento, email, telefone) VALUES
('Ana Beatriz Souza', '12345678909', '1995-03-14', 'ana.souza@exemplo.com', '(47) 99999-1111'),
('Marcos Vinícius Rocha', '23456789092', '1988-08-02', 'marcos.rocha@exemplo.com', '(47) 99999-2222'),
('Carlos Eduardo Lima', '34567890175', '2000-11-21', 'carlos.lima@exemplo.com', '(47) 99999-3333'),
('Juliana Costa', '45678901249', '1992-05-09', 'juliana.costa@exemplo.com', '(47) 99999-4444'),
('Fernanda Ribeiro', '56789012303', '1999-01-30', 'fernanda.ribeiro@exemplo.com', '(47) 99999-5555');

INSERT INTO locacoes (cliente_id, exemplar_id, data_retirada, data_prevista_devolucao, data_devolucao,
                      valor_diaria, valor_multa, valor_total, pago, forma_pagamento) VALUES
(1, 2, NOW() - INTERVAL 2 DAY, CURDATE() + INTERVAL 1 DAY, NULL, 10.00, 0, 30.00, FALSE, NULL),
(2, 8, NOW() - INTERVAL 8 DAY, CURDATE() - INTERVAL 5 DAY, NULL, 7.00, 0, 21.00, FALSE, NULL),
(5, 6, NOW() - INTERVAL 14 DAY, CURDATE() - INTERVAL 12 DAY, NOW() - INTERVAL 12 DAY, 7.50, 0, 15.00, TRUE, 'Dinheiro');

INSERT INTO vendas (cliente_id, exemplar_id, data_venda, valor, forma_pagamento) VALUES
(NULL, 3, NOW() - INTERVAL 5 DAY, 39.90, 'Cartão de crédito');
