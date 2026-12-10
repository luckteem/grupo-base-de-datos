-- GUÍA DE LECTURA: Contiene consultas SQL sencillas para revisar usuarios, carritos y compras desde MySQL.
-- Los comentarios SQL comienzan con dos guiones y no modifican las consultas.
-- Selecciona la base de datos sobre la que se ejecutarán las instrucciones siguientes.
USE todomoda;

-- Ver todos los usuarios registrados
-- Consulta y devuelve los datos solicitados de la base de datos.
SELECT id, nombre, email, rol FROM usuarios;

-- Ver qué tiene cada usuario actualmente en su carrito
-- Consulta y devuelve los datos solicitados de la base de datos.
SELECT * FROM carrito;

-- Ver todas las compras realizadas por los usuarios
-- Consulta y devuelve los datos solicitados de la base de datos.
SELECT * FROM compras ORDER BY id_compra DESC;

-- Ver compras de un cliente específico (ejemplo id_cliente = 3)
-- Consulta y devuelve los datos solicitados de la base de datos.
SELECT * FROM compras WHERE id_cliente = 3;
