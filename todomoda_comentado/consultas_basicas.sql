-- USE elige la base
USE todomoda;

-- Ver todos los usuarios registrados
-- SELECT lee datos; FROM indica la tabla
SELECT id, nombre, email, rol FROM usuarios;

-- Ver qué tiene cada usuario actualmente en su carrito
-- SELECT lee datos; FROM indica la tabla
SELECT * FROM carrito;

-- Ver todas las compras realizadas por los usuarios
-- SELECT lee datos; FROM indica la tabla; ORDER BY ordena
SELECT * FROM compras ORDER BY id_compra DESC;

-- Ver compras de un cliente específico (ejemplo id_cliente = 3)
-- SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles
SELECT * FROM compras WHERE id_cliente = 3;
