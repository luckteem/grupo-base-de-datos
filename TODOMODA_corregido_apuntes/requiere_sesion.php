<?php
// GUÍA DE LECTURA: Comprueba que exista una sesión válida antes de permitir el acceso a una página protegida.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye el archivo indicado una sola vez, evitando cargarlo repetidamente.
include_once "sesion_usuario.php";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!$sesionIniciada) {
    // Consulta información de la solicitud o del servidor web.
    $actual = basename($_SERVER["PHP_SELF"] ?? "index.php");
    // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
    header("Location: acceso_restringido.php?desde=" . urlencode($actual));
    // Detiene inmediatamente la ejecución del archivo PHP.
    exit;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
