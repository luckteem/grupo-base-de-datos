<?php
// Página simple. Solo define los datos; el dibujo lo hace render_lista.php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";

$tabla = "etiquetas_caracteristicas";
$titulo = "Etiquetas Características";
$columnas = ["hashtag" => "Hashtag"];

include $raiz . "logica/render_lista.php";
