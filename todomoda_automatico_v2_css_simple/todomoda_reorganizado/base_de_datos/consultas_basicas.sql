USE todomoda;

-- Ver todos los usuarios registrados
SELECT id, nombre, email, rol FROM usuarios;

-- Ver qué tiene cada usuario actualmente en su carrito
SELECT * FROM carrito;

-- Ver todas las compras realizadas por los usuarios
SELECT * FROM compras ORDER BY id_compra DESC;

-- Ver compras de un cliente específico (ejemplo id_cliente = 3)
SELECT * FROM compras WHERE id_cliente = 3;
