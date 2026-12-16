-- EJEMPLO: crear una categoria nueva llamada Perfumes.
-- Ejecutar en phpMyAdmin, dentro de la base de datos todomoda.
-- La tabla debe conservar los campos comunes para que PHP pueda mostrarla.

CREATE TABLE perfumes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_catalogo INT NOT NULL,
    id_etiqueta INT NULL,
    producto VARCHAR(100) NOT NULL,
    aroma VARCHAR(100),
    precio INT NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    FOREIGN KEY (id_catalogo) REFERENCES catalogo_general(id),
    FOREIGN KEY (id_etiqueta) REFERENCES etiquetas_caracteristicas(id)
);

-- Registrar la categoria. El nombre del archivo se usa como nombre de tabla.
INSERT INTO catalogo_general (subcategoria, archivo)
VALUES ('Perfumes', 'perfumes.php');

-- Agregar un producto de ejemplo.
INSERT INTO perfumes (id_catalogo, id_etiqueta, producto, aroma, precio, stock)
SELECT id, NULL, 'Perfume de vainilla', 'Vainilla', 12000, 8
FROM catalogo_general WHERE archivo = 'perfumes.php';

-- Despues de ejecutar esto, actualizar la pagina de inicio.
-- La categoria se abre desde el catalogo y muestra sus columnas automaticamente.
-- Creas un archivo:

--perfumes.php
-- y dentro pones algo parecido a:

<?php
$tabla = "perfumes";
include "categoria_generica.php";
?>

-- o el código que utilicen las demás categorías.
-- cambiar el color específico del botón 

<button class="btn-rosa">Comprar</button>

.btn-rosa {
    background-color: #ff4da6;  
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
}