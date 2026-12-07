<?php
// aquí empieza el código PHP
// mysqli_connect(): conecta con MySQL (servidor, usuario, clave, base); $con: la conexión con la base de datos
$con = mysqli_connect("localhost", "root", "", "todomoda");
// if: ejecuta solo si la condición es verdadera; $con: la conexión con la base de datos
if (!$con) {
    // die(): muestra un mensaje y detiene todo
    die("Error de conexión a la base de datos");
// cierra el bloque o la lista abierta arriba
}
// mysqli_set_charset(): define las letras (tildes, ñ); $con: la conexión con la base de datos
mysqli_set_charset($con, "utf8mb4");
