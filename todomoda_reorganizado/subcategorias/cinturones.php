<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "cinturones";
$titulo = "Cinturones";
$imagen = "img/Cinturones.png";
$columnas = ["producto" => "Producto", "talle" => "Talle", "color" => "Color"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
