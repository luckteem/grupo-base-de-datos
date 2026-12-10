<?php
// GUÍA DE LECTURA: Construye el encabezado y el menú de navegación compartidos, mostrando opciones según el estado y rol del usuario.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.

// Comprueba si la variable $con existe.
//
// Normalmente $con contiene la conexión a MySQL.
//
// Si este archivo fue incluido desde otra página que ya abrió
// la conexión, no hace falta volver a cargarla.
if (!isset($con)) {

    // Carga el archivo que administra:
    // - conexión a la base de datos
    // - sesiones
    // - datos del usuario logueado
    include "sesion_usuario.php";

}

// Si la variable $sesionIniciada existe conserva su valor.
// Si no existe, utiliza false como valor predeterminado.
//
// El operador ?? significa:
// "si existe usa ese valor, si no existe usa el de la derecha".
$sesionIniciada = $sesionIniciada ?? false;

// Convierte el id del cliente a entero.
//
// Si no existe, utiliza 0.
$idCliente = (int)($idCliente ?? 0);

// Convierte el número de carrito actual a entero.
//
// Si no existe, utiliza 0.
$idCarritoActual = (int)($idCarritoActual ?? 0);

// Guarda el nombre del usuario.
//
// Si todavía no existe, utiliza una cadena vacía.
$nombreUsuario = $nombreUsuario ?? "";

// Indica si el usuario es administrador.
//
// Si no existe la variable, asume que NO lo es.
$esAdmin = $esAdmin ?? false;

// Variable donde se almacenará la cantidad total
// de productos dentro del carrito.
$cantCarrito = 0;

// Verifica tres condiciones:
//
// 1. Hay sesión iniciada.
// 2. Existe un cliente válido.
// 3. Existe un carrito válido.
//
// Solo si las tres son verdaderas se consulta el carrito.
if (
    $sesionIniciada &&
    $idCliente > 0 &&
    $idCarritoActual > 0
) {

    // Ejecuta una consulta SQL.
    //
    // SUM(cantidad) suma todas las cantidades de los productos.
    //
    // COALESCE(...,0) evita que devuelva NULL cuando el carrito está vacío.
    //
    // Ejemplo:
    // producto A = 2 unidades
    // producto B = 3 unidades
    //
    // Resultado:
    // total = 5
    $qCant = mysqli_query(
        $con,
        "SELECT COALESCE(SUM(cantidad), 0) AS total
         FROM carrito
         WHERE id = $idCarritoActual
         AND id_cliente = $idCliente"
    );

    // Verifica que la consulta funcionó correctamente
    // y además que existe una fila de resultado.
    if ($qCant && ($f = mysqli_fetch_assoc($qCant))) {

        // Convierte el total a entero y lo guarda.
        //
        // Luego se mostrará junto al botón del carrito.
        $cantCarrito = (int)$f["total"];

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Permite usar caracteres especiales como tildes y ñ -->
    <meta charset="UTF-8">

    <!-- Hace la página adaptable a celulares y tablets -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Título de la pestaña del navegador.
         Si $tituloPagina existe lo utiliza.
         Si no existe muestra "TODOMODA". -->
    <title>
        <?= htmlspecialchars($tituloPagina ?? "TODOMODA") ?>
    </title>

    <!-- Carga Bootstrap desde Internet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Carga los estilos propios del proyecto -->
    <link href="todomoda.css" rel="stylesheet">

</head>

<body>

<!-- Barra de navegación principal -->
<nav class="navbar navbar-expand-lg navbar-todomoda">

    <!-- Contenedor centrado de Bootstrap -->
    <div class="container">

        <!-- Logo principal.
             Dependiendo del estado de sesión
             lleva a una página diferente. -->

        <a class="navbar-brand fw-bold"
           href="<?= $sesionIniciada ? "index.php" : "acceso_restringido.php" ?>">

            TODOMODA

        </a>

        <!-- Botón hamburguesa para dispositivos móviles.
             Permite desplegar el menú en pantallas pequeñas. -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Menú colapsable de Bootstrap -->
        <div class="collapse navbar-collapse" id="menu">

            <!-- Lista principal de enlaces -->
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!-- Si el usuario inició sesión -->
                <?php if ($sesionIniciada): ?>

                    <!-- Enlace al inicio -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Inicio
                        </a>
                    </li>

                    <!-- Enlace al catálogo principal -->
                    <li class="nav-item">
                        <a class="nav-link" href="catalogo_general.php">
                            Catálogo
                        </a>
                    </li>

                    <!-- Acceso directo a Biyutería -->
                    <li class="nav-item">
                        <a class="nav-link" href="biyuteria.php">
                            Biyutería
                        </a>
                    </li>

                    <!-- Acceso a hashtags y etiquetas -->
                    <li class="nav-item">
                        <a class="nav-link" href="etiquetas_caracteristicas.php">
                            #Hashtags
                        </a>
                    </li>

                    <!-- Acceso a marcas colaboradoras -->
                    <li class="nav-item">
                        <a class="nav-link" href="marcas_colaboracion.php">
                            Colaboraciones
                        </a>
                    </li>

                    <!-- Acceso a ideas de regalos -->
                    <li class="nav-item">
                        <a class="nav-link" href="sugerencias_regalo.php">
                            Regalos
                        </a>
                    </li>

                    <!-- Solo aparece para administradores -->
                    <?php if ($esAdmin): ?>

                        <li class="nav-item">

                            <!-- Insignia visual para indicar
                                 que el usuario es administrador -->
                            <span class="badge bg-warning text-dark mx-1">

                                ADMIN

                            </span>

                        </li>

                    <?php endif; ?>

                    <!-- Permite cambiar la contraseña -->
                    <li class="nav-item">
                        <a class="nav-link" href="cambiar_password.php">
                            Mi contraseña
                        </a>
                    </li>

                    <!-- Cierra la sesión del usuario -->
                    <li class="nav-item">

                        <a class="nav-link" href="logout.php">

                            <!-- Muestra el nombre del usuario actual -->
                            Salir (<?= htmlspecialchars($nombreUsuario) ?>)

                        </a>

                    </li>

                    <!-- Acceso al carrito -->
                    <li class="nav-item">

                        <a class="nav-link fw-bold" href="carrito.php">

                            <!-- Muestra:
                                 número de carrito
                                 cantidad total de productos -->

                            Carrito #<?= $idCarritoActual ?>
                            (<?= $cantCarrito ?>)

                        </a>

                    </li>

                    <!-- Historial de compras realizadas -->
                    <li class="nav-item">
                        <a class="nav-link" href="mis_compras.php">
                            Mis compras
                        </a>
                    </li>

                <!-- Si el usuario NO inició sesión -->
                <?php else: ?>

                    <!-- Acceso restringido -->
                    <li class="nav-item">
                        <a class="nav-link" href="acceso_restringido.php">
                            Acceso
                        </a>
                    </li>

                    <!-- Ir a iniciar sesión -->
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            Iniciar sesión
                        </a>
                    </li>

                    <!-- Crear nueva cuenta -->
                    <li class="nav-item">
                        <a class="nav-link" href="registro.php">
                            Crear cuenta
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>
