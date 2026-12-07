<?php
// GUÍA DE LECTURA: Este archivo inicia o recupera la sesión, identifica al usuario conectado y obtiene su rol y carrito actual.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Comprueba el estado de la sesión antes de iniciarla.
if (session_status() === PHP_SESSION_NONE) {
// Inicia o recupera la sesión para conservar datos del usuario entre páginas.
    session_start();
}
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "conexion.php";

// Guarda un valor en una variable para utilizarlo más adelante.
$sesionIniciada = false;
// Guarda un valor en una variable para utilizarlo más adelante.
$idCliente = 0;
// Guarda un valor en una variable para utilizarlo más adelante.
$nombreUsuario = "";
// Guarda un valor en una variable para utilizarlo más adelante.
$rolUsuario = "invitado";
// Guarda un valor en una variable para utilizarlo más adelante.
$esAdmin = false;
// Guarda un valor en una variable para utilizarlo más adelante.
$idCarritoActual = 0;

// Guarda un valor en una variable para utilizarlo más adelante.
$idSesion = 0;
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
if (!empty($_SESSION["id_usuario"])) {
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
    $idSesion = (int)$_SESSION["id_usuario"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
} elseif (!empty($_SESSION["id"])) {
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
    $idSesion = (int)$_SESSION["id"];
}

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if ($idSesion > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $consultaUser = mysqli_query($con, "SELECT id, nombre, rol FROM usuarios WHERE id = $idSesion");
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
    if ($consultaUser && ($usuarioDb = mysqli_fetch_assoc($consultaUser))) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $sesionIniciada = true;
// Guarda un valor en una variable para utilizarlo más adelante.
        $idCliente = (int)$usuarioDb["id"];
// Guarda un valor en una variable para utilizarlo más adelante.
        $nombreUsuario = $usuarioDb["nombre"];
// Guarda un valor en una variable para utilizarlo más adelante.
        $rolUsuario = $usuarioDb["rol"];
// Guarda un valor en una variable para utilizarlo más adelante.
        $esAdmin = ($rolUsuario === "admin");

// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $_SESSION["id"] = $idCliente;
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $_SESSION["id_usuario"] = $idCliente;
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $_SESSION["nombre"] = $nombreUsuario;
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $_SESSION["rol"] = $rolUsuario;

// Envía esta consulta SQL a MySQL usando la conexión disponible.
        $qCar = mysqli_query($con, "SELECT id FROM carrito WHERE id_cliente = $idCliente LIMIT 1");
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
        if ($qCar && ($filaCar = mysqli_fetch_assoc($qCar))) {
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["id_carrito"] = (int)$filaCar["id"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        } elseif (empty($_SESSION["id_carrito"])) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            $qMax1 = mysqli_query($con, "SELECT COALESCE(MAX(id), 0) + 1 AS sig FROM carrito");
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            $qMax2 = mysqli_query($con, "SELECT COALESCE(MAX(id_compra), 0) + 1 AS sig FROM compras");
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
            $m1 = (int)mysqli_fetch_assoc($qMax1)["sig"];
// Obtiene la siguiente fila del resultado como un arreglo asociativo.
            $m2 = (int)mysqli_fetch_assoc($qMax2)["sig"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["id_carrito"] = max($m1, $m2, 1);
        }
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $idCarritoActual = (int)$_SESSION["id_carrito"];
    } else {
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
        $_SESSION = [];
    }
}

// Guarda un valor en una variable para utilizarlo más adelante.
$idUsuario = $idCliente;
