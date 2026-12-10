<?php
// GUÍA DE LECTURA: Inicia o recupera la sesión, identifica al usuario conectado y obtiene su rol y carrito actual.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (session_status() === PHP_SESSION_NONE) {
    // Inicia o recupera la sesión para conservar los datos del usuario entre páginas.
    session_start();
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "conexion.php";

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$sesionIniciada = false;
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idCliente = 0;
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$nombreUsuario = "";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$rolUsuario = "invitado";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$esAdmin = false;
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idCarritoActual = 0;

// Lee o actualiza un dato guardado en la sesión del usuario.
$idSesion = (int)($_SESSION["id_usuario"] ?? ($_SESSION["id"] ?? 0));

// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($idSesion > 0) {
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $res = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($res && ($u = mysqli_fetch_assoc($res))) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $sesionIniciada = true;
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $idCliente = (int)$u["id"];
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $nombreUsuario = $u["nombre"];
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $rolUsuario = $u["rol"];
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $esAdmin = ($rolUsuario === "admin");

        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["id"] = $idCliente;
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["id_usuario"] = $idCliente;
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["nombre"] = $nombreUsuario;
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["rol"] = $rolUsuario;

        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if ($qCar && ($c = mysqli_fetch_assoc($qCar))) {
            // Lee o actualiza un dato guardado en la sesión del usuario.
            $_SESSION["id_carrito"] = (int)$c["id"];
        // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
        } elseif (empty($_SESSION["id_carrito"])) {
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            $m1 = (int)mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito"))["sig"];
            // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
            $m2 = (int)mysqli_fetch_assoc(mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras"))["sig"];
            // Lee o actualiza un dato guardado en la sesión del usuario.
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } else {
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION = [];
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idUsuario = $idCliente;
