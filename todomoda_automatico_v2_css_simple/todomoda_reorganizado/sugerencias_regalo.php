<?php
// Página simple. Solo define los datos; el dibujo lo hace render_lista.php
$raiz = "";
include $raiz . "logica/requiere_sesion.php";

$tabla = "sugerencias_regalo";
$titulo = "Sugerencias de Regalo";
$columnas = ["para_quien" => "Para quién", "idea" => "Idea"];

include $raiz . "logica/render_lista.php";
