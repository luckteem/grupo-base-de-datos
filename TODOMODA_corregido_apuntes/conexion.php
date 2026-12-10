<?php
// GUÍA DE LECTURA: Establece la conexión entre PHP y la base de datos MySQL TODOMODA.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$con = mysqli_connect("localhost", "root", "", "todomoda");
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!$con) {
    // Detiene el programa y muestra el mensaje indicado.
    die("Error de conexión a la base de datos");
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
// Forma parte de la lógica PHP de este archivo y ejecuta la instrucción indicada.
mysqli_set_charset($con, "utf8mb4");
