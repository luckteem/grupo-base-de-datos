<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "biyuteria";
$titulo = "Biyutería";
$imagen = "img/biyuteria.png";
$columnas = ["producto" => "Producto", "material" => "Material", "color" => "Color"];
$claseTabla = "table-warning table-striped";

include $raiz . "logica/render_categoria.php";
