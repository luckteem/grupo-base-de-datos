<?php

// Datos para conectarse a MySQL.

$host = "localhost";
// Servidor local de XAMPP.

$user = "root";
// Usuario de MySQL.

$password = "";
// Contraseña del usuario.
// En XAMPP normalmente está vacía.

$dbname = "todomoda";
// Nombre de la base de datos.


// Intenta conectarse a MySQL.

$con = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname
);


// Si la conexión falla.
if (!$con) {

    // Detiene el programa
    // y muestra el error.

    die(
        "Error de conexión: "
        . mysqli_connect_error()
    );

}


// Configura la codificación UTF-8.
// Esto permite usar correctamente:
// á é í ó ú ñ etc.

mysqli_set_charset(
    $con,
    "utf8mb4"
);