<?php
$raiz = "";
include $raiz . "logica/sesion_usuario.php";

// requiere_sesion.php guarda aquí la página a la que se intentó entrar
$paginaPedida = $_SESSION["pagina_pedida"] ?? "";
unset($_SESSION["pagina_pedida"]);

$tituloPagina = "Acceso restringido - TODOMODA";
include $raiz . "logica/header.php";
?>
<div class="container mt-5" style="max-width: 620px;">
    <div class="card card-todomoda p-4 text-center">
        <h2 class="titulo mb-3">No iniciaste sesión</h2>
        <p class="mb-2">
            Para navegar por la tienda, ver productos, agregar al carrito o realizar compras, primero tenés que iniciar sesión.
        </p>
        <?php if ($paginaPedida !== ""): ?>
            <p class="text-muted small mb-4">
                Intentaste entrar directamente a: <code><?= htmlspecialchars($paginaPedida) ?></code>
            </p>
        <?php endif; ?>

        <div class="d-flex justify-content-center gap-3 flex-wrap mt-2">
            <a href="login.php" class="btn btn-todomoda btn-lg px-4">Iniciar sesión</a>
            <a href="registro.php" class="btn btn-outline-secondary btn-lg px-4">Crear cuenta</a>
        </div>
        <div class="mt-3">
            <a href="cambiar_password.php" class="small text-muted">¿Olvidaste o querés actualizar tu contraseña?</a>
        </div>
    </div>
</div>
<?php include $raiz . "logica/footer.php"; ?>
