<?php
include "requiere_sesion.php";
include "funciones.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["accion"] ?? "") !== "confirmar_compra") {
    header("Location: carrito.php");
    exit;
}

$items = mysqli_fetch_all(mysqli_query($con, "SELECT * FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente"), MYSQLI_ASSOC);
$hayStock = count($items) > 0;

foreach ($items as $item) {
    $t = $item["tabla_producto"];
    $idp = (int)$item["id_producto"];
    // si la tabla se borro o cambio, no se puede comprar
    $prod = es_producto($con, $t) ? mysqli_fetch_assoc(mysqli_query($con, "select stock from " . q($t) . " where id = $idp")) : null;
    if (!$prod || $prod["stock"] < $item["cantidad"]) {
        $hayStock = false;
    }
}

if (!$hayStock) {
    header("Location: carrito.php");
    exit;
}

foreach ($items as $item) {
    $t = $item["tabla_producto"];
    $idp = (int)$item["id_producto"];
    $cant = (int)$item["cantidad"];
    mysqli_query($con, "UPDATE `$t` SET stock = stock - $cant WHERE id = $idp");
}

$resCompra = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
$fila = mysqli_fetch_assoc($resCompra);
$idCompra = (int)($fila["id_compra"] ?? 1);

$_SESSION["id_carrito"] = $idCarritoActual + 1;
header("Location: mis_compras.php?compra=$idCompra");
exit;
