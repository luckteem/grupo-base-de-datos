<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "requiere_sesion.php";

// $tablasValidas: lista de tablas permitidas
$tablasValidas = [
    // continúa la instrucción o lista anterior
    "accesorios",
    // continúa la instrucción o lista anterior
    "seccion_infantil",
    // continúa la instrucción o lista anterior
    "carteras_mochilas",
    // continúa la instrucción o lista anterior
    "biyuteria",
    // continúa la instrucción o lista anterior
    "accesorios_pelo",
    // continúa la instrucción o lista anterior
    "cinturones",
    // continúa la instrucción o lista anterior
    "make_up",
    // continúa la instrucción o lista anterior
    "fragancia_kbeauty_selfcare",
    // continúa la instrucción o lista anterior
    "papeleria_libro_giftcard",
    // continúa la instrucción o lista anterior
    "invierno_botellas_loncheras",
    // continúa la instrucción o lista anterior
    "peluches_tazas"
// cierra el bloque o la lista abierta arriba
];

// if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $_SERVER: información del servidor y del pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ?? usa lo de la derecha si no existe lo de la izquierda; $accion: qué botón o tarea se pidió; $_POST: datos enviados por un formulario
    $accion = $_POST["accion"] ?? "";

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "agregar") {
        // ?? usa lo de la derecha si no existe lo de la izquierda; $tabla: nombre de la tabla; $_POST: datos enviados por un formulario
        $tabla    = $_POST["tabla"] ?? "";
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idProd: id del producto; $_POST: datos enviados por un formulario
        $idProd   = (int)($_POST["id_producto"] ?? 0);
        // max(): elige el número más grande; ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $cantidad: cuántas unidades se piden; $_POST: datos enviados por un formulario
        $cantidad = max(1, (int)($_POST["cantidad"] ?? 1));

        // in_array(): busca un valor en una lista; if: ejecuta solo si la condición es verdadera; && significa "y"; $tabla: nombre de la tabla; $tablasValidas: lista de tablas permitidas; $idProd: id del producto; $idCliente: id del cliente
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0 && $idCliente > 0) {
            // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $resProd: resultado que devolvió una consulta; $con: la conexión con la base de datos; $tabla: nombre de la tabla; $idProd: id del producto
            $resProd = mysqli_query($con, "SELECT * FROM `$tabla` WHERE id = $idProd");
            // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; if: ejecuta solo si la condición es verdadera; && significa "y"; $resProd: resultado que devolvió una consulta; $prod: datos de un producto
            if ($resProd && ($prod = mysqli_fetch_assoc($resProd))) {
                // (int) convierte a número entero; $precio: precio; $prod: datos de un producto
                $precio = (int)$prod["precio"];
                // $nombre: nombre
                $nombre = "Producto";
                // $detalle: dato extra del producto (color, marca, etc.)
                $detalle = "TODOMODA";

                // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $tabla: nombre de la tabla
                if ($tabla === "accesorios") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["tipo"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["color"];
                // elseif: prueba otra condición; === compara valor y tipo; || significa "o"; $tabla: nombre de la tabla
                } elseif ($tabla === "seccion_infantil" || $tabla === "peluches_tazas") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["personaje"];
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "carteras_mochilas") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["modelo"];
                    // $detalle: dato extra del producto (color, marca, etc.)
                    $detalle = "Carteras y Mochilas";
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "biyuteria") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["material"];
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "cinturones") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = "Talle " . $prod["talle"] . " - " . $prod["color"];
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "fragancia_kbeauty_selfcare") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["categoria"];
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "papeleria_libro_giftcard") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["uso_tipo"];
                // elseif: prueba otra condición; === compara valor y tipo; $tabla: nombre de la tabla
                } elseif ($tabla === "invierno_botellas_loncheras") {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                    // $detalle: dato extra del producto (color, marca, etc.); $prod: datos de un producto
                    $detalle = $prod["temporada"];
                // else: lo que se hace si no se cumplió
                } else {
                    // $nombre: nombre; $prod: datos de un producto
                    $nombre = $prod["producto"];
                // cierra el bloque o la lista abierta arriba
                }

                // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; $nombreEsc: nombre preparado para usar en SQL; $con: la conexión con la base de datos; $nombre: nombre
                $nombreEsc  = mysqli_real_escape_string($con, $nombre);
                // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; $detalleEsc: detalle preparado para usar en SQL; $con: la conexión con la base de datos; $detalle: dato extra del producto (color, marca, etc.)
                $detalleEsc = mysqli_real_escape_string($con, $detalle);

                // $donde: condición WHERE guardada para reutilizar; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente; $tabla: nombre de la tabla; $idProd: id del producto
                $donde = "id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd";
                // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $existe: resultado de buscar si ya existe; $con: la conexión con la base de datos; $donde: condición WHERE guardada para reutilizar
                $existe = mysqli_query($con, "SELECT cantidad FROM carrito WHERE $donde");
                // mysqli_num_rows(): cuenta las filas encontradas; if: ejecuta solo si la condición es verdadera; $existe: resultado de buscar si ya existe
                if (mysqli_num_rows($existe) > 0) {
                    // mysqli_query(): envía una consulta a la base; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $cantidad: cuántas unidades se piden; $donde: condición WHERE guardada para reutilizar
                    mysqli_query($con, "UPDATE carrito SET cantidad = cantidad + $cantidad, fecha_agregado = NOW() WHERE $donde");
                // else: lo que se hace si no se cumplió
                } else {
                    // mysqli_query(): envía una consulta a la base; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente; $tabla: nombre de la tabla; $idProd: id del producto; $nombreEsc: nombre preparado para usar en SQL; $detalleEsc: detalle preparado para usar en SQL; $precio: precio; $cantidad: cuántas unidades se piden
                    mysqli_query($con, "INSERT INTO carrito (id, id_cliente, tabla_producto, id_producto, nombre_producto, marca_detalle, precio_unitario, cantidad, fecha_agregado) VALUES ($idCarritoActual, $idCliente, '$tabla', $idProd, '$nombreEsc', '$detalleEsc', $precio, $cantidad, NOW())");
                // cierra el bloque o la lista abierta arriba
                }
            // cierra el bloque o la lista abierta arriba
            }
        // cierra el bloque o la lista abierta arriba
        }
        // header("Location: ..."): redirige a otra página
        header("Location: carrito.php");
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "actualizar_cantidad") {
        // ?? usa lo de la derecha si no existe lo de la izquierda; $tabla: nombre de la tabla; $_POST: datos enviados por un formulario
        $tabla    = $_POST["tabla_producto"] ?? "";
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idProd: id del producto; $_POST: datos enviados por un formulario
        $idProd   = (int)($_POST["id_producto"] ?? 0);
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $cantidad: cuántas unidades se piden; $_POST: datos enviados por un formulario
        $cantidad = (int)($_POST["cantidad"] ?? 1);

        // in_array(): busca un valor en una lista; if: ejecuta solo si la condición es verdadera; && significa "y"; $tabla: nombre de la tabla; $tablasValidas: lista de tablas permitidas; $idProd: id del producto
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
            // if: ejecuta solo si la condición es verdadera; $cantidad: cuántas unidades se piden
            if ($cantidad <= 0) {
                // mysqli_query(): envía una consulta a la base; DELETE borra registros; FROM indica la tabla; WHERE filtra cuáles; $con: la conexión con la base de datos; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente; $tabla: nombre de la tabla; $idProd: id del producto
                mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            // else: lo que se hace si no se cumplió
            } else {
                // mysqli_query(): envía una consulta a la base; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $cantidad: cuántas unidades se piden; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente; $tabla: nombre de la tabla; $idProd: id del producto
                mysqli_query($con, "UPDATE carrito SET cantidad = $cantidad WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
            // cierra el bloque o la lista abierta arriba
            }
        // cierra el bloque o la lista abierta arriba
        }
        // header("Location: ..."): redirige a otra página
        header("Location: carrito.php");
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }

    // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $accion: qué botón o tarea se pidió
    if ($accion === "eliminar") {
        // ?? usa lo de la derecha si no existe lo de la izquierda; $tabla: nombre de la tabla; $_POST: datos enviados por un formulario
        $tabla  = $_POST["tabla_producto"] ?? "";
        // ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idProd: id del producto; $_POST: datos enviados por un formulario
        $idProd = (int)($_POST["id_producto"] ?? 0);

        // in_array(): busca un valor en una lista; if: ejecuta solo si la condición es verdadera; && significa "y"; $tabla: nombre de la tabla; $tablasValidas: lista de tablas permitidas; $idProd: id del producto
        if (in_array($tabla, $tablasValidas, true) && $idProd > 0) {
            // mysqli_query(): envía una consulta a la base; DELETE borra registros; FROM indica la tabla; WHERE filtra cuáles; $con: la conexión con la base de datos; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente; $tabla: nombre de la tabla; $idProd: id del producto
            mysqli_query($con, "DELETE FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente AND tabla_producto = '$tabla' AND id_producto = $idProd");
        // cierra el bloque o la lista abierta arriba
        }
        // header("Location: ..."): redirige a otra página
        header("Location: carrito.php");
        // exit: detiene el programa
        exit;
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// header("Location: ..."): redirige a otra página
header("Location: carrito.php");
// exit: detiene el programa
exit;
