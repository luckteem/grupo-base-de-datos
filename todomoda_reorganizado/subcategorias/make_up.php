<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "make_up";
$titulo = "Make Up";
$imagen = "img/make_up.png";
$columnas = ["producto" => "Producto"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
