<?php
// GUÍA DE LECTURA: Abre la categoría Make Up reutilizando el motor común de categorías.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "render_categoria.php";
// Llama a la función común que genera la pantalla de esta subcategoría.
mostrarSubcategoria($con, "make_up", "Make Up", "img/make_up.png", ["producto" => "Producto"], $esAdmin);
