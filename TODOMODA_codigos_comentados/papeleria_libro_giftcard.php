<?php
// GUÍA DE LECTURA: Este archivo abre una categoría concreta. Primero exige una sesión, luego carga la función común render_categoria.php y la llama con el nombre de tabla, título, imagen y campos propios de esa categoría.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "requiere_sesion.php";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "render_categoria.php";
mostrarSubcategoria($con, "papeleria_libro_giftcard", "Papelería, Libros y Gift Card", "img/papeleria_libro_giftcard.png", ["producto" => "Producto", "uso_tipo" => "Uso / Tipo"], $esAdmin);
