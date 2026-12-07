<?php
// GUÍA DE LECTURA: Este archivo protege las páginas privadas: si no hay una sesión válida, redirige a la pantalla de acceso restringido.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye otro archivo una sola vez para reutilizar su código sin duplicarlo.
include_once "sesion_usuario.php";
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if (!$sesionIniciada) {
// Consulta información que el servidor proporciona sobre la solicitud actual.
    $actual = basename($_SERVER["PHP_SELF"] ?? "index.php");
// Redirige el navegador hacia otra página.
    header("Location: acceso_restringido.php?desde=" . urlencode($actual));
// Detiene la ejecución del archivo para que no continúe el código.
    exit;
}
