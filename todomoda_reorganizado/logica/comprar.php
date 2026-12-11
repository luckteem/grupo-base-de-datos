<?php
// Confirma la compra: revisa el stock, lo descuenta y guarda la compra
$raiz = "../";
include $raiz . "logica/requiere_sesion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["accion"] ?? "") !== "confirmar_compra") {
    header("Location: ../carrito.php");
    exit;
}

$resultadoItems = mysqli_query($con, "SELECT tabla_producto, id_producto, cantidad FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
$items = mysqli_fetch_all($resultadoItems, MYSQLI_ASSOC);
$hayStock = count($items) > 0;

// Primera vuelta: ¿alcanza el stock de cada producto?
foreach ($items as $item) {
    $tabla = $item["tabla_producto"];
    $idProducto = (int)$item["id_producto"];
    $resultadoStock = mysqli_query($con, "SELECT stock FROM `$tabla` WHERE id = $idProducto");
    $producto = mysqli_fetch_assoc($resultadoStock);
    if (!$producto || $producto["stock"] < $item["cantidad"]) {
        $hayStock = false;
    }
}

if (!$hayStock) {
    header("Location: ../carrito.php");
    exit;
}

// Segunda vuelta: se descuenta el stock
foreach ($items as $item) {
    $tabla = $item["tabla_producto"];
    $idProducto = (int)$item["id_producto"];
    $cantidad = (int)$item["cantidad"];
    mysqli_query($con, "UPDATE `$tabla` SET stock = stock - $cantidad WHERE id = $idProducto");
}

$resultadoCompra = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
$filaCompra = mysqli_fetch_assoc($resultadoCompra);

$_SESSION["compra_nueva"] = (int)($filaCompra["id_compra"] ?? 1);
$_SESSION["id_carrito"] = $idCarritoActual + 1;
header("Location: ../mis_compras.php");
exit;
