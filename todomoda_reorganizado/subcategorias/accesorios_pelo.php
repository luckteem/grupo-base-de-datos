<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "accesorios_pelo";
$titulo = "Accesorios de Pelo";
$imagen = "img/accesorios_pelo.png";
$columnas = ["producto" => "Producto"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
