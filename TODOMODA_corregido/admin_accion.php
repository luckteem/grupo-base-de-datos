<?php
include "requiere_sesion.php";
if (!$esAdmin) { die("Acceso denegado: solo el administrador."); }

$tablasValidas = [
    "accesorios", "seccion_infantil", "carteras_mochilas", "biyuteria",
    "accesorios_pelo", "cinturones", "make_up", "fragancia_kbeauty_selfcare",
    "papeleria_libro_giftcard", "invierno_botellas_loncheras", "peluches_tazas",
    "etiquetas_caracteristicas", "marcas_colaboracion", "sugerencias_regalo"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";
    $tabla  = $_POST["tabla"] ?? "";
    $volver = $_POST["volver"] ?? "index.php";

    if (!in_array($tabla, $tablasValidas, true)) {
        header("Location: index.php");
        exit;
    }

    $id     = (int)($_POST["id"] ?? 0);
    $c1     = mysqli_real_escape_string($con, trim($_POST["campo1"] ?? ""));
    $c2     = mysqli_real_escape_string($con, trim($_POST["campo2"] ?? ""));
    $c3     = mysqli_real_escape_string($con, trim($_POST["campo3"] ?? ""));
    $precio = max(0, (int)($_POST["precio"] ?? 0));
    $stock  = max(0, (int)($_POST["stock"] ?? 0));
    $etq    = (int)($_POST["id_etiqueta"] ?? 0);

    if ($accion === "agregar") {
        mysqli_query($con, "CALL sp_agregar_registro('$tabla', $etq, '$c1', '$c2', '$c3', $precio, $stock)");
    } elseif ($accion === "actualizar" && $id > 0) {
        mysqli_query($con, "CALL sp_actualizar_registro('$tabla', $id, $etq, '$c1', '$c2', '$c3', $precio, $stock)");
    } elseif ($accion === "eliminar" && $id > 0) {
        mysqli_query($con, "CALL sp_eliminar_registro('$tabla', $id)");
    }

    header("Location: " . $volver);
    exit;
}

header("Location: index.php");
exit;
