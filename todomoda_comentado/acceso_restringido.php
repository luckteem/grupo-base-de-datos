<?php
// aquí empieza el código PHP
// session_status(): dice si la sesión está abierta; if: ejecuta solo si la condición es verdadera; === compara valor y tipo
if (session_status() === PHP_SESSION_NONE) {
    // session_start(): abre la sesión
    session_start();
// cierra el bloque o la lista abierta arriba
}
// ?? usa lo de la derecha si no existe lo de la izquierda; $paginaSolicitada: página a la que se quiso entrar; $_GET: datos que llegan por la dirección (URL)
$paginaSolicitada = $_GET["desde"] ?? "";
// $tituloPagina: título de la pestaña
$tituloPagina = "Acceso restringido - TODOMODA";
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
<?php /* <title>: título de la pestaña; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $tituloPagina: título de la pestaña */ ?>
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>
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
<?php /* <a>: enlace */ ?>
            <a class="navbar-brand fw-bold" href="acceso_restringido.php">TODOMODA</a>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="ms-auto d-flex gap-2">
<?php /* <a>: enlace */ ?>
                <a href="login.php" class="btn btn-light btn-sm fw-bold">Iniciar sesión</a>
<?php /* <a>: enlace */ ?>
                <a href="registro.php" class="btn btn-outline-light btn-sm">Crear cuenta</a>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* cierra una etiqueta HTML */ ?>
    </nav>

<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="container mt-5" style="max-width: 620px;">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="card card-todomoda p-4 text-center">
<?php /* <h2>: título */ ?>
            <h2 class="titulo mb-3">No iniciaste sesión</h2>
<?php /* <p>: párrafo */ ?>
            <p class="mb-2">
<?php /* texto o continuación del HTML */ ?>
                Para navegar por la tienda, ver productos, agregar al carrito o realizar compras, primero tenés que iniciar sesión.
<?php /* cierra una etiqueta HTML */ ?>
            </p>
<?php /* if: ejecuta solo si la condición es verdadera; !== significa distinto; $paginaSolicitada: página a la que se quiso entrar */ ?>
            <?php if ($paginaSolicitada !== ""): ?>
<?php /* <p>: párrafo */ ?>
                <p class="text-muted small mb-4">
<?php /* <code>: texto como código; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; basename(): deja solo el nombre del archivo; $paginaSolicitada: página a la que se quiso entrar */ ?>
                    Intentaste entrar directamente a: <code><?php echo htmlspecialchars(basename($paginaSolicitada)); ?></code>
<?php /* cierra una etiqueta HTML */ ?>
                </p>
<?php /* endif: termina el if */ ?>
            <?php endif; ?>

<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-2">
<?php /* <a>: enlace */ ?>
                <a href="login.php" class="btn btn-todomoda btn-lg px-4">Iniciar sesión</a>
<?php /* <a>: enlace */ ?>
                <a href="registro.php" class="btn btn-outline-secondary btn-lg px-4">Crear cuenta</a>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* <div>: caja que agrupa contenido */ ?>
            <div class="mt-3">
<?php /* <a>: enlace */ ?>
                <a href="cambiar_password.php" class="small text-muted">¿Olvidaste o querés actualizar tu contraseña?</a>
<?php /* cierra una etiqueta HTML */ ?>
            </div>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* cierra una etiqueta HTML */ ?>
    </div>

<?php /* <footer>: pie de página */ ?>
    <footer class="text-center text-white py-3 mt-5 footer-todomoda fixed-bottom">
<?php /* texto o continuación del HTML */ ?>
        Página imitando a TODOMODA - Trabajo Práctico
<?php /* cierra una etiqueta HTML */ ?>
    </footer>
<?php /* <script>: carga JavaScript */ ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php /* cierra una etiqueta HTML */ ?>
</body>
<?php /* cierra una etiqueta HTML */ ?>
</html>
