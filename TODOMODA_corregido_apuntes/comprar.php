<?php
// GUÍA DE LECTURA: Confirma la compra del carrito y actualiza las cantidades disponibles de los productos.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "requiere_sesion.php";

// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST["accion"] ?? "") !== "confirmar_compra") {
    // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
    header("Location: carrito.php");
    // Detiene inmediatamente la ejecución del archivo PHP.
    exit;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$items = mysqli_fetch_all(mysqli_query($con, "SELECT * FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente"), MYSQLI_ASSOC);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$hayStock = count($items) > 0;

// Recorre uno por uno los elementos del arreglo indicado.
foreach ($items as $item) {
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $t = $item["tabla_producto"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $idp = (int)$item["id_producto"];
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $prod = mysqli_fetch_assoc(mysqli_query($con, "SELECT stock FROM `$t` WHERE id = $idp"));
    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if (!$prod || $prod["stock"] < $item["cantidad"]) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $hayStock = false;
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!$hayStock) {
    // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
    header("Location: carrito.php");
    // Detiene inmediatamente la ejecución del archivo PHP.
    exit;
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Recorre uno por uno los elementos del arreglo indicado.
foreach ($items as $item) {
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $t = $item["tabla_producto"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $idp = (int)$item["id_producto"];
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $cant = (int)$item["cantidad"];
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    mysqli_query($con, "UPDATE `$t` SET stock = stock - $cant WHERE id = $idp");
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
$resCompra = mysqli_query($con, "CALL sp_confirmar_compra($idCarritoActual, $idCliente)");
// Obtiene una fila del resultado de MySQL como un arreglo asociativo.
$fila = mysqli_fetch_assoc($resCompra);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idCompra = (int)($fila["id_compra"] ?? 1);

// Lee o actualiza un dato guardado en la sesión del usuario.
$_SESSION["id_carrito"] = $idCarritoActual + 1;
// Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
header("Location: mis_compras.php?compra=$idCompra");
// Detiene inmediatamente la ejecución del archivo PHP.
exit;
