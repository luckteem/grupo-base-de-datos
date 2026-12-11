<?php
// Conecta con la base de datos (servidor, usuario, clave, nombre de la base)
$con = mysqli_connect("localhost", "root", "", "todomoda");
if (!$con) {
    die("Error de conexión a la base de datos");
}
mysqli_set_charset($con, "utf8mb4");
