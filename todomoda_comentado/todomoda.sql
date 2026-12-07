-- Base de datos TODOMODA - Nivel Principiante (SQL básico y directo)
-- SET indica los nuevos valores; CREATE DATABASE crea la base
CREATE DATABASE IF NOT EXISTS todomoda CHARACTER SET utf8mb4;
-- USE elige la base
USE todomoda;

-- DROP elimina una estructura
DROP TABLE IF EXISTS compras;
-- DROP elimina una estructura
DROP TABLE IF EXISTS carrito;
-- DROP elimina una estructura
DROP TABLE IF EXISTS accesorios;
-- DROP elimina una estructura
DROP TABLE IF EXISTS seccion_infantil;
-- DROP elimina una estructura
DROP TABLE IF EXISTS carteras_mochilas;
-- DROP elimina una estructura
DROP TABLE IF EXISTS biyuteria;
-- DROP elimina una estructura
DROP TABLE IF EXISTS accesorios_pelo;
-- DROP elimina una estructura
DROP TABLE IF EXISTS cinturones;
-- DROP elimina una estructura
DROP TABLE IF EXISTS make_up;
-- DROP elimina una estructura
DROP TABLE IF EXISTS fragancia_kbeauty_selfcare;
-- DROP elimina una estructura
DROP TABLE IF EXISTS papeleria_libro_giftcard;
-- DROP elimina una estructura
DROP TABLE IF EXISTS invierno_botellas_loncheras;
-- DROP elimina una estructura
DROP TABLE IF EXISTS peluches_tazas;
-- DROP elimina una estructura
DROP TABLE IF EXISTS catalogo_general;
-- DROP elimina una estructura
DROP TABLE IF EXISTS etiquetas_caracteristicas;
-- DROP elimina una estructura
DROP TABLE IF EXISTS marcas_colaboracion;
-- DROP elimina una estructura
DROP TABLE IF EXISTS sugerencias_regalo;
-- DROP elimina una estructura
DROP TABLE IF EXISTS usuarios;

-- ---------- Tablas padre ----------

