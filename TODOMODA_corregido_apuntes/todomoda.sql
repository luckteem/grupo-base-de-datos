-- GUÍA DE LECTURA: Crea la base de datos TODOMODA, sus tablas, relaciones, datos iniciales y procedimientos almacenados.
-- Los comentarios SQL comienzan con dos guiones y no modifican las consultas.
-- Base de datos TODOMODA - Nivel Principiante (SQL básico y directo)
-- Crea la base de datos si todavía no existe y define la codificación de caracteres.
CREATE DATABASE IF NOT EXISTS todomoda CHARACTER SET utf8mb4;
-- Selecciona la base de datos sobre la que se ejecutarán las instrucciones siguientes.
USE todomoda;

-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS compras;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS carrito;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS accesorios;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS seccion_infantil;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS carteras_mochilas;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS biyuteria;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS accesorios_pelo;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS cinturones;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS make_up;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS fragancia_kbeauty_selfcare;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS papeleria_libro_giftcard;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS invierno_botellas_loncheras;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS peluches_tazas;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS catalogo_general;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS etiquetas_caracteristicas;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS marcas_colaboracion;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS sugerencias_regalo;
-- Elimina la tabla indicada si existe. ATENCIÓN: al ejecutar el script se borran los datos anteriores de esa tabla.
DROP TABLE IF EXISTS usuarios;

-- ---------- Tablas padre ----------

-- Crea la tabla usuarios y define las columnas y relaciones que almacenará.
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'cliente'
);

-- Crea la tabla catalogo_general y define las columnas y relaciones que almacenará.
CREATE TABLE catalogo_general (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subcategoria VARCHAR(100),
    archivo VARCHAR(100)
);

-- Crea la tabla etiquetas_caracteristicas y define las columnas y relaciones que almacenará.
CREATE TABLE etiquetas_caracteristicas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashtag VARCHAR(50)
);

-- Crea la tabla marcas_colaboracion y define las columnas y relaciones que almacenará.
CREATE TABLE marcas_colaboracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(100),
    coleccion VARCHAR(100)
);

-- Crea la tabla sugerencias_regalo y define las columnas y relaciones que almacenará.
CREATE TABLE sugerencias_regalo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    para_quien VARCHAR(100),
    idea VARCHAR(100)
);

-- ---------- Subcatálogos ----------

-- Crea la tabla accesorios y define las columnas y relaciones que almacenará.
CREATE TABLE accesorios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    tipo VARCHAR(100),
    color VARCHAR(50),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla seccion_infantil y define las columnas y relaciones que almacenará.
CREATE TABLE seccion_infantil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    personaje VARCHAR(100),
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla carteras_mochilas y define las columnas y relaciones que almacenará.
CREATE TABLE carteras_mochilas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    modelo VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla biyuteria y define las columnas y relaciones que almacenará.
CREATE TABLE biyuteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    material VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla accesorios_pelo y define las columnas y relaciones que almacenará.
CREATE TABLE accesorios_pelo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla cinturones y define las columnas y relaciones que almacenará.
CREATE TABLE cinturones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    talle VARCHAR(10),
    color VARCHAR(50),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla make_up y define las columnas y relaciones que almacenará.
