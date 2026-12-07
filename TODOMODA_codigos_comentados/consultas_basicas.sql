-- GUÍA DE LECTURA: Este archivo contiene consultas para revisar usuarios, carrito y compras desde MySQL.
-- Los comentarios describen las instrucciones; no modifican los datos ni el funcionamiento del script.

-- Selecciona la base de datos sobre la que se ejecutarán las instrucciones siguientes.
USE todomoda;

-- Ver todos los usuarios registrados
-- Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
SELECT id, nombre, email, rol FROM usuarios;

-- Ver qué tiene cada usuario actualmente en su carrito
-- Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
SELECT * FROM carrito;

-- Ver todas las compras realizadas por los usuarios
-- Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
SELECT * FROM compras ORDER BY id_compra DESC;

-- Ver compras de un cliente específico (ejemplo id_cliente = 3)
-- Esta instrucción SQL inserta, modifica, elimina, consulta o ejecuta datos en la base de datos.
SELECT * FROM compras WHERE id_cliente = 3;
