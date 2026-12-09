SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS equipamentosDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE equipamentosDB;

CREATE TABLE IF NOT EXISTS equipamento (
    id_equipamento INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    quantidade INT,
    marca VARCHAR(100),
    valor DECIMAL (10,2) NOT NULL,
    descricao VARCHAR (255),
    classe VARCHAR(100),
    imagem VARCHAR(255),
    tipo ENUM('venda','aluguel') NOT NULL DEFAULT 'venda'   -- venda: "valor" é o preço | aluguel: "valor" é a diária
);

CREATE TABLE IF NOT EXISTS produto_cliente (
    id_produtoc INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    foto VARCHAR(255),
    quantidade INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    classe VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(120) NOT NULL,
    data_nascimento DATE NOT NULL,
    email VARCHAR(255),
    telefone VARCHAR(15),
    cep VARCHAR(8) NOT NULL,
    cidade VARCHAR(35) NOT NULL,
    estado VARCHAR(2) NOT NULL
);

CREATE TABLE IF NOT EXISTS pedido (
    id_pedido INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    valor_total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
);

CREATE TABLE IF NOT EXISTS itens_pedido (
    id_item INT PRIMARY KEY AUTO_INCREMENT,
    id_pedido INT NOT NULL,
    id_produtoc INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido),
    FOREIGN KEY (id_produtoc) REFERENCES produto_cliente(id_produtoc)
);

CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Aluguéis de equipamentos (tipo = 'aluguel'). "quantidade" do equipamento = unidades que a loja tem para alugar.
CREATE TABLE IF NOT EXISTS aluguel (
    id_aluguel INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    id_equipamento INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    data_inicio DATE NOT NULL,          -- dia da retirada
    data_fim DATE NOT NULL,             -- último dia de uso (devolução)
    dias INT NOT NULL,
    valor_diaria DECIMAL(10,2) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    status ENUM('reservado','em_uso','devolvido','cancelado') NOT NULL DEFAULT 'reservado',
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_equipamento) REFERENCES equipamento(id_equipamento)
);