-- CREATE TABLE crea una tabla
CREATE TABLE usuarios (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- VARCHAR es texto; NOT NULL es obligatorio
    nombre VARCHAR(100) NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    email VARCHAR(100) NOT NULL UNIQUE,
-- VARCHAR es texto; NOT NULL es obligatorio
    password VARCHAR(255) NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    rol VARCHAR(20) NOT NULL DEFAULT 'cliente'
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE catalogo_general (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- VARCHAR es texto
    subcategoria VARCHAR(100),
-- VARCHAR es texto
    archivo VARCHAR(100)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE etiquetas_caracteristicas (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- VARCHAR es texto
    hashtag VARCHAR(50)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE marcas_colaboracion (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- VARCHAR es texto
    marca VARCHAR(100),
-- VARCHAR es texto
    coleccion VARCHAR(100)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE sugerencias_regalo (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- VARCHAR es texto
    para_quien VARCHAR(100),
-- VARCHAR es texto
    idea VARCHAR(100)
-- continuación: columnas, datos o cierre de la instrucción
);

-- ---------- Subcatálogos ----------

-- CREATE TABLE crea una tabla
CREATE TABLE accesorios (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    tipo VARCHAR(100),
-- VARCHAR es texto
    color VARCHAR(50),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE seccion_infantil (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    personaje VARCHAR(100),
-- VARCHAR es texto
    producto VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE carteras_mochilas (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    modelo VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE biyuteria (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- VARCHAR es texto
    material VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE accesorios_pelo (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE cinturones (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- VARCHAR es texto
    talle VARCHAR(10),
-- VARCHAR es texto
    color VARCHAR(50),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE make_up (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE fragancia_kbeauty_selfcare (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    categoria VARCHAR(100),
-- VARCHAR es texto
    producto VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE papeleria_libro_giftcard (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- VARCHAR es texto
    uso_tipo VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE invierno_botellas_loncheras (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- VARCHAR es texto
    temporada VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- CREATE TABLE crea una tabla
CREATE TABLE peluches_tazas (
-- PRIMARY KEY identifica cada fila sin repetir; INT es número entero
    id INT AUTO_INCREMENT PRIMARY KEY,
-- INT es número entero; NOT NULL es obligatorio
    id_catalogo INT NOT NULL,
-- INT es número entero
    id_etiqueta INT,
-- VARCHAR es texto
    producto VARCHAR(100),
-- VARCHAR es texto
    personaje VARCHAR(100),
-- INT es número entero
    precio INT,
-- INT es número entero
    stock INT,
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- ---------- TABLA CARRITO (SIN id autoincremental, exactamente como el ejemplo del profe) ----------
-- CREATE TABLE crea una tabla
CREATE TABLE carrito (
-- INT es número entero; NOT NULL es obligatorio
    id INT NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    id_cliente INT NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    tabla_producto VARCHAR(60) NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    id_producto INT NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    nombre_producto VARCHAR(150) NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    marca_detalle VARCHAR(100) NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    precio_unitario INT NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    cantidad INT NOT NULL DEFAULT 1,
-- DATETIME es fecha y hora; NOT NULL es obligatorio
    fecha_agregado DATETIME NOT NULL,
-- PRIMARY KEY identifica cada fila sin repetir
    PRIMARY KEY (id, id_cliente, tabla_producto, id_producto),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- ---------- TABLA COMPRAS (todos los productos comprados juntos bajo el mismo id_compra) ----------
-- CREATE TABLE crea una tabla
CREATE TABLE compras (
-- INT es número entero; NOT NULL es obligatorio
    id_compra INT NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    id_cliente INT NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    tabla_producto VARCHAR(60) NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    id_producto INT NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    nombre_producto VARCHAR(150) NOT NULL,
-- VARCHAR es texto; NOT NULL es obligatorio
    marca_detalle VARCHAR(100) NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    precio_unitario INT NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    cantidad INT NOT NULL,
-- INT es número entero; NOT NULL es obligatorio
    subtotal INT NOT NULL,
-- DATETIME es fecha y hora; NOT NULL es obligatorio
    fecha_compra DATETIME NOT NULL,
-- PRIMARY KEY identifica cada fila sin repetir
    PRIMARY KEY (id_compra, id_cliente, tabla_producto, id_producto),
-- FOREIGN KEY conecta con otra tabla
    FOREIGN KEY (id_cliente) REFERENCES usuarios(id)
-- continuación: columnas, datos o cierre de la instrucción
);

-- ---------- Datos iniciales ----------

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO usuarios (nombre, email, password, rol) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    ('Cliente Demo', 'cliente@todomoda.com', 'cliente123', 'cliente'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Admin TODOMODA', 'admin@todomoda.com', 'admin123', 'admin'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Maria', 'maria@todomoda.com', 'maria123', 'cliente');

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO catalogo_general (subcategoria, archivo) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    ('Accesorios', 'accesorios.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Sección Infantil', 'seccion_infantil.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Carteras y Mochilas', 'carteras_mochilas.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Biyutería', 'biyuteria.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Accesorios de Pelo', 'accesorios_pelo.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Cinturones', 'cinturones.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Make Up', 'make_up.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Fragancia, K-Beauty y Self-Care', 'fragancia_kbeauty_selfcare.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Papelería, Libros y Gift Card', 'papeleria_libro_giftcard.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Invierno, Botellas y Loncheras', 'invierno_botellas_loncheras.php'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Peluches y Tazas', 'peluches_tazas.php');

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO etiquetas_caracteristicas (hashtag) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    ('#Y2K'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Coquette'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Soft Girl'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Kawaii'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Aesthetic'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Minimalista'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Regalo'),
-- continuación: columnas, datos o cierre de la instrucción
    ('#Escuela');

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO marcas_colaboracion (marca, coleccion) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    ('Kitty', 'Hello Kitty'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Disney', 'Princesas'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Stitch', 'Lilo y Stitch'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Miffy', 'Miffy Friends'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Cinnamoroll', 'Sanrio'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Kuromi', 'Sanrio'),
-- continuación: columnas, datos o cierre de la instrucción
    ('My Melody', 'Sanrio');

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO sugerencias_regalo (para_quien, idea) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    ('Amiga', 'Kit Make Up'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Hermana', 'Peluches'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Mamá', 'Crema de manos'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Prima', 'Gift Card'),
-- continuación: columnas, datos o cierre de la instrucción
    ('Mejor amiga', 'Set de anillos');

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO accesorios (id_catalogo, id_etiqueta, tipo, color, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (1, 5, 'Cinturón', 'Negro', 4500, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 2, 'Vincha', 'Rosa', 2500, 20),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 1, 'Lentes de sol', 'Rosa', 6000, 8),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 6, 'Gorra', 'Beige', 7000, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 3, 'Pañuelo', 'Blanco', 3000, 15),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 4, 'Llavero', 'Celeste', 1800, 30),
-- continuación: columnas, datos o cierre de la instrucción
    (1, 5, 'Paraguas', 'Transparente', 9000, 0);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO seccion_infantil (id_catalogo, id_etiqueta, personaje, producto, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (2, 4, 'Stitch', 'Mochila', 18000, 6),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 4, 'Cinnamoroll', 'Cartuchera', 6500, 14),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 3, 'Miffy', 'Taza', 5000, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 4, 'Stitch', 'Cartuchera', 6500, 9),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 2, 'Hello Kitty', 'Botella', 8500, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 3, 'My Melody', 'Mochila', 17500, 4),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 4, 'Kuromi', 'Cuaderno', 4200, 25),
-- continuación: columnas, datos o cierre de la instrucción
    (2, 8, 'Cinnamoroll', 'Set de stickers', 2200, 0);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO carteras_mochilas (id_catalogo, id_etiqueta, modelo, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (3, 6, 'Cartera Tote', 15000, 7),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 8, 'Mochila Escolar', 22000, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 5, 'Bandolera Mini', 12000, 9),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 1, 'Riñonera', 9500, 6),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 2, 'Cartera Matelassé', 17500, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 3, 'Mochila Transparente', 19000, 5),
-- continuación: columnas, datos o cierre de la instrucción
    (3, 5, 'Cartera Baguette', 16000, 8);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO biyuteria (id_catalogo, id_etiqueta, producto, material, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (4, 5, 'Aros', 'Acero', 3500, 25),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 2, 'Collares', 'Perlas', 4800, 15),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 5, 'Pulsera', 'Acero', 3200, 18),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 6, 'Anillo', 'Plata', 5500, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 2, 'Aros', 'Perlas', 3900, 20),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 1, 'Collar Corazón', 'Acero', 4200, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 3, 'Tobillera', 'Dorado', 2800, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (4, 4, 'Set de anillos', 'Plateado', 4600, 16);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO accesorios_pelo (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (5, 5, 'Hebillas', 2000, 40),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 2, 'Vinchas', 2500, 22),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 4, 'Colitas', 1200, 60),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 2, 'Scrunchie de seda', 1800, 30),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 1, 'Pinza mariposa', 2200, 35),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 3, 'Cinta con lazo', 1500, 28),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 2, 'Hebilla de perlas', 2600, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (5, 4, 'Set de broches', 2900, 18);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO cinturones (id_catalogo, id_etiqueta, producto, talle, color, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (6, 5, 'Cinturón clásico', 'S', 'Negro', 4500, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 6, 'Cinturón clásico', 'M', 'Beige', 4500, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 5, 'Cinturón clásico', 'L', 'Negro', 4800, 8),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 2, 'Cinturón con moño', 'S', 'Rosa', 5200, 6),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 1, 'Cinturón cadena', 'M', 'Plateado', 5800, 9),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 6, 'Cinturón trenzado', 'M', 'Marrón', 5000, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (6, 3, 'Cinturón fino', 'L', 'Blanco', 4200, 7);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO make_up (id_catalogo, id_etiqueta, producto, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (7, 2, 'Labial', 4500, 20),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 3, 'Rubor', 5000, 14),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 4, 'Brillo labial', 3200, 25),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 5, 'Delineador', 3800, 18),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 1, 'Máscara de pestañas', 4900, 16),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 3, 'Paleta de sombras', 6500, 9),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 6, 'Iluminador', 5400, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (7, 7, 'Kit Make Up', 12000, 5);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO fragancia_kbeauty_selfcare (id_catalogo, id_etiqueta, categoria, producto, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (8, 3, 'Fragancia', 'Body Splash', 7500, 15),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 4, 'K-Beauty', 'Mascarilla', 2800, 40),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 3, 'Self-Care', 'Crema de manos', 3600, 22),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 2, 'Fragancia', 'Perfume Vainilla', 14000, 6),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 4, 'K-Beauty', 'Sérum facial', 9800, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 3, 'Self-Care', 'Exfoliante labial', 3200, 17),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 5, 'Fragancia', 'Bruma corporal', 6900, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (8, 4, 'K-Beauty', 'Parches para ojos', 4500, 24);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO papeleria_libro_giftcard (id_catalogo, id_etiqueta, producto, uso_tipo, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (9, 4, 'Libro para colorear', 'Infantil', 4800, 14),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 8, 'Papelería Kitty', 'Escuela', 3500, 30),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 7, 'Gift Card', 'Regalo', 10000, 100),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 8, 'Cuaderno espiralado', 'Escuela', 3900, 26),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 5, 'Agenda 2027', 'Oficina', 8500, 11),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 4, 'Set de lapiceras', 'Escuela', 2900, 35),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 7, 'Gift Card', 'Regalo', 20000, 100),
