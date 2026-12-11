<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "conexion.php";

$sesionIniciada = false;
$idCliente = 0;
$nombreUsuario = "";
$rolUsuario = "invitado";
$esAdmin = false;
$idCarritoActual = 0;

$idSesion = (int)($_SESSION["id_usuario"] ?? ($_SESSION["id"] ?? 0));

if ($idSesion > 0) {
    $res = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
    if ($res && ($u = mysqli_fetch_assoc($res))) {
        $sesionIniciada = true;
        $idCliente = (int)$u["id"];
        $nombreUsuario = $u["nombre"];
        $rolUsuario = $u["rol"];
        $esAdmin = ($rolUsuario === "admin");

        $_SESSION["id"] = $idCliente;
        $_SESSION["id_usuario"] = $idCliente;
        $_SESSION["nombre"] = $nombreUsuario;
        $_SESSION["rol"] = $rolUsuario;

        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        if ($qCar && ($c = mysqli_fetch_assoc($qCar))) {
            $_SESSION["id_carrito"] = (int)$c["id"];
        } elseif (empty($_SESSION["id_carrito"])) {
            $m1 = (int)mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito"))["sig"];
            $m2 = (int)mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras"))["sig"];
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        }
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    } else {
        $_SESSION = [];
    }
}
$idUsuario = $idCliente;
