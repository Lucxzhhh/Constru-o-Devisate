-- ============================================================
-- Para quem JÁ tinha importado o banco antigo (sem aluguel).
-- Importe este arquivo no phpMyAdmin (banco equipamentosDB) UMA vez.
-- Quem está começando do zero NÃO precisa dele: use banco_de_dados.sql.
-- (XAMPP usa MariaDB, que aceita "IF NOT EXISTS" no ALTER. Se o seu for
--  MySQL puro e der erro de "coluna duplicada", é só ignorar.)
-- ============================================================
SET NAMES utf8mb4;
USE equipamentosDB;

ALTER TABLE equipamento
    ADD COLUMN IF NOT EXISTS tipo ENUM('venda','aluguel') NOT NULL DEFAULT 'venda';

CREATE TABLE IF NOT EXISTS aluguel (
    id_aluguel INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    id_equipamento INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    dias INT NOT NULL,
    valor_diaria DECIMAL(10,2) NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL,
    status ENUM('reservado','em_uso','devolvido','cancelado') NOT NULL DEFAULT 'reservado',
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    FOREIGN KEY (id_equipamento) REFERENCES equipamento(id_equipamento)
);

-- (Opcional) Se você importou o dados_exemplo.sql antigo, isto coloca as fotos nos produtos de exemplo
-- e cadastra a betoneira e o gerador para aluguel.
UPDATE equipamento SET imagem='imagens/furadeira-de-impacto.jpg', marca='Black+Decker' WHERE nome='Furadeira de Impacto 650W' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/martelo-demolidor-1200w.jpg', marca='' WHERE nome='Martelo Demolidor 1.200W' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/serra-circular.jpg', marca='Makita' WHERE nome='Serra Circular 7¼" 1.800W' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/kit-ferramentas-42pcs.webp' WHERE nome='Kit Ferramentas Manuais 42 pçs' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/conjunto-chaves-12pcs.webp' WHERE nome='Conjunto de Chaves de Fenda 12 pçs' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/alicate-8.jpg' WHERE nome='Alicate Universal 8"' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/suporte-de-ferramentas-parede.jpg' WHERE nome='Suporte de Ferramentas de Parede' AND imagem IS NULL;
UPDATE equipamento SET imagem='imagens/martelo-unha-500g.jpg' WHERE nome='Martelo de Unha 500g' AND imagem IS NULL;

INSERT INTO equipamento (nome, quantidade, marca, valor, descricao, classe, imagem, tipo)
SELECT 'Betoneira 400L', 2, 'Menegotti', 90.00, 'Betoneira com motor elétrico, ideal para misturar concreto e argamassa na obra. Valor da diária.', 'Máquinas', 'imagens/betoneira-aluguel.jpg', 'aluguel'
WHERE NOT EXISTS (SELECT 1 FROM equipamento WHERE nome='Betoneira 400L');

INSERT INTO equipamento (nome, quantidade, marca, valor, descricao, classe, imagem, tipo)
SELECT 'Gerador a Gasolina 3.000W', 3, 'Nagano', 120.00, 'Gerador portátil a gasolina, com saídas 110V e 220V. Valor da diária (sem combustível).', 'Máquinas', 'imagens/gerador-energia-aluguel.jpg', 'aluguel'
WHERE NOT EXISTS (SELECT 1 FROM equipamento WHERE nome='Gerador a Gasolina 3.000W');
