<?php

// Catálogo TODOMODA (página principal)
// Esta página muestra todas las categorías disponibles.

// Ruta base.
// Como index.php está en la raíz del proyecto,
// no necesita subir carpetas.
$base = "";

// Título que aparecerá en la pestaña del navegador.
$titulo = "Catálogo";


// Incluye proteger.php.
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si no existe, redirige al login.
include "php/includes/proteger.php";


// Incluye la conexión a la base de datos.
include "php/conexion.php";


// Array asociativo.
// Guarda el nombre de las tablas y el texto que verá el usuario.
//
// "nombre_tabla" => "nombre visible"

$categorias = array(

    "catalogo_general" => "1. Catálogo General",

    "accesorios" => "2. Accesorios",

    "etiquetas_caracteristicas" =>
    "3. Etiquetas Características",

    "marcas_colaboracion" =>
    "4. Marcas de Colaboración",

    "sugerencias_regalo" =>
    "5. Sugerencias de Regalo",

    "seccion_infantil" =>
    "6. Sección Infantil",

    "carteras_mochilas" =>
    "7. Carteras y Mochilas",

    "biyuteria" =>
    "8. Biyutería",

    "accesorios_pelo" =>
    "9. Accesorios de Pelo",

    "cinturones" =>
    "10. Cinturones",

    "make_up" =>
    "11. Make Up",

    "fragancia_kbeauty_selfcare" =>
    "12. Fragancia, K-Beauty y Self-Care",

    "papeleria_libro_giftcard" =>
    "13. Papelería, Libros y Gift Card",

    "invierno_botellas_loncheras" =>
    "14. Invierno, Botellas y Loncheras",

    "peluches_tazas" =>
    "15. Peluches y Tazas"

);


// Incluye la cabecera del sitio.
// Carga HTML, CSS, menú y navegación.
include "php/includes/header.php";

?>

<main>

    <!-- Título principal de la página -->

    <h2>Categorías</h2>

    <!-- Contenedor con diseño grid -->
    <!-- Aquí se mostrarán todas las tarjetas -->

    <div class="grid">

        <?php

        // foreach recorre el array completo.

        // $tabla guarda el nombre de la tabla
        // Ej: accesorios

        // $nombre guarda el texto visible
        // Ej: 2. Accesorios

        foreach ($categorias as $tabla => $nombre) {

            // Consulta SQL.

            // COUNT(*) cuenta cuántos registros
            // existen dentro de la tabla.

            $resultado = mysqli_query(
                $con,
                "SELECT COUNT(*) AS total FROM " . $tabla
            );

            // Convierte el resultado en un array asociativo.

            $fila = mysqli_fetch_assoc($resultado);

        ?>

        <!-- Tarjeta de categoría -->

        <a class="card"
           href="categorias/<?php echo $tabla; ?>.php">

            <!-- Imagen de la categoría -->

            <img
                src="img/categorias/<?php echo $tabla; ?>.svg"
                alt="<?php echo $nombre; ?>"
            >

            <!-- Nombre de la categoría -->

            <h3>

                <?php echo $nombre; ?>

            </h3>

            <!-- Cantidad de registros -->

            <p>

                <?php echo $fila["total"]; ?>

                registros

            </p>

        </a>

        <?php

        }

        // Fin del foreach.
        // Cuando termina, ya se generaron
        // las 15 tarjetas automáticamente.

        ?>

    </div>

</main>

<?php

// Incluye el pie de página.
// Cierra body y html.
include "php/includes/footer.php";

?>