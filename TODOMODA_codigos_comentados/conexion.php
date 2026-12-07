<?php
// GUÍA DE LECTURA: Este archivo abre la conexión entre PHP y la base de datos MySQL. La variable $con se reutiliza en las demás páginas.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Abre la conexión con MySQL y guarda el resultado en esta variable.
$con = mysqli_connect("localhost", "root", "", "todomoda");
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if (!$con) {
    die("Error de conexión a la base de datos");
}
mysqli_set_charset($con, "utf8mb4");
