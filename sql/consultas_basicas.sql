-- Consultas básicas de SQL para estudo

-- Selecionar todos os clientes
SELECT * FROM clientes;

-- Selecionar nome e e-mail dos clientes ativos
SELECT nome, email
FROM clientes
WHERE ativo = 1;

-- Contar quantos pedidos foram realizados em 2024
SELECT COUNT(*) AS total_pedidos_2024
FROM pedidos
WHERE YEAR(data_pedido) = 2024;
