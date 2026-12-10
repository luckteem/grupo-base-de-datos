<?php
include "requiere_sesion.php";

$tablasValidas = [
    "accesorios", "seccion_infantil", "carteras_mochilas", "biyuteria",
    "accesorios_pelo", "cinturones", "make_up", "fragancia_kbeauty_selfcare",
    "papeleria_libro_giftcard", "invierno_botellas_loncheras", "peluches_tazas"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "agregar") {
        $tabla = $_POST["tabla"] ?? "";
        $idProd = (int)($_POST["id_producto"] ?? 0);
        $cant = max(1, (int)($_POST["cantidad"] ?? 1));

        if (in_array($tabla, $tablasValidas, true) && $idProd > 0 && $idCliente > 0) {
            $res = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
            if ($res && ($p = mysqli_fetch_assoc($res))) {
                $precio  = (int)$p["precio"];
                $nombre  = $p["producto"] ?? ($p["tipo"] ?? ($p["modelo"] ?? "Producto"));
                $detalle = $p["color"] ?? ($p["personaje"] ?? ($p["material"] ?? ($p["categoria"] ?? ($p["uso_tipo"] ?? ($p["temporada"] ?? "TODOMODA")))));
                if ($tabla === "cinturones") {
                    $detalle = "Talle " . $p["talle"] . " - " . $p["color"];
                }
                $nombreEsc  = mysqli_real_escape_string($con, $nombre);
                $detalleEsc = mysqli_real_escape_string($con, $detalle);

                mysqli_query($con, "CALL sp_agregar_al_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, '$nombreEsc', '$detalleEsc', $precio, $cant)");
            }
        }
    } elseif ($accion === "actualizar_cantidad") {
        $tabla  = mysqli_real_escape_string($con, $_POST["tabla_producto"] ?? "");
        $idProd = (int)($_POST["id_producto"] ?? 0);
        $cant   = (int)($_POST["cantidad"] ?? 1);
        if ($idProd > 0) {
            mysqli_query($con, "CALL sp_actualizar_carrito($idCarritoActual, $idCliente, '$tabla', $idProd, $cant)");
        }
    } elseif ($accion === "eliminar") {
        $tabla  = mysqli_real_escape_string($con, $_POST["tabla_producto"] ?? "");
        $idProd = (int)($_POST["id_producto"] ?? 0);
        if ($idProd > 0) {
            mysqli_query($con, "CALL sp_eliminar_carrito($idCarritoActual, $idCliente, '$tabla', $idProd)");
        }
    }
}

header("Location: carrito.php");
exit;
