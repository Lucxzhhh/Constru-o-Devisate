-- ============================================================
-- Dados de exemplo (OPCIONAL) — rode depois de banco_de_dados.sql
-- Serve só para o site e o dashboard não ficarem vazios.
-- As fotos estão na pasta imagens/ do projeto.
-- ============================================================
SET NAMES utf8mb4;
USE equipamentosDB;

-- Para COMPRAR
INSERT INTO equipamento (nome, quantidade, marca, valor, descricao, classe, imagem, tipo) VALUES
('Furadeira de Impacto 650W',        25, 'Black+Decker', 349.90, 'Furadeira com função de impacto, ideal para concreto e alvenaria.', 'Ferramentas Elétricas', 'imagens/furadeira-de-impacto.jpg', 'venda'),
('Martelo Demolidor 1.200W',          8, '',            1280.00, 'Martelo demolidor profissional para demolições leves e médias.', 'Ferramentas Elétricas', 'imagens/martelo-demolidor-1200w.jpg', 'venda'),
('Serra Circular 7¼" 1.800W',        12, 'Makita',       529.00, 'Serra circular com base de alumínio e disco para madeira.', 'Ferramentas Elétricas', 'imagens/serra-circular.jpg', 'venda'),
('Kit Ferramentas Manuais 42 pçs',   40, 'Tramontina',   189.90, 'Maleta com chaves, alicates e soquetes para uso geral.', 'Ferramentas Manuais', 'imagens/kit-ferramentas-42pcs.webp', 'venda'),
('Conjunto de Chaves de Fenda 12 pçs',60, 'Gedore',       79.90, 'Chaves de fenda e Phillips com cabo emborrachado.', 'Ferramentas Manuais', 'imagens/conjunto-chaves-12pcs.webp', 'venda'),
('Alicate Universal 8"',             80, 'Tramontina',    42.50, 'Alicate universal forjado com cabo isolado.', 'Ferramentas Manuais', 'imagens/alicate-8.jpg', 'venda'),
('Suporte de Ferramentas de Parede',  3, 'Vonder',       149.00, 'Painel de aço reforçado para organizar a oficina.', 'Organização', 'imagens/suporte-de-ferramentas-parede.jpg', 'venda'),
('Martelo de Unha 500g',             50, 'Vonder',        34.90, 'Martelo de unha com cabo de fibra.', 'Ferramentas Manuais', 'imagens/martelo-unha-500g.jpg', 'venda');

-- Para ALUGAR ("valor" = diária, "quantidade" = unidades que a loja tem)
INSERT INTO equipamento (nome, quantidade, marca, valor, descricao, classe, imagem, tipo) VALUES
('Betoneira 400L',            2, 'Menegotti', 90.00,  'Betoneira com motor elétrico, ideal para misturar concreto e argamassa na obra. Valor da diária.', 'Máquinas', 'imagens/betoneira-aluguel.jpg', 'aluguel'),
('Gerador a Gasolina 3.000W', 3, 'Nagano',   120.00,  'Gerador portátil a gasolina, com saídas 110V e 220V. Valor da diária (sem combustível).', 'Máquinas', 'imagens/gerador-energia-aluguel.jpg', 'aluguel');

INSERT INTO cliente (nome, data_nascimento, email, telefone, cep, cidade, estado) VALUES
('Maria Souza',   '1990-05-12', 'maria@email.com',   '11987654321', '07010000', 'Guarulhos', 'SP'),
('João Pereira',  '1985-11-03', 'joao@email.com',    '11912345678', '01310100', 'São Paulo', 'SP'),
('Ana Lima',      '1998-02-20', 'ana@email.com',     '19998887766', '13015000', 'Campinas',  'SP');

INSERT INTO produto_cliente (nome, foto, quantidade, preco, classe) VALUES
('Furadeira de Impacto 650W', NULL, 1, 349.90, 'Ferramentas Elétricas'),
('Alicate Universal 8"',      NULL, 2,  42.50, 'Ferramentas Manuais'),
('Kit Ferramentas Manuais 42 pçs', NULL, 1, 189.90, 'Ferramentas Manuais'),
('Serra Circular 7¼" 1.800W', NULL, 1, 529.00, 'Ferramentas Elétricas'),
('Furadeira de Impacto 650W', NULL, 1, 349.90, 'Ferramentas Elétricas');

INSERT INTO pedido (id_cliente, data_pedido, valor_total) VALUES
(1, '2026-09-10 10:00:00', 434.90),
(2, '2026-10-05 15:30:00', 189.90),
(3, '2026-11-20 09:10:00', 529.00),
(1, '2026-12-01 18:45:00', 349.90);

INSERT INTO itens_pedido (id_pedido, id_produtoc, quantidade, preco_unitario) VALUES
(1, 1, 1, 349.90), (1, 2, 2, 42.50), (2, 3, 1, 189.90), (3, 4, 1, 529.00), (4, 5, 1, 349.90);

-- Aluguéis de exemplo (as datas acompanham o dia de hoje, para sempre fazer sentido)
INSERT INTO aluguel (id_cliente, id_equipamento, quantidade, data_inicio, data_fim, dias, valor_diaria, valor_total, status) VALUES
(2, 9,  1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 4, 90.00,  360.00, 'em_uso'),
(3, 10, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 3, 120.00, 360.00, 'reservado'),
(1, 9,  1, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 18 DAY), 3, 90.00, 270.00, 'devolvido');
