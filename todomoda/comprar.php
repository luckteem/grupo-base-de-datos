<?php
include "requiere_sesion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["accion"] ?? "") !== "confirmar_compra") {
    header("Location: carrito.php");
    exit;
}

$donde = "id = $idCarritoActual AND id_cliente = $idCliente";
$items = mysqli_fetch_all(mysqli_query($con, "SELECT * FROM carrito WHERE $donde"), MYSQLI_ASSOC);

// Primero se revisa que haya productos y stock suficiente
$hayStock = count($items) > 0;
foreach ($items as $item) {
    $t = $item["tabla_producto"];
    $idp = (int)$item["id_producto"];
    $res = mysqli_query($con, "SELECT stock FROM `$t` WHERE id = $idp");
    $prod = mysqli_fetch_assoc($res);
    if (!$prod || $prod["stock"] < $item["cantidad"]) {
        $hayStock = false;
    }
}
if (!$hayStock) {
    header("Location: carrito.php");
    exit;
}

$fila = mysqli_fetch_assoc(mysqli_query($con, "SELECT MAX(id_compra) AS ultimo FROM compras"));
$idCompra = (int)$fila["ultimo"] + 1;

foreach ($items as $item) {
    $t = $item["tabla_producto"];
    $idp = (int)$item["id_producto"];
    $cant = (int)$item["cantidad"];
    $precio = (int)$item["precio_unitario"];
    $subtotal = $precio * $cant;
    $nombre = mysqli_real_escape_string($con, $item["nombre_producto"]);
    $detalle = mysqli_real_escape_string($con, $item["marca_detalle"]);

    mysqli_query($con, "INSERT INTO compras (id_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, subtotal, fecha_compra) VALUES ($idCompra, $idCliente, '$t', $idp, '$nombre', '$detalle', $precio, $cant, $subtotal, NOW())");
    mysqli_query($con, "UPDATE `$t` SET stock = stock - $cant WHERE id = $idp");
}

mysqli_query($con, "DELETE FROM carrito WHERE $donde");
$_SESSION["id_carrito"] = $idCarritoActual + 1;
header("Location: mis_compras.php?compra=$idCompra");
exit;
