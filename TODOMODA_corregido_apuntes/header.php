<?php
// GUÍA DE LECTURA: Construye el encabezado y el menú de navegación compartidos, mostrando opciones según el estado y rol del usuario.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if (!isset($con)) {
    // Incluye y ejecuta otro archivo PHP para reutilizar su código.
    include "sesion_usuario.php";
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$sesionIniciada  = $sesionIniciada ?? false;
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idCliente       = (int)($idCliente ?? 0);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$idCarritoActual = (int)($idCarritoActual ?? 0);
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$nombreUsuario   = $nombreUsuario ?? "";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$esAdmin         = $esAdmin ?? false;

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$cantCarrito = 0;
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($sesionIniciada && $idCliente > 0 && $idCarritoActual > 0) {
    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $qCant = mysqli_query($con, "SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($qCant && ($f = mysqli_fetch_assoc($qCant))) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $cantCarrito = (int)$f["total"];
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloPagina ?? "TODOMODA") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="todomoda.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-todomoda">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $sesionIniciada ? "index.php" : "acceso_restringido.php" ?>">TODOMODA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php if ($sesionIniciada): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="catalogo_general.php">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="biyuteria.php">Biyutería</a></li>
                    <li class="nav-item"><a class="nav-link" href="etiquetas_caracteristicas.php">#Hashtags</a></li>
                    <li class="nav-item"><a class="nav-link" href="marcas_colaboracion.php">Colaboraciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="sugerencias_regalo.php">Regalos</a></li>
                    <?php if ($esAdmin): ?>
                        <li class="nav-item"><span class="badge bg-warning text-dark mx-1">ADMIN</span></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="cambiar_password.php">Mi contraseña</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Salir (<?= htmlspecialchars($nombreUsuario) ?>)</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="carrito.php">Carrito #<?= $idCarritoActual ?> (<?= $cantCarrito ?>)</a></li>
                    <li class="nav-item"><a class="nav-link" href="mis_compras.php">Mis compras</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="acceso_restringido.php">Acceso</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="registro.php">Crear cuenta</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