-- continuación: columnas, datos o cierre de la instrucción
    (9, 1, 'Stickers holográficos', 'Hobby', 1500, 0);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO invierno_botellas_loncheras (id_catalogo, id_etiqueta, producto, temporada, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (10, 6, 'Bufanda', 'Invierno', 8500, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 6, 'Botella térmica', 'Todo el año', 11000, 16),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 4, 'Lonchera Stitch', 'Escuela', 13500, 7),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 2, 'Gorro de lana', 'Invierno', 6200, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 3, 'Guantes de lana', 'Invierno', 4800, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 4, 'Botella Hello Kitty', 'Todo el año', 9800, 13),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 4, 'Lonchera Miffy', 'Escuela', 13500, 5),
-- continuación: columnas, datos o cierre de la instrucción
    (10, 5, 'Medias térmicas', 'Invierno', 3900, 21);

-- INSERT INTO añade un registro; VALUES son los datos a guardar
INSERT INTO peluches_tazas (id_catalogo, id_etiqueta, producto, personaje, precio, stock) VALUES
-- continuación: columnas, datos o cierre de la instrucción
    (11, 4, 'Peluche', 'Cinnamoroll', 12500, 8),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 2, 'Taza', 'Hello Kitty', 6800, 15),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 3, 'Vaso térmico', 'Miffy', 9500, 9),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 4, 'Peluche', 'Stitch', 14500, 6),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 4, 'Taza', 'Kuromi', 6800, 0),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 2, 'Peluche', 'Hello Kitty', 13500, 10),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 4, 'Taza', 'Stitch', 6800, 12),
