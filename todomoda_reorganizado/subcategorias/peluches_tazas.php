<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "peluches_tazas";
$titulo = "Peluches y Tazas";
$imagen = "img/peluches_tazas.png";
$columnas = ["producto" => "Producto", "personaje" => "Personaje"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
