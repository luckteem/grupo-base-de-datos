<?php
// GUÍA DE LECTURA: Abre la categoría Accesorios de Pelo reutilizando el motor común de categorías.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "render_categoria.php";
// Llama a la función común que genera la pantalla de esta subcategoría.
mostrarSubcategoria($con, "accesorios_pelo", "Accesorios de Pelo", "img/accesorios_pelo.png", ["producto" => "Producto"], $esAdmin);