-- continuación: columnas, datos o cierre de la instrucción
    (11, 3, 'Peluche', 'My Melody', 12800, 7);

-- ---------- STORED PROCEDURES SENCILLOS (solo INSERT, UPDATE, DELETE y SELECT básicos) ----------

-- continuación: columnas, datos o cierre de la instrucción
DELIMITER $$

-- DROP elimina una estructura
DROP PROCEDURE IF EXISTS sp_agregar_al_carrito$$
-- procedimiento guardado
CREATE PROCEDURE sp_agregar_al_carrito(
-- INT es número entero
    IN p_id INT,
-- INT es número entero
    IN p_id_cliente INT,
-- VARCHAR es texto
    IN p_tabla_producto VARCHAR(60),
-- INT es número entero
    IN p_id_producto INT,
-- VARCHAR es texto
    IN p_nombre_producto VARCHAR(150),
-- VARCHAR es texto
    IN p_marca_detalle VARCHAR(100),
-- INT es número entero
    IN p_precio_unitario INT,
-- INT es número entero
    IN p_cantidad INT
-- continuación: columnas, datos o cierre de la instrucción
)
-- continuación: columnas, datos o cierre de la instrucción
BEGIN
-- INT es número entero
    DECLARE v_cantidad_actual INT DEFAULT 0;

