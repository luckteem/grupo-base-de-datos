<?php
// GUÍA DE LECTURA: Este archivo cierra la sesión actual y redirige a la pantalla correspondiente.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Inicia o recupera la sesión para conservar datos del usuario entre páginas.
session_start();
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
$_SESSION = [];
// Destruye la sesión actual.
session_destroy();
// Redirige el navegador hacia otra página.
header("Location: acceso_restringido.php");
// Detiene la ejecución del archivo para que no continúe el código.
exit;
