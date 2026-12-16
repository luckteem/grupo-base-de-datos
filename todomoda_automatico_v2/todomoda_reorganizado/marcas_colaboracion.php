<?php
// Página simple. Solo define los datos; el dibujo lo hace render_lista.php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";

$tabla = "marcas_colaboracion";
$titulo = "Marcas de Colaboración";
$columnas = ["marca" => "Marca", "coleccion" => "Colección"];

include $raiz . "logica/render_lista.php";
