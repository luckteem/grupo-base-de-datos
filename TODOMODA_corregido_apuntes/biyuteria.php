<?php
// GUÍA DE LECTURA: Abre la categoría Biyutería y define los campos propios que se muestran para sus productos.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "render_categoria.php";
// Llama a la función común que genera la pantalla de esta subcategoría.
mostrarSubcategoria($con, "biyuteria", "Biyutería", "img/biyuteria.png", ["producto" => "Producto", "material" => "Material"], $esAdmin);