CREATE TABLE make_up (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla fragancia_kbeauty_selfcare y define las columnas y relaciones que almacenará.
CREATE TABLE fragancia_kbeauty_selfcare (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    categoria VARCHAR(100),
    producto VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla papeleria_libro_giftcard y define las columnas y relaciones que almacenará.
CREATE TABLE papeleria_libro_giftcard (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    uso_tipo VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla invierno_botellas_loncheras y define las columnas y relaciones que almacenará.
CREATE TABLE invierno_botellas_loncheras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    temporada VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Crea la tabla peluches_tazas y define las columnas y relaciones que almacenará.
CREATE TABLE peluches_tazas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT,
    producto VARCHAR(100),
    personaje VARCHAR(100),
    precio INT,
    stock INT,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- ---------- TABLA CARRITO (SIN id autoincremental, exactamente como el ejemplo del profe) ----------
-- Crea la tabla carrito y define las columnas y relaciones que almacenará.
CREATE TABLE carrito (
    id INT NOT NULL,
    id_cliente INT NOT NULL,
    tabla_producto VARCHAR(60) NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    marca_detalle VARCHAR(100) NOT NULL,
    precio_unitario INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado DATETIME NOT NULL,
    PRIMARY KEY (id, id_cliente, tabla_producto, id_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
);

-- ---------- TABLA COMPRAS (todos los productos comprados juntos bajo el mismo id_compra) ----------
-- Crea la tabla compras y define las columnas y relaciones que almacenará.
CREATE TABLE compras (
    id_compra INT NOT NULL,
    id_cliente INT NOT NULL,
    tabla_producto VARCHAR(60) NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    marca_detalle VARCHAR(100) NOT NULL,
    precio_unitario INT NOT NULL,
    cantidad INT NOT NULL,
    subtotal INT NOT NULL,
    fecha_compra DATETIME NOT NULL,
    PRIMARY KEY (id_compra, id_cliente, tabla_producto, id_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
);

-- ---------- Datos iniciales ----------

-- Inserta registros iniciales en la tabla usuarios.
INSERT INTO usuarios (nombre, email, password, rol) VALUES
    ('Cliente Demo', 'cliente@todomoda.com', 'cliente123', 'cliente'),
    ('Admin TODOMODA', 'admin@todomoda.com', 'admin123', 'admin'),
    ('Maria', 'maria@todomoda.com', 'maria123', 'cliente');

-- Inserta registros iniciales en la tabla catalogo_general.
INSERT INTO catalogo_general (subcategoria, archivo) VALUES
    ('Accesorios', 'accesorios.php'),
    ('Sección Infantil', 'seccion_infantil.php'),
    ('Carteras y Mochilas', 'carteras_mochilas.php'),
    ('Biyutería', 'biyuteria.php'),
    ('Accesorios de Pelo', 'accesorios_pelo.php'),
    ('Cinturones', 'cinturones.php'),
    ('Make Up', 'make_up.php'),
    ('Fragancia, K-Beauty y Self-Care', 'fragancia_kbeauty_selfcare.php'),
    ('Papelería, Libros y Gift Card', 'papeleria_libro_giftcard.php'),
    ('Invierno, Botellas y Loncheras', 'invierno_botellas_loncheras.php'),
    ('Peluches y Tazas', 'peluches_tazas.php');

-- Inserta registros iniciales en la tabla etiquetas_caracteristicas.
INSERT INTO etiquetas_caracteristicas (hashtag) VALUES
    ('#Y2K'),
    ('#Coquette'),
    ('#Soft Girl'),
    ('#Kawaii'),
    ('#Aesthetic'),
    ('#Minimalista'),
    ('#Regalo'),
    ('#Escuela');

-- Inserta registros iniciales en la tabla marcas_colaboracion.
INSERT INTO marcas_colaboracion (marca, coleccion) VALUES
    ('Kitty', 'Hello Kitty'),
    ('Disney', 'Princesas'),
    ('Stitch', 'Lilo y Stitch'),
    ('Miffy', 'Miffy Friends'),
    ('Cinnamoroll', 'Sanrio'),
    ('Kuromi', 'Sanrio'),
    ('My Melody', 'Sanrio');

-- Inserta registros iniciales en la tabla sugerencias_regalo.
INSERT INTO sugerencias_regalo (para_quien, idea) VALUES
    ('Amiga', 'Kit Make Up'),
    ('Hermana', 'Peluches'),
    ('Mamá', 'Crema de manos'),
    ('Prima', 'Gift Card'),
    ('Mejor amiga', 'Set de anillos');

-- Inserta registros iniciales en la tabla accesorios.
INSERT INTO accesorios (id_catalogo, id_etiqueta, tipo, color, precio, stock) VALUES
    (1, 5, 'Cinturón', 'Negro', 4500, 12),
    (1, 2, 'Vincha', 'Rosa', 2500, 20),
    (1, 1, 'Lentes de sol', 'Rosa', 6000, 8),
    (1, 6, 'Gorra', 'Beige', 7000, 10),
    (1, 3, 'Pañuelo', 'Blanco', 3000, 15),
    (1, 4, 'Llavero', 'Celeste', 1800, 30),
    (1, 5, 'Paraguas', 'Transparente', 9000, 0);

-- Inserta registros iniciales en la tabla seccion_infantil.
INSERT INTO seccion_infantil (id_catalogo, id_etiqueta, personaje, producto, precio, stock) VALUES
    (2, 4, 'Stitch', 'Mochila', 18000, 6),
    (2, 4, 'Cinnamoroll', 'Cartuchera', 6500, 14),
    (2, 3, 'Miffy', 'Taza', 5000, 10),
    (2, 4, 'Stitch', 'Cartuchera', 6500, 9),
    (2, 2, 'Hello Kitty', 'Botella', 8500, 12),
    (2, 3, 'My Melody', 'Mochila', 17500, 4),
    (2, 4, 'Kuromi', 'Cuaderno', 4200, 25),
    (2, 8, 'Cinnamoroll', 'Set de stickers', 2200, 0);

-- Inserta registros iniciales en la tabla carteras_mochilas.
INSERT INTO carteras_mochilas (id_catalogo, id_etiqueta, modelo, precio, stock) VALUES
    (3, 6, 'Cartera Tote', 15000, 7),
    (3, 8, 'Mochila Escolar', 22000, 10),
    (3, 5, 'Bandolera Mini', 12000, 9),
    (3, 1, 'Riñonera', 9500, 6),
    (3, 2, 'Cartera Matelassé', 17500, 0),
    (3, 3, 'Mochila Transparente', 19000, 5),
    (3, 5, 'Cartera Baguette', 16000, 8);

-- Inserta registros iniciales en la tabla biyuteria.
INSERT INTO biyuteria (id_catalogo, id_etiqueta, producto, material, precio, stock) VALUES
    (4, 5, 'Aros', 'Acero', 3500, 25),
    (4, 2, 'Collares', 'Perlas', 4800, 15),
    (4, 5, 'Pulsera', 'Acero', 3200, 18),
    (4, 6, 'Anillo', 'Plata', 5500, 10),
    (4, 2, 'Aros', 'Perlas', 3900, 20),
    (4, 1, 'Collar Corazón', 'Acero', 4200, 12),
    (4, 3, 'Tobillera', 'Dorado', 2800, 0),
    (4, 4, 'Set de anillos', 'Plateado', 4600, 16);

-- Inserta registros iniciales en la tabla accesorios_pelo.
INSERT INTO accesorios_pelo (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
    (5, 5, 'Hebillas', 2000, 40),
    (5, 2, 'Vinchas', 2500, 22),
    (5, 4, 'Colitas', 1200, 60),
    (5, 2, 'Scrunchie de seda', 1800, 30),
    (5, 1, 'Pinza mariposa', 2200, 35),
    (5, 3, 'Cinta con lazo', 1500, 28),
    (5, 2, 'Hebilla de perlas', 2600, 0),
    (5, 4, 'Set de broches', 2900, 18);

-- Inserta registros iniciales en la tabla cinturones.
INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock) VALUES
    (6, 5, 'Cinturón clásico', 'S', 'Negro', 4500, 10),
    (6, 6, 'Cinturón clásico', 'M', 'Beige', 4500, 12),
    (6, 5, 'Cinturón clásico', 'L', 'Negro', 4800, 8),
    (6, 2, 'Cinturón con moño', 'S', 'Rosa', 5200, 6),
    (6, 1, 'Cinturón cadena', 'M', 'Plateado', 5800, 9),
    (6, 6, 'Cinturón trenzado', 'M', 'Marrón', 5000, 0),
    (6, 3, 'Cinturón fino', 'L', 'Blanco', 4200, 7);

-- Inserta registros iniciales en la tabla make_up.
INSERT INTO make_up (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
    (7, 2, 'Labial', 4500, 20),
    (7, 3, 'Rubor', 5000, 14),
    (7, 4, 'Brillo labial', 3200, 25),
    (7, 5, 'Delineador', 3800, 18),
    (7, 1, 'Máscara de pestañas', 4900, 16),
    (7, 3, 'Paleta de sombras', 6500, 9),
    (7, 6, 'Iluminador', 5400, 0),
    (7, 7, 'Kit Make Up', 12000, 5);

-- Inserta registros iniciales en la tabla fragancia_kbeauty_selfcare.
INSERT INTO fragancia_kbeauty_selfcare (id_catalogo, id_etiqueta, categoria, producto, precio, stock) VALUES
    (8, 3, 'Fragancia', 'Body Splash', 7500, 15),
    (8, 4, 'K-Beauty', 'Mascarilla', 2800, 40),
    (8, 3, 'Self-Care', 'Crema de manos', 3600, 22),
    (8, 2, 'Fragancia', 'Perfume Vainilla', 14000, 6),
    (8, 4, 'K-Beauty', 'Sérum facial', 9800, 10),
    (8, 3, 'Self-Care', 'Exfoliante labial', 3200, 17),
    (8, 5, 'Fragancia', 'Bruma corporal', 6900, 0),
    (8, 4, 'K-Beauty', 'Parches para ojos', 4500, 24);

-- Inserta registros iniciales en la tabla papeleria_libro_giftcard.
INSERT INTO papeleria_libro_giftcard (id_catalogo, id_etiqueta, producto, uso_tipo, precio, stock) VALUES
    (9, 4, 'Libro para colorear', 'Infantil', 4800, 14),
    (9, 8, 'Papelería Kitty', 'Escuela', 3500, 30),
    (9, 7, 'Gift Card', 'Regalo', 10000, 100),
    (9, 8, 'Cuaderno espiralado', 'Escuela', 3900, 26),
    (9, 5, 'Agenda 2027', 'Oficina', 8500, 11),
    (9, 4, 'Set de lapiceras', 'Escuela', 2900, 35),
    (9, 7, 'Gift Card', 'Regalo', 20000, 100),
    (9, 1, 'Stickers holográficos', 'Hobby', 1500, 0);

-- Inserta registros iniciales en la tabla invierno_botellas_loncheras.
INSERT INTO invierno_botellas_loncheras (id_catalogo, id_etiqueta, producto, temporada, precio, stock) VALUES
    (10, 6, 'Bufanda', 'Invierno', 8500, 12),
    (10, 6, 'Botella térmica', 'Todo el año', 11000, 16),
    (10, 4, 'Lonchera Stitch', 'Escuela', 13500, 7),
    (10, 2, 'Gorro de lana', 'Invierno', 6200, 10),
    (10, 3, 'Guantes de lana', 'Invierno', 4800, 0),
    (10, 4, 'Botella Hello Kitty', 'Todo el año', 9800, 13),
    (10, 4, 'Lonchera Miffy', 'Escuela', 13500, 5),
    (10, 5, 'Medias térmicas', 'Invierno', 3900, 21);

-- Inserta registros iniciales en la tabla peluches_tazas.
INSERT INTO peluches_tazas (id_catalogo, id_etiqueta, producto, personaje, precio, stock) VALUES
    (11, 4, 'Peluche', 'Cinnamoroll', 12500, 8),
    (11, 2, 'Taza', 'Hello Kitty', 6800, 15),
    (11, 3, 'Vaso térmico', 'Miffy', 9500, 9),
    (11, 4, 'Peluche', 'Stitch', 14500, 6),
    (11, 4, 'Taza', 'Kuromi', 6800, 0),
    (11, 2, 'Peluche', 'Hello Kitty', 13500, 10),
    (11, 4, 'Taza', 'Stitch', 6800, 12),
    (11, 3, 'Peluche', 'My Melody', 12800, 7);

-- ---------- STORED PROCEDURES SENCILLOS (solo IF / ELSEIF, INSERT, UPDATE, DELETE y SELECT) ----------

-- Cambia temporalmente el delimitador para poder declarar procedimientos almacenados.
DELIMITER //

DROP PROCEDURE IF EXISTS sp_validar_login//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_validar_login(
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255)
)
BEGIN
-- Consulta y devuelve los datos solicitados de la base de datos.
    SELECT id, nombre, rol
    FROM usuarios
    WHERE email = p_email AND password = p_password;
END//

DROP PROCEDURE IF EXISTS sp_registrar_usuario//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_registrar_usuario(
    IN p_nombre VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_password VARCHAR(255)
)
BEGIN
    IF EXISTS (SELECT id FROM usuarios WHERE email = p_email) THEN
-- Consulta y devuelve los datos solicitados de la base de datos.
        SELECT 0 AS ok;
    ELSE
-- Inserta registros iniciales en la tabla usuarios.
        INSERT INTO usuarios (nombre, email, password, rol)
        VALUES (p_nombre, p_email, p_password, 'cliente');
-- Consulta y devuelve los datos solicitados de la base de datos.
        SELECT 1 AS ok;
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_cambiar_password//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_cambiar_password(
    IN p_id_usuario INT,
    IN p_email VARCHAR(100),
    IN p_nueva_pass VARCHAR(255)
)
BEGIN
    IF p_id_usuario > 0 THEN
        UPDATE usuarios SET password = p_nueva_pass WHERE id = p_id_usuario;
-- Consulta y devuelve los datos solicitados de la base de datos.
        SELECT 1 AS ok;
    ELSEIF EXISTS (SELECT id FROM usuarios WHERE email = p_email) THEN
        UPDATE usuarios SET password = p_nueva_pass WHERE email = p_email;
-- Consulta y devuelve los datos solicitados de la base de datos.
        SELECT 1 AS ok;
    ELSE
-- Consulta y devuelve los datos solicitados de la base de datos.
        SELECT 0 AS ok;
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_agregar_registro//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_agregar_registro(
    IN p_tabla VARCHAR(60),
    IN p_etq INT,
    IN p_c1 VARCHAR(100),
    IN p_c2 VARCHAR(100),
    IN p_c3 VARCHAR(100),
    IN p_precio INT,
    IN p_stock INT
)
BEGIN
    DECLARE v_etq INT DEFAULT NULL;
    IF p_etq > 0 THEN
        SET v_etq = p_etq;
    END IF;

    IF p_tabla = 'accesorios' THEN
-- Inserta registros iniciales en la tabla accesorios.
        INSERT INTO accesorios (id_catalogo, id_etiqueta, tipo, color, precio, stock)
        VALUES (1, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'seccion_infantil' THEN
-- Inserta registros iniciales en la tabla seccion_infantil.
        INSERT INTO seccion_infantil (id_catalogo, id_etiqueta, personaje, producto, precio, stock)
        VALUES (2, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'carteras_mochilas' THEN
-- Inserta registros iniciales en la tabla carteras_mochilas.
        INSERT INTO carteras_mochilas (id_catalogo, id_etiqueta, modelo, precio, stock)
        VALUES (3, v_etq, p_c1, p_precio, p_stock);
    ELSEIF p_tabla = 'biyuteria' THEN
-- Inserta registros iniciales en la tabla biyuteria.
        INSERT INTO biyuteria (id_catalogo, id_etiqueta, producto, material, precio, stock)
        VALUES (4, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'accesorios_pelo' THEN
-- Inserta registros iniciales en la tabla accesorios_pelo.
        INSERT INTO accesorios_pelo (id_catalogo, id_etiqueta, producto, precio, stock)
        VALUES (5, v_etq, p_c1, p_precio, p_stock);
    ELSEIF p_tabla = 'cinturones' THEN
-- Inserta registros iniciales en la tabla cinturones.
        INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock)
        VALUES (6, v_etq, p_c1, p_c2, p_c3, p_precio, p_stock);
    ELSEIF p_tabla = 'make_up' THEN
-- Inserta registros iniciales en la tabla make_up.
        INSERT INTO make_up (id_catalogo, id_etiqueta, producto, precio, stock)
        VALUES (7, v_etq, p_c1, p_precio, p_stock);
    ELSEIF p_tabla = 'fragancia_kbeauty_selfcare' THEN
-- Inserta registros iniciales en la tabla fragancia_kbeauty_selfcare.
        INSERT INTO fragancia_kbeauty_selfcare (id_catalogo, id_etiqueta, categoria, producto, precio, stock)
        VALUES (8, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'papeleria_libro_giftcard' THEN
-- Inserta registros iniciales en la tabla papeleria_libro_giftcard.
        INSERT INTO papeleria_libro_giftcard (id_catalogo, id_etiqueta, producto, uso_tipo, precio, stock)
        VALUES (9, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'invierno_botellas_loncheras' THEN
-- Inserta registros iniciales en la tabla invierno_botellas_loncheras.
        INSERT INTO invierno_botellas_loncheras (id_catalogo, id_etiqueta, producto, temporada, precio, stock)
        VALUES (10, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'peluches_tazas' THEN
-- Inserta registros iniciales en la tabla peluches_tazas.
        INSERT INTO peluches_tazas (id_catalogo, id_etiqueta, producto, personaje, precio, stock)
        VALUES (11, v_etq, p_c1, p_c2, p_precio, p_stock);
    ELSEIF p_tabla = 'etiquetas_caracteristicas' THEN
-- Inserta registros iniciales en la tabla etiquetas_caracteristicas.
        INSERT INTO etiquetas_caracteristicas (hashtag) VALUES (p_c1);
    ELSEIF p_tabla = 'marcas_colaboracion' THEN
-- Inserta registros iniciales en la tabla marcas_colaboracion.
        INSERT INTO marcas_colaboracion (marca, coleccion) VALUES (p_c1, p_c2);
    ELSEIF p_tabla = 'sugerencias_regalo' THEN
-- Inserta registros iniciales en la tabla sugerencias_regalo.
        INSERT INTO sugerencias_regalo (para_quien, idea) VALUES (p_c1, p_c2);
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_actualizar_registro//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_actualizar_registro(
    IN p_tabla VARCHAR(60),
    IN p_id INT,
    IN p_etq INT,
    IN p_c1 VARCHAR(100),
    IN p_c2 VARCHAR(100),
    IN p_c3 VARCHAR(100),
    IN p_precio INT,
    IN p_stock INT
)
BEGIN
    DECLARE v_etq INT DEFAULT NULL;
    IF p_etq > 0 THEN
        SET v_etq = p_etq;
    END IF;

    IF p_tabla = 'accesorios' THEN
        UPDATE accesorios SET id_etiqueta = v_etq, tipo = p_c1, color = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'seccion_infantil' THEN
        UPDATE seccion_infantil SET id_etiqueta = v_etq, personaje = p_c1, producto = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'carteras_mochilas' THEN
        UPDATE carteras_mochilas SET id_etiqueta = v_etq, modelo = p_c1, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'biyuteria' THEN
        UPDATE biyuteria SET id_etiqueta = v_etq, producto = p_c1, material = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'accesorios_pelo' THEN
        UPDATE accesorios_pelo SET id_etiqueta = v_etq, producto = p_c1, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'cinturones' THEN
        UPDATE cinturones SET id_etiqueta = v_etq, producto = p_c1, talle = p_c2, color = p_c3, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'make_up' THEN
        UPDATE make_up SET id_etiqueta = v_etq, producto = p_c1, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'fragancia_kbeauty_selfcare' THEN
        UPDATE fragancia_kbeauty_selfcare SET id_etiqueta = v_etq, categoria = p_c1, producto = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'papeleria_libro_giftcard' THEN
        UPDATE papeleria_libro_giftcard SET id_etiqueta = v_etq, producto = p_c1, uso_tipo = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'invierno_botellas_loncheras' THEN
        UPDATE invierno_botellas_loncheras SET id_etiqueta = v_etq, producto = p_c1, temporada = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'peluches_tazas' THEN
        UPDATE peluches_tazas SET id_etiqueta = v_etq, producto = p_c1, personaje = p_c2, precio = p_precio, stock = p_stock WHERE id = p_id;
    ELSEIF p_tabla = 'etiquetas_caracteristicas' THEN
        UPDATE etiquetas_caracteristicas SET hashtag = p_c1 WHERE id = p_id;
    ELSEIF p_tabla = 'marcas_colaboracion' THEN
        UPDATE marcas_colaboracion SET marca = p_c1, coleccion = p_c2 WHERE id = p_id;
    ELSEIF p_tabla = 'sugerencias_regalo' THEN
        UPDATE sugerencias_regalo SET para_quien = p_c1, idea = p_c2 WHERE id = p_id;
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_eliminar_registro//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_eliminar_registro(
    IN p_tabla VARCHAR(60),
    IN p_id INT
)
BEGIN
    IF p_tabla = 'accesorios' THEN DELETE FROM accesorios WHERE id = p_id;
    ELSEIF p_tabla = 'seccion_infantil' THEN DELETE FROM seccion_infantil WHERE id = p_id;
    ELSEIF p_tabla = 'carteras_mochilas' THEN DELETE FROM carteras_mochilas WHERE id = p_id;
    ELSEIF p_tabla = 'biyuteria' THEN DELETE FROM biyuteria WHERE id = p_id;
    ELSEIF p_tabla = 'accesorios_pelo' THEN DELETE FROM accesorios_pelo WHERE id = p_id;
    ELSEIF p_tabla = 'cinturones' THEN DELETE FROM cinturones WHERE id = p_id;
    ELSEIF p_tabla = 'make_up' THEN DELETE FROM make_up WHERE id = p_id;
    ELSEIF p_tabla = 'fragancia_kbeauty_selfcare' THEN DELETE FROM fragancia_kbeauty_selfcare WHERE id = p_id;
    ELSEIF p_tabla = 'papeleria_libro_giftcard' THEN DELETE FROM papeleria_libro_giftcard WHERE id = p_id;
    ELSEIF p_tabla = 'invierno_botellas_loncheras' THEN DELETE FROM invierno_botellas_loncheras WHERE id = p_id;
    ELSEIF p_tabla = 'peluches_tazas' THEN DELETE FROM peluches_tazas WHERE id = p_id;
    ELSEIF p_tabla = 'etiquetas_caracteristicas' THEN DELETE FROM etiquetas_caracteristicas WHERE id = p_id;
    ELSEIF p_tabla = 'marcas_colaboracion' THEN DELETE FROM marcas_colaboracion WHERE id = p_id;
    ELSEIF p_tabla = 'sugerencias_regalo' THEN DELETE FROM sugerencias_regalo WHERE id = p_id;
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_agregar_al_carrito//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_agregar_al_carrito(
    IN p_id INT,
    IN p_id_cliente INT,
    IN p_tabla_producto VARCHAR(60),
    IN p_id_producto INT,
    IN p_nombre_producto VARCHAR(150),
    IN p_marca_detalle VARCHAR(100),
    IN p_precio_unitario INT,
    IN p_cantidad INT
)
BEGIN
    DECLARE v_cantidad_actual INT DEFAULT 0;

-- Consulta y devuelve los datos solicitados de la base de datos.
    SELECT cantidad INTO v_cantidad_actual
    FROM carrito
    WHERE id = p_id AND id_cliente = p_id_cliente AND tabla_producto = p_tabla_producto AND id_producto = p_id_producto;

    IF v_cantidad_actual > 0 THEN
        UPDATE carrito
        SET cantidad = v_cantidad_actual + p_cantidad, fecha_agregado = NOW()
        WHERE id = p_id AND id_cliente = p_id_cliente AND tabla_producto = p_tabla_producto AND id_producto = p_id_producto;
    ELSE
-- Inserta registros iniciales en la tabla carrito.
        INSERT INTO carrito (id, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, fecha_agregado)
        VALUES (p_id, p_id_cliente, p_tabla_producto, p_id_producto, p_nombre_producto, p_marca_detalle, p_precio_unitario, p_cantidad, NOW());
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_actualizar_carrito//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_actualizar_carrito(
    IN p_id INT,
    IN p_id_cliente INT,
    IN p_tabla_producto VARCHAR(60),
    IN p_id_producto INT,
    IN p_cantidad INT
)
BEGIN
    IF p_cantidad <= 0 THEN
        DELETE FROM carrito
        WHERE id = p_id AND id_cliente = p_id_cliente AND tabla_producto = p_tabla_producto AND id_producto = p_id_producto;
    ELSE
        UPDATE carrito
        SET cantidad = p_cantidad
        WHERE id = p_id AND id_cliente = p_id_cliente AND tabla_producto = p_tabla_producto AND id_producto = p_id_producto;
    END IF;
END//

DROP PROCEDURE IF EXISTS sp_eliminar_carrito//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_eliminar_carrito(
    IN p_id INT,
    IN p_id_cliente INT,
    IN p_tabla_producto VARCHAR(60),
    IN p_id_producto INT
)
BEGIN
    DELETE FROM carrito
    WHERE id = p_id AND id_cliente = p_id_cliente AND tabla_producto = p_tabla_producto AND id_producto = p_id_producto;
END//

DROP PROCEDURE IF EXISTS sp_confirmar_compra//
-- Declara un procedimiento almacenado que podrá ejecutarse desde PHP o MySQL.
CREATE PROCEDURE sp_confirmar_compra(
    IN p_id_carrito INT,
    IN p_id_cliente INT
)
BEGIN
    DECLARE v_nueva_compra INT DEFAULT 1;

-- Consulta y devuelve los datos solicitados de la base de datos.
    SELECT COALESCE(MAX(id_compra), 0) + 1 INTO v_nueva_compra FROM compras;

-- Inserta registros iniciales en la tabla compras.
    INSERT INTO compras (id_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, subtotal, fecha_compra)
-- Consulta y devuelve los datos solicitados de la base de datos.
    SELECT v_nueva_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, (precio_unitario * cantidad), NOW()
    FROM carrito
    WHERE id = p_id_carrito AND id_cliente = p_id_cliente;

    DELETE FROM carrito
    WHERE id = p_id_carrito AND id_cliente = p_id_cliente;

-- Consulta y devuelve los datos solicitados de la base de datos.
    SELECT v_nueva_compra AS id_compra;
END//

-- Cambia temporalmente el delimitador para poder declarar procedimientos almacenados.
DELIMITER ;
