<?php
// Menú de arriba. Lo incluye header.php, así no se repite en cada página.
$cantidadCarrito = 0;
if ($sesionIniciada) {
    $resultadoCantidad = mysqli_query($con, "SELECT COALESCE(SUM(cantidad), 0) AS total FROM carrito WHERE id = $idCarritoActual AND id_cliente = $idCliente");
    $cantidadCarrito = mysqli_fetch_assoc($resultadoCantidad)["total"];

    $paginaInicio = "index.php";
    $enlaces = [
        "index.php" => "Inicio",
        "catalogo_general.php" => "Catálogo",
        "subcategorias/biyuteria.php" => "Biyutería",
        "etiquetas_caracteristicas.php" => "#Hashtags",
        "marcas_colaboracion.php" => "Colaboraciones",
        "sugerencias_regalo.php" => "Regalos",
        "cambiar_password.php" => "Mi contraseña",
        "mis_compras.php" => "Mis compras"
    ];
} else {
    $paginaInicio = "acceso_restringido.php";
    $enlaces = [
        "acceso_restringido.php" => "Acceso",
        "login.php" => "Iniciar sesión",
        "registro.php" => "Crear cuenta"
    ];
}
?>
<nav class="navbar navbar-expand-lg navbar-todomoda">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $raiz . $paginaInicio ?>">TODOMODA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($enlaces as $pagina => $texto): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz . $pagina ?>"><?= $texto ?></a></li>
                <?php endforeach; ?>

                <?php if ($sesionIniciada): ?>
                    <?php if ($esAdmin): ?>
                        <li class="nav-item"><span class="badge bg-warning text-dark mx-1">ADMIN</span></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $raiz ?>logica/logout.php">Salir (<?= htmlspecialchars($nombreUsuario) ?>)</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold" href="<?= $raiz ?>carrito.php">Carrito #<?= $idCarritoActual ?> (<?= $cantidadCarrito ?>)</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
