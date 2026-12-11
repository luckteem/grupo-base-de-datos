<?php
// Aquí se guardan los cambios del administrador: añadir, actualizar y eliminar
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";
include $raiz . "logica/tablas.php";

// Solo el administrador puede pasar de esta línea
if (!$esAdmin) {
    die("Acceso denegado: solo el administrador.");
}

// Según la tabla, se sabe a qué página volver
$tabla = $_POST["tabla"] ?? "";
$destino = "../index.php";
if (in_array($tabla, $tablasProductos)) {
    $destino = "../subcategorias/" . $tabla . ".php";
}
if (in_array($tabla, $tablasExtra)) {
    $destino = "../" . $tabla . ".php";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $destino !== "../index.php") {
    $accion = $_POST["accion"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $campo1 = mysqli_real_escape_string($con, trim($_POST["campo1"] ?? ""));
    $campo2 = mysqli_real_escape_string($con, trim($_POST["campo2"] ?? ""));
    $campo3 = mysqli_real_escape_string($con, trim($_POST["campo3"] ?? ""));
    $precio = max(0, (int)($_POST["precio"] ?? 0));
    $stock = max(0, (int)($_POST["stock"] ?? 0));
    $idEtiqueta = (int)($_POST["id_etiqueta"] ?? 0);

    if ($accion === "agregar") {
        mysqli_query($con, "CALL sp_agregar_registro('$tabla', $idEtiqueta, '$campo1', '$campo2', '$campo3', $precio, $stock)");
    } elseif ($accion === "actualizar" && $id > 0) {
        mysqli_query($con, "CALL sp_actualizar_registro('$tabla', $id, $idEtiqueta, '$campo1', '$campo2', '$campo3', $precio, $stock)");
    } elseif ($accion === "eliminar" && $id > 0) {
        mysqli_query($con, "CALL sp_eliminar_registro('$tabla', $id)");
    }
}

header("Location: " . $destino);
exit;
