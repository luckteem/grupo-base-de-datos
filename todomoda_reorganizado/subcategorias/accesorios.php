<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "accesorios";
$titulo = "Accesorios";
$imagen = "img/Accesorios.png";
$columnas = ["tipo" => "Tipo", "color" => "Color"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
