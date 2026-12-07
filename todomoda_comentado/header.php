<?php
// aquí empieza el código PHP
// isset(): revisa si existe; if: ejecuta solo si la condición es verdadera; $con: la conexión con la base de datos
if (!isset($con)) {
    // include: trae el código de otro archivo
    include "sesion_usuario.php";
// cierra el bloque o la lista abierta arriba
}
// ?? usa lo de la derecha si no existe lo de la izquierda; $sesionIniciada: verdadero si hay sesión abierta
$sesionIniciada = $sesionIniciada ?? false;
// ?? usa lo de la derecha si no existe lo de la izquierda; $nombreUsuario: nombre del usuario conectado
$nombreUsuario = $nombreUsuario ?? "";
// ?? usa lo de la derecha si no existe lo de la izquierda; $esAdmin: verdadero si es administrador
$esAdmin = $esAdmin ?? false;
// ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idCarritoActual: número del carrito en uso
$idCarritoActual = (int)($idCarritoActual ?? 0);
// ?? usa lo de la derecha si no existe lo de la izquierda; (int) convierte a número entero; $idCliente: id del cliente
$idCliente = (int)($idCliente ?? 0);

// $cantCarrito: total de unidades en el carrito
$cantCarrito = 0;
// if: ejecuta solo si la condición es verdadera; && significa "y"; $sesionIniciada: verdadero si hay sesión abierta; $idCliente: id del cliente; $idCarritoActual: número del carrito en uso
if ($sesionIniciada && $idCliente > 0 && $idCarritoActual > 0) {
    // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; SUM suma; $qCant: resultado que devolvió una consulta; $con: la conexión con la base de datos; $idCarritoActual: número del carrito en uso; $idCliente: id del cliente
    $qCant = mysqli_query($con, "SELECT COALESCE(SUM(cantidad), 0) AS total_items FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; if: ejecuta solo si la condición es verdadera; && significa "y"; $qCant: resultado que devolvió una consulta; $filaCant: una fila (registro) de la tabla
    if ($qCant && ($filaCant = mysqli_fetch_assoc($qCant))) {
        // (int) convierte a número entero; $cantCarrito: total de unidades en el carrito; $filaCant: una fila (registro) de la tabla
        $cantCarrito = (int)$filaCant["total_items"];
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}
// aquí termina PHP y sigue HTML
?>
<?php /* texto o continuación del HTML */ ?>
<!DOCTYPE html>
<?php /* <html>: inicio del documento */ ?>
<html lang="es">
<?php /* <head>: configuración de la página */ ?>
<head>
<?php /* <meta>: datos de la página */ ?>
    <meta charset="UTF-8">
<?php /* <meta>: datos de la página */ ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php /* <title>: título de la pestaña; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; ?? usa lo de la derecha si no existe lo de la izquierda; $tituloPagina: título de la pestaña */ ?>
    <title><?php echo htmlspecialchars($tituloPagina ?? "TODOMODA"); ?></title>
<?php /* <link>: conecta el CSS */ ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php /* <link>: conecta el CSS */ ?>
    <link href="todomoda.css" rel="stylesheet">
<?php /* cierra una etiqueta HTML */ ?>
</head>
<?php /* <body>: contenido visible */ ?>
<body>
<?php /* <nav>: menú */ ?>
    <nav class="navbar navbar-expand-lg navbar-todomoda">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="container">
<?php /* <a>: enlace; echo: escribe en la página; $sesionIniciada: verdadero si hay sesión abierta */ ?>
            <a class="navbar-brand fw-bold" href="<?php echo $sesionIniciada ? "index.php" : "acceso_restringido.php"; ?>">TODOMODA</a>
<?php /* <button>: botón */ ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<?php /* <span>: trozo de texto */ ?>
                <span class="navbar-toggler-icon"></span>
<?php /* cierra una etiqueta HTML */ ?>
            </button>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="collapse navbar-collapse" id="menu">
<?php /* <ul>: lista */ ?>
                <ul class="navbar-nav ms-auto align-items-lg-center">
<?php /* if: ejecuta solo si la condición es verdadera; $sesionIniciada: verdadero si hay sesión abierta */ ?>
                    <?php if ($sesionIniciada): ?>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="catalogo_general.php">Catálogo</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="biyuteria.php">Biyutería</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.php">#Hashtags</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.php">Colaboraciones</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="sugerencias_regalo.php">Regalos</a></li>
<?php /* if: ejecuta solo si la condición es verdadera; $esAdmin: verdadero si es administrador */ ?>
                        <?php if ($esAdmin): ?>
<?php /* <li>: elemento de lista; <span>: trozo de texto */ ?>
                            <li class="nav-item"><span class="badge bg-warning text-dark mx-1">ADMIN</span></li>
<?php /* endif: termina el if */ ?>
                        <?php endif; ?>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="cambiar_password.php">Mi contraseña</a></li>
<?php /* <li>: elemento de lista */ ?>
                        <li class="nav-item">
<?php /* <a>: enlace; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $nombreUsuario: nombre del usuario conectado */ ?>
                            <a class="nav-link" href="logout.php">Cerrar sesión (<?php echo htmlspecialchars($nombreUsuario); ?>)</a>
<?php /* cierra una etiqueta HTML */ ?>
                        </li>
<?php /* <li>: elemento de lista; <a>: enlace; echo: escribe en la página; $idCarritoActual: número del carrito en uso; $cantCarrito: total de unidades en el carrito */ ?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="carrito.php">Carrito #<?php echo $idCarritoActual; ?> (<?php echo $cantCarrito; ?>)</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="mis_compras.php">Mis compras</a></li>
<?php /* else: lo que se hace si no se cumplió */ ?>
                    <?php else: ?>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="acceso_restringido.php">Acceso</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
<?php /* <li>: elemento de lista; <a>: enlace */ ?>
                        <li class="nav-item"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
<?php /* endif: termina el if */ ?>
                    <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
                </ul>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* cierra una etiqueta HTML */ ?>
    </nav>
