<?php
include "requiere_sesion.php";

include "funciones.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "agregar") {
        $tabla = $_POST["tabla"] ?? "";
        $idProd = (int)($_POST["id_producto"] ?? 0);
        $cant = max(1, (int)($_POST["cantidad"] ?? 1));

        if (es_producto($con, $tabla) && $idProd > 0 && $idCliente > 0) {
            $res = mysqli_query($con, "select * from " . q($tabla) . " where id = $idProd");
            if ($res && ($p = mysqli_fetch_assoc($res))) {
                $precio  = (int)$p["precio"];
                // el primer texto es el nombre y los demas son el detalle
                $textos = [];
                foreach (columnas($con, $tabla) as $n => $c) {
                    if (in_array($c["tipo"], ["varchar", "char", "text", "enum"]) && (string)$p[$n] !== "") { $textos[$n] = $p[$n]; }
                }
                $principal = isset($textos["producto"]) ? "producto" : array_key_first($textos);
                $nombre = $textos[$principal] ?? "Producto";
                unset($textos[$principal]);
                $detalle = mb_substr(implode(" - ", $textos) ?: "TODOMODA", 0, 100);
                $nombre = mb_substr($nombre, 0, 150);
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