-- SELECT lee datos
    SELECT cantidad INTO v_cantidad_actual
-- FROM indica la tabla
    FROM carrito
-- WHERE filtra cuáles
    WHERE id = p_id
-- continuación: columnas, datos o cierre de la instrucción
      AND id_cliente = p_id_cliente
-- continuación: columnas, datos o cierre de la instrucción
      AND tabla_producto = p_tabla_producto
-- continuación: columnas, datos o cierre de la instrucción
      AND id_producto = p_id_producto;

-- continuación: columnas, datos o cierre de la instrucción
    IF v_cantidad_actual > 0 THEN
-- UPDATE modifica registros
        UPDATE carrito
-- SET indica los nuevos valores
        SET cantidad = v_cantidad_actual + p_cantidad,
-- continuación: columnas, datos o cierre de la instrucción
            fecha_agregado = NOW()
-- WHERE filtra cuáles
        WHERE id = p_id
-- continuación: columnas, datos o cierre de la instrucción
          AND id_cliente = p_id_cliente
-- continuación: columnas, datos o cierre de la instrucción
          AND tabla_producto = p_tabla_producto
-- continuación: columnas, datos o cierre de la instrucción
          AND id_producto = p_id_producto;
-- continuación: columnas, datos o cierre de la instrucción
    ELSE
-- INSERT INTO añade un registro
        INSERT INTO carrito (
-- continuación: columnas, datos o cierre de la instrucción
            id,
-- continuación: columnas, datos o cierre de la instrucción
            id_cliente,
-- continuación: columnas, datos o cierre de la instrucción
            tabla_producto,
-- continuación: columnas, datos o cierre de la instrucción
            id_producto,
-- continuación: columnas, datos o cierre de la instrucción
            nombre_producto,
-- continuación: columnas, datos o cierre de la instrucción
            marca_detalle,
-- continuación: columnas, datos o cierre de la instrucción
            precio_unitario,
-- continuación: columnas, datos o cierre de la instrucción
            cantidad,
-- continuación: columnas, datos o cierre de la instrucción
            fecha_agregado
-- continuación: columnas, datos o cierre de la instrucción
        )
-- VALUES son los datos a guardar
        VALUES (
-- continuación: columnas, datos o cierre de la instrucción
            p_id,
-- continuación: columnas, datos o cierre de la instrucción
            p_id_cliente,
-- continuación: columnas, datos o cierre de la instrucción
            p_tabla_producto,
-- continuación: columnas, datos o cierre de la instrucción
            p_id_producto,
-- continuación: columnas, datos o cierre de la instrucción
            p_nombre_producto,
-- continuación: columnas, datos o cierre de la instrucción
            p_marca_detalle,
-- continuación: columnas, datos o cierre de la instrucción
            p_precio_unitario,
-- continuación: columnas, datos o cierre de la instrucción
            p_cantidad,
-- continuación: columnas, datos o cierre de la instrucción
            NOW()
-- continuación: columnas, datos o cierre de la instrucción
        );
