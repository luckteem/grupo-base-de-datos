<?php
// aquí empieza el código PHP
// session_start(): abre la sesión
session_start();
// $_SESSION: datos que se recuerdan del usuario entre páginas
$_SESSION = [];
// session_destroy(): cierra la sesión
session_destroy();
// header("Location: ..."): redirige a otra página
header("Location: acceso_restringido.php");
// exit: detiene el programa
exit;
