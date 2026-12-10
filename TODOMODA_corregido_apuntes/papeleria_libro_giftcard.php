<?php
// GUÍA DE LECTURA: Abre la categoría Papelería, Libros y Gift Card reutilizando el motor común de categorías.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "render_categoria.php";
// Llama a la función común que genera la pantalla de esta subcategoría.
mostrarSubcategoria($con, "papeleria_libro_giftcard", "Papelería, Libros y Gift Card", "img/papeleria_libro_giftcard.png", ["producto" => "Producto", "uso_tipo" => "Uso / Tipo"], $esAdmin);
