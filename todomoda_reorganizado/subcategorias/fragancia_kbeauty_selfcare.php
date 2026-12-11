<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "fragancia_kbeauty_selfcare";
$titulo = "Fragancia, K-Beauty y Self-Care";
$imagen = "img/fragancia_kbeauty_selfcare.png";
$columnas = ["categoria" => "Categoría", "producto" => "Producto"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
