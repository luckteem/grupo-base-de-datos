<?php
// Abre la sesión y deja listas las variables del usuario conectado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include $raiz . "logica/conexion.php";

$sesionIniciada = false;
$idCliente = 0;
$nombreUsuario = "";
$esAdmin = false;
$idCarritoActual = 0;

if (!empty($_SESSION["id_usuario"])) {
    $idSesion = (int)$_SESSION["id_usuario"];
    $resultadoUsuario = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
    $usuario = mysqli_fetch_assoc($resultadoUsuario);

    if ($usuario) {
        $sesionIniciada = true;
        $idCliente = (int)$usuario["id"];
        $nombreUsuario = $usuario["nombre"];
        $esAdmin = ($usuario["rol"] === "admin");

        // Carrito: si ya tiene uno se usa ese; si no, se pide el siguiente número libre
        $resultadoCarrito = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        $filaCarrito = mysqli_fetch_assoc($resultadoCarrito);
        if ($filaCarrito) {
            $_SESSION["id_carrito"] = (int)$filaCarrito["id"];
        } elseif (empty($_SESSION["id_carrito"])) {
            $resultadoSiguiente = mysqli_query($con, "SELECT GREATEST((SELECT COALESCE(MAX(id), 0) FROM carrito), (SELECT COALESCE(MAX(id_compra), 0) FROM compras)) + 1 AS siguiente");
            $_SESSION["id_carrito"] = (int)mysqli_fetch_assoc($resultadoSiguiente)["siguiente"];
        }
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    } else {
        $_SESSION = [];
    }
}
