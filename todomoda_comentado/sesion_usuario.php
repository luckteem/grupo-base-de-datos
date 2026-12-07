<?php
// aquí empieza el código PHP
// session_status(): dice si la sesión está abierta; if: ejecuta solo si la condición es verdadera; === compara valor y tipo
if (session_status() === PHP_SESSION_NONE) {
    // session_start(): abre la sesión
    session_start();
// cierra el bloque o la lista abierta arriba
}
// include: trae el código de otro archivo
include "conexion.php";

// $sesionIniciada: verdadero si hay sesión abierta
$sesionIniciada = false;
// $idCliente: id del cliente
$idCliente = 0;
// $nombreUsuario: nombre del usuario conectado
$nombreUsuario = "";
// $rolUsuario: rol: cliente, admin o invitado
$rolUsuario = "invitado";
// $esAdmin: verdadero si es administrador
$esAdmin = false;
// $idCarritoActual: número del carrito en uso
$idCarritoActual = 0;

// $idSesion: id guardado en la sesión
$idSesion = 0;
// empty(): revisa si está vacío; if: ejecuta solo si la condición es verdadera; $_SESSION: datos que se recuerdan del usuario entre páginas
if (!empty($_SESSION["id_usuario"])) {
    // (int) convierte a número entero; $idSesion: id guardado en la sesión; $_SESSION: datos que se recuerdan del usuario entre páginas
    $idSesion = (int)$_SESSION["id_usuario"];
// empty(): revisa si está vacío; elseif: prueba otra condición; $_SESSION: datos que se recuerdan del usuario entre páginas
} elseif (!empty($_SESSION["id"])) {
    // (int) convierte a número entero; $idSesion: id guardado en la sesión; $_SESSION: datos que se recuerdan del usuario entre páginas
    $idSesion = (int)$_SESSION["id"];
// cierra el bloque o la lista abierta arriba
}

// if: ejecuta solo si la condición es verdadera; $idSesion: id guardado en la sesión
if ($idSesion > 0) {
    // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $consultaUser: resultado que devolvió una consulta; $con: la conexión con la base de datos; $idSesion: id guardado en la sesión
    $consultaUser = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
    // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; if: ejecuta solo si la condición es verdadera; && significa "y"; $consultaUser: resultado que devolvió una consulta; $usuarioDb: datos del usuario leídos de la base
    if ($consultaUser && ($usuarioDb = mysqli_fetch_assoc($consultaUser))) {
        // $sesionIniciada: verdadero si hay sesión abierta
        $sesionIniciada = true;
        // (int) convierte a número entero; $idCliente: id del cliente; $usuarioDb: datos del usuario leídos de la base
        $idCliente = (int)$usuarioDb["id"];
        // $nombreUsuario: nombre del usuario conectado; $usuarioDb: datos del usuario leídos de la base
        $nombreUsuario = $usuarioDb["nombre"];
        // $rolUsuario: rol: cliente, admin o invitado; $usuarioDb: datos del usuario leídos de la base
        $rolUsuario = $usuarioDb["rol"];
        // === compara valor y tipo; $esAdmin: verdadero si es administrador; $rolUsuario: rol: cliente, admin o invitado
        $esAdmin = ($rolUsuario === "admin");

        // $_SESSION: datos que se recuerdan del usuario entre páginas; $idCliente: id del cliente
        $_SESSION["id"] = $idCliente;
        // $_SESSION: datos que se recuerdan del usuario entre páginas; $idCliente: id del cliente
        $_SESSION["id_usuario"] = $idCliente;
        // $_SESSION: datos que se recuerdan del usuario entre páginas; $nombreUsuario: nombre del usuario conectado
        $_SESSION["nombre"] = $nombreUsuario;
        // $_SESSION: datos que se recuerdan del usuario entre páginas; $rolUsuario: rol: cliente, admin o invitado
        $_SESSION["rol"] = $rolUsuario;

        // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $qCar: resultado que devolvió una consulta; $con: la conexión con la base de datos; $idCliente: id del cliente
        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; if: ejecuta solo si la condición es verdadera; && significa "y"; $qCar: resultado que devolvió una consulta; $filaCar: una fila (registro) de la tabla
        if ($qCar && ($filaCar = mysqli_fetch_assoc($qCar))) {
            // (int) convierte a número entero; $_SESSION: datos que se recuerdan del usuario entre páginas; $filaCar: una fila (registro) de la tabla
            $_SESSION["id_carrito"] = (int)$filaCar["id"];
        // empty(): revisa si está vacío; elseif: prueba otra condición; $_SESSION: datos que se recuerdan del usuario entre páginas
        } elseif (empty($_SESSION["id_carrito"])) {
            // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; MAX busca el mayor; $qMax1: resultado que devolvió una consulta; $con: la conexión con la base de datos
            $qMax1 = mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito");
            // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; MAX busca el mayor; $qMax2: resultado que devolvió una consulta; $con: la conexión con la base de datos
            $qMax2 = mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras");
            // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; (int) convierte a número entero; $m1: siguiente número posible de carrito; $qMax1: resultado que devolvió una consulta
            $m1 = (int)mysqli_fetch_assoc($qMax1)["sig"];
            // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; (int) convierte a número entero; $m2: siguiente número posible de carrito; $qMax2: resultado que devolvió una consulta
            $m2 = (int)mysqli_fetch_assoc($qMax2)["sig"];
            // max(): elige el número más grande; $_SESSION: datos que se recuerdan del usuario entre páginas; $m1: siguiente número posible de carrito; $m2: siguiente número posible de carrito
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        // cierra el bloque o la lista abierta arriba
        }
        // (int) convierte a número entero; $idCarritoActual: número del carrito en uso; $_SESSION: datos que se recuerdan del usuario entre páginas
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    // else: lo que se hace si no se cumplió
    } else {
        // $_SESSION: datos que se recuerdan del usuario entre páginas
        $_SESSION = [];
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// $idUsuario: id del usuario; $idCliente: id del cliente
$idUsuario = $idCliente;
