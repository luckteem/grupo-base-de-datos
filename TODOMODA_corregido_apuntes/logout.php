<?php
// GUÍA DE LECTURA: Cierra la sesión actual y redirige a la pantalla de acceso.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Inicia o recupera la sesión para conservar los datos del usuario entre páginas.
session_start();
// Lee o actualiza un dato guardado en la sesión del usuario.
$_SESSION = [];
// Destruye la sesión actual y elimina sus datos del servidor.
session_destroy();
// Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
header("Location: acceso_restringido.php");
// Detiene inmediatamente la ejecución del archivo PHP.
exit;
