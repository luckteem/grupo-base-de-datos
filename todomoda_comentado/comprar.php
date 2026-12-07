<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";

// if: ejecuta solo si la condición es verdadera; !== significa distinto; ?? usa lo de la derecha si no existe lo de la izquierda; || significa "o"; $_SERVER: información del servidor y del pedido; $_POST: datos enviados por un formulario
if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["accion"] ?? "") !== "confirmar_compra") {
    // header("Location: ..."): redirige a otra página
    header("Location: carrito.php");
    // exit: detiene el programa
    exit;
// cierra el bloque o la lista abierta arriba
}

// $donde: condición WHERE guardada para reutilizar; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente
$donde = "id = $idCarritoActual AND id_cliente = $idCliente";
// mysqli_query(): envía una consulta a la base; mysqli_fetch_all(): toma todas las filas juntas; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $items: lista de productos; $con: la conexión con la base de datos; $donde: condición WHERE guardada para reutilizar
$items = mysqli_fetch_all(mysqli_query($con, "SELECT * FROM carrito WHERE $donde"), MYSQLI_ASSOC);

// Primero se revisa que haya productos y stock suficiente
// count(): cuenta elementos; $hayStock: verdadero si alcanza el stock; $items: lista de productos
$hayStock = count($items) > 0;
// foreach: repite una vez por cada elemento; $items: lista de productos; $item: un producto de la lista
foreach ($items as $item) {
    // $t: nombre de la tabla; $item: un producto de la lista
    $t = $item["tabla_producto"];
    // (int) convierte a número entero; $idp: id del producto; $item: un producto de la lista
    $idp = (int)$item["id_producto"];
    // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos; $t: nombre de la tabla; $idp: id del producto
    $res = mysqli_query($con, "SELECT stock FROM `$t` WHERE id = $idp");
    // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; $prod: datos de un producto; $res: resultado que devolvió una consulta
    $prod = mysqli_fetch_assoc($res);
    // if: ejecuta solo si la condición es verdadera; || significa "o"; $prod: datos de un producto; $item: un producto de la lista
    if (!$prod || $prod["stock"] < $item["cantidad"]) {
        // $hayStock: verdadero si alcanza el stock
        $hayStock = false;
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}
// if: ejecuta solo si la condición es verdadera; $hayStock: verdadero si alcanza el stock
if (!$hayStock) {
    // header("Location: ..."): redirige a otra página
    header("Location: carrito.php");
    // exit: detiene el programa
    exit;
// cierra el bloque o la lista abierta arriba
}

// mysqli_query(): envía una consulta a la base; mysqli_fetch_assoc(): toma una fila, con los nombres de columna; SELECT lee datos; FROM indica la tabla; MAX busca el mayor; $fila: una fila (registro) de la tabla; $con: la conexión con la base de datos
$fila = mysqli_fetch_assoc(mysqli_query($con, "SELECT MAX(id_compra) AS ultimo FROM compras"));
// (int) convierte a número entero; $idCompra: número de compra; $fila: una fila (registro) de la tabla
$idCompra = (int)$fila["ultimo"] + 1;

// foreach: repite una vez por cada elemento; $items: lista de productos; $item: un producto de la lista
foreach ($items as $item) {
    // $t: nombre de la tabla; $item: un producto de la lista
    $t = $item["tabla_producto"];
    // (int) convierte a número entero; $idp: id del producto; $item: un producto de la lista
    $idp = (int)$item["id_producto"];
    // (int) convierte a número entero; $cant: cuántas unidades se piden; $item: un producto de la lista
    $cant = (int)$item["cantidad"];
    // (int) convierte a número entero; $precio: precio; $item: un producto de la lista
    $precio = (int)$item["precio_unitario"];
    // $subtotal: precio por cantidad; $precio: precio; $cant: cuántas unidades se piden
    $subtotal = $precio * $cant;
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; $nombre: nombre; $con: la conexión con la base de datos; $item: un producto de la lista
    $nombre = mysqli_real_escape_string($con, $item["nombre_producto"]);
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; $detalle: dato extra del producto (color, marca, etc.); $con: la conexión con la base de datos; $item: un producto de la lista
    $detalle = mysqli_real_escape_string($con, $item["marca_detalle"]);

    // mysqli_query(): envía una consulta a la base; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $idCompra: número de compra; $idCliente: id del cliente; $t: nombre de la tabla; $idp: id del producto; $nombre: nombre; $detalle: dato extra del producto (color, marca, etc.); $precio: precio; $cant: cuántas unidades se piden; $subtotal: precio por cantidad
    mysqli_query($con, "INSERT INTO compras (id_compra, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, subtotal, fecha_compra) VALUES ($idCompra, $idCliente, '$t', $idp, '$nombre', '$detalle', $precio, $cant, $subtotal, NOW())");
    // mysqli_query(): envía una consulta a la base; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $t: nombre de la tabla; $cant: cuántas unidades se piden; $idp: id del producto
    mysqli_query($con, "UPDATE `$t` SET stock = stock - $cant WHERE id = $idp");
// cierra el bloque o la lista abierta arriba
}

// mysqli_query(): envía una consulta a la base; DELETE borra registros; FROM indica la tabla; WHERE filtra cuáles; $con: la conexión con la base de datos; $donde: condición WHERE guardada para reutilizar
mysqli_query($con, "DELETE FROM carrito WHERE $donde");
// $_SESSION: datos que se recuerdan del usuario entre páginas; $idCarritoActual: número del carrito en uso
$_SESSION["id_carrito"] = $idCarritoActual + 1;
// header("Location: ..."): redirige a otra página; $idCompra: número de compra
header("Location: mis_compras.php?compra=$idCompra");
// exit: detiene el programa
exit;
