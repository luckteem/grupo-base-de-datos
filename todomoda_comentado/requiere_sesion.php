<?php
// aquí empieza el código PHP
// include_once: trae otro archivo una sola vez
include_once "sesion_usuario.php";
// if: ejecuta solo si la condición es verdadera; $sesionIniciada: verdadero si hay sesión abierta
if (!$sesionIniciada) {
    // basename(): deja solo el nombre del archivo; ?? usa lo de la derecha si no existe lo de la izquierda; $actual: nombre de la página actual; $_SERVER: información del servidor y del pedido
    $actual = basename($_SERVER["PHP_SELF"] ?? "index.php");
    // header("Location: ..."): redirige a otra página; urlencode(): prepara texto para una URL; $actual: nombre de la página actual
    header("Location: acceso_restringido.php?desde=" . urlencode($actual));
    // exit: detiene el programa
    exit;
// cierra el bloque o la lista abierta arriba
}
