<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "seccion_infantil";
$titulo = "Sección Infantil";
$imagen = "img/seccion_infantil.png";
$columnas = ["personaje" => "Personaje", "producto" => "Producto"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
