<?php
// GUÍA DE LECTURA: Muestra una pantalla que informa que se necesita iniciar sesión y ofrece enlaces para entrar o crear una cuenta.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.

// Verifica si todavía no existe una sesión activa.
if (session_status() === PHP_SESSION_NONE) {

    // Si no hay sesión iniciada, crea una nueva o recupera una existente.
    // Esto permite acceder a variables guardadas en $_SESSION.
    session_start();

}

// Intenta obtener el parámetro "desde" enviado por la URL.
// Ejemplo:
// acceso_restringido.php?desde=carrito.php
//
// Si existe, se guarda su valor.
// Si no existe, se guarda una cadena vacía ("").
$paginaSolicitada = $_GET["desde"] ?? "";

// Guarda el título que se mostrará en la pestaña del navegador.
$tituloPagina = "Acceso restringido - TODOMODA";
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Indica que el documento utiliza HTML5 -->
    
    <!-- Define la codificación UTF-8 para permitir caracteres especiales
         como tildes, ñ, símbolos y emojis -->
    <meta charset="UTF-8">

    <!-- Hace que la página se adapte correctamente a celulares,
         tablets y computadoras -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Muestra el título de la página en la pestaña del navegador.
         htmlspecialchars evita que caracteres especiales se interpreten
         como código HTML -->
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>

    <!-- Carga los estilos de Bootstrap desde Internet.
         Bootstrap proporciona componentes ya diseñados como botones,
         tarjetas, formularios y barras de navegación -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Carga la hoja de estilos personalizada del proyecto -->
    <link href="todomoda.css" rel="stylesheet">

</head>

<body>

    <!-- Barra superior de navegación -->
    <nav class="navbar navbar-expand-lg navbar-todomoda">

        <!-- Container centra y limita el ancho del contenido -->
        <div class="container">

            <!-- Logo o nombre de la tienda.
                 Al hacer clic vuelve a esta misma página -->
            <a class="navbar-brand fw-bold" href="acceso_restringido.php">
                TODOMODA
            </a>

            <!-- Contenedor alineado a la derecha con separación entre botones -->
            <div class="ms-auto d-flex gap-2">

                <!-- Botón para ir al formulario de inicio de sesión -->
                <a href="login.php" class="btn btn-light btn-sm fw-bold">
                    Iniciar sesión
                </a>

                <!-- Botón para crear una cuenta nueva -->
                <a href="registro.php" class="btn btn-outline-light btn-sm">
                    Crear cuenta
                </a>

            </div>

        </div>

    </nav>

    <!-- Contenedor principal del mensaje -->
    <div class="container mt-5" style="max-width: 620px;">

        <!-- Tarjeta visual centrada -->
        <div class="card card-todomoda p-4 text-center">

            <!-- Título principal de la advertencia -->
            <h2 class="titulo mb-3">
                No iniciaste sesión
            </h2>

            <!-- Mensaje informativo para el usuario -->
            <p class="mb-2">
                Para navegar por la tienda, ver productos, agregar al carrito o realizar compras, primero tenés que iniciar sesión.
            </p>

            <!-- Se ejecuta solamente si existe un valor en la variable
                 $paginaSolicitada -->
            <?php if ($paginaSolicitada !== ""): ?>

                <!-- Texto pequeño indicando qué página intentó abrir -->
                <p class="text-muted small mb-4">

                    <!-- basename() elimina posibles rutas y deja solamente
                         el nombre del archivo.
                         htmlspecialchars protege la salida HTML. -->

                    Intentaste entrar directamente a:

                    <code>
                        <?php echo htmlspecialchars(basename($paginaSolicitada)); ?>
                    </code>

                </p>

            <?php endif; ?>

            <!-- Contenedor flexible para los botones principales -->
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-2">

                <!-- Botón grande que lleva al login -->
                <a href="login.php" class="btn btn-todomoda btn-lg px-4">
                    Iniciar sesión
                </a>

                <!-- Botón grande que lleva al registro -->
                <a href="registro.php" class="btn btn-outline-secondary btn-lg px-4">
                    Crear cuenta
                </a>

            </div>

            <!-- Sección inferior con enlace para cambiar contraseña -->
            <div class="mt-3">

                <!-- Enlace al formulario de recuperación o cambio
                     de contraseña -->
                <a href="cambiar_password.php" class="small text-muted">
                    ¿Olvidaste o querés actualizar tu contraseña?
                </a>

            </div>

        </div>

    </div>

    <!-- Pie de página fijo en la parte inferior de la ventana -->
    <footer class="text-center text-white py-3 mt-5 footer-todomoda fixed-bottom">

        <!-- Texto informativo del proyecto -->
        Página imitando a TODOMODA - Trabajo Práctico

    </footer>

    <!-- Carga los scripts de Bootstrap.
         Permiten el funcionamiento de componentes interactivos
         como menús desplegables, modales y otros elementos -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