-- continuación: columnas, datos o cierre de la instrucción
    END IF;
-- continuación: columnas, datos o cierre de la instrucción
END$$

-- DROP elimina una estructura
DROP PROCEDURE IF EXISTS sp_confirmar_compra$$
-- procedimiento guardado
CREATE PROCEDURE sp_confirmar_compra(
-- INT es número entero
    IN p_id_carrito INT,
-- INT es número entero
    IN p_id_cliente INT
-- continuación: columnas, datos o cierre de la instrucción
)
-- continuación: columnas, datos o cierre de la instrucción
BEGIN
-- INT es número entero
    DECLARE v_nueva_compra INT DEFAULT 1;

    -- 1. Calculamos el siguiente número de compra (1, 2, 3...)
-- SELECT lee datos; MAX busca el mayor
    SELECT COALESCE(MAX(id_compra), 0) + 1
-- continuación: columnas, datos o cierre de la instrucción
    INTO v_nueva_compra
-- FROM indica la tabla
    FROM compras;

    -- 2. Pasamos todas las filas del carrito a la tabla compras con el mismo id_compra
-- INSERT INTO añade un registro
    INSERT INTO compras (
-- continuación: columnas, datos o cierre de la instrucción
        id_compra,
-- continuación: columnas, datos o cierre de la instrucción
        id_cliente,
-- continuación: columnas, datos o cierre de la instrucción
        tabla_producto,
-- continuación: columnas, datos o cierre de la instrucción
        id_producto,
-- continuación: columnas, datos o cierre de la instrucción
        nombre_producto,
-- continuación: columnas, datos o cierre de la instrucción
        marca_detalle,
-- continuación: columnas, datos o cierre de la instrucción
        precio_unitario,
-- continuación: columnas, datos o cierre de la instrucción
        cantidad,
-- continuación: columnas, datos o cierre de la instrucción
        subtotal,
-- continuación: columnas, datos o cierre de la instrucción
        fecha_compra
-- continuación: columnas, datos o cierre de la instrucción
    )
-- SELECT lee datos
    SELECT
-- continuación: columnas, datos o cierre de la instrucción
        v_nueva_compra,
-- continuación: columnas, datos o cierre de la instrucción
        id_cliente,
-- continuación: columnas, datos o cierre de la instrucción
        tabla_producto,
-- continuación: columnas, datos o cierre de la instrucción
        id_producto,
-- continuación: columnas, datos o cierre de la instrucción
        nombre_producto,
-- continuación: columnas, datos o cierre de la instrucción
        marca_detalle,
-- continuación: columnas, datos o cierre de la instrucción
        precio_unitario,
-- continuación: columnas, datos o cierre de la instrucción
        cantidad,
-- continuación: columnas, datos o cierre de la instrucción
        (precio_unitario * cantidad),
-- continuación: columnas, datos o cierre de la instrucción
        NOW()
-- FROM indica la tabla
    FROM carrito
-- WHERE filtra cuáles
    WHERE id = p_id_carrito
-- continuación: columnas, datos o cierre de la instrucción
      AND id_cliente = p_id_cliente;

    -- 3. Borramos esos productos del carrito
-- DELETE borra registros; FROM indica la tabla
    DELETE FROM carrito
-- WHERE filtra cuáles
    WHERE id = p_id_carrito
-- continuación: columnas, datos o cierre de la instrucción
      AND id_cliente = p_id_cliente;

-- SELECT lee datos
    SELECT v_nueva_compra AS id_compra;
-- continuación: columnas, datos o cierre de la instrucción
END$$

-- continuación: columnas, datos o cierre de la instrucción
DELIMITER ;
