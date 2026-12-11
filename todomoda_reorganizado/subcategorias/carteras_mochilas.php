<?php
// Página de la categoría. Solo define los datos; el dibujo lo hace render_categoria.php
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

$tabla = "carteras_mochilas";
$titulo = "Carteras y Mochilas";
$imagen = "img/carteras_mochilas.png";
$columnas = ["modelo" => "Modelo"];
$claseTabla = "table-striped bg-white";

include $raiz . "logica/render_categoria.php";
