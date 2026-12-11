<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "invierno_botellas_loncheras";
$titulo = "Invierno, Botellas y Loncheras";
$imagen = "img/invierno_botellas_loncheras.png";
$columnas = ["producto" => "Producto", "temporada" => "Temporada"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
