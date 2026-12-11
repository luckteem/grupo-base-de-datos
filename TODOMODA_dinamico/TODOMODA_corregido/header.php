<?php
if (!isset($con)) {
    include "sesion_usuario.php";
}
$sesionIniciada  = $sesionIniciada ?? false;
$idCliente       = (int)($idCliente ?? 0);
$idCarritoActual = (int)($idCarritoActual ?? 0);
$nombreUsuario   = $nombreUsuario ?? "";
$esAdmin         = $esAdmin ?? false;

$cantCarrito = 0;
if ($sesionIniciada && $idCliente > 0 && $idCarritoActual > 0) {
    $qCant = mysqli_query($con, "SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    if ($qCant && ($f = mysqli_fetch_assoc($qCant))) {
        $cantCarrito = (int)$f["total"];
    }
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

        <div class="d-flex flex-wrap align-items-center gap-3">
            <?php if ($sesionIniciada): ?>
                <a class="nav-link" href="catalogo_general.php">Catálogo</a>
                <a class="nav-link" href="carrito.php">Carrito (<?= $cantCarrito ?>)</a>
                <a class="nav-link" href="mis_compras.php">Mis compras</a>
                <a class="nav-link" href="cambiar_password.php">Cambiar contraseña</a>
                <?php if ($esAdmin): ?>
                    <span class="badge bg-warning text-dark">ADMIN</span>
                <?php endif; ?>
                <a class="nav-link" href="logout.php">Cerrar sesión</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Iniciar sesión</a>
                <a class="nav-link" href="registro.php">Crear cuenta</a>
                <a class="nav-link" href="cambiar_password.php">Cambiar contraseña</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
