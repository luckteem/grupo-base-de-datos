<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "papeleria_libro_giftcard";
$titulo = "Papelería, Libros y Gift Card";
$imagen = "img/papeleria_libro_giftcard.png";
$columnas = ["producto" => "Producto", "uso_tipo" => "Uso / Tipo"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
