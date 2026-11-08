<?php

// Categoría: 1. Catálogo General
// Esta página funciona como índice.
// No muestra productos ni precios.
// Solo muestra las subcategorías disponibles.

// Ruta base.
// Como estamos dentro de la carpeta categorias,
// debemos subir un nivel para volver a la raíz.
$base = "../";

// Título de la página.
$titulo = "1. Catálogo General";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si no hay sesión iniciada,
// redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión a la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// Obtiene únicamente:
//
// subcategoria -> nombre visible
// archivo -> página a la que debe ir
//
// ORDER BY id ordena las subcategorías.

$sql = "SELECT subcategoria,
               archivo
        FROM catalogo_general
        ORDER BY id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal -->

    <h2>1. Catálogo General</h2>


    <!-- Imagen representativa del catálogo -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/catalogo_general.svg"
        alt="1. Catálogo General">

    </p>


    <!-- Mensaje explicativo -->

    <p class="centro">

        Tocá una subcategoría para ver sus productos y precios.

    </p>


    <!-- Tabla con las subcategorías -->

    <table>

        <!-- Encabezado -->

        <tr>

            <th>Subcategoría</th>

            <th>Productos y precios</th>

        </tr>


        <?php

        // while recorre todas las subcategorías obtenidas.
        //
        // mysqli_fetch_assoc convierte cada fila
        // en un array asociativo.
        //
        // Cada recorrido genera una fila de la tabla.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre de la subcategoría -->

            <td>

                <a href="<?php echo $fila["archivo"]; ?>">

                    <?php

                    // Muestra el nombre de la subcategoría.
                    // Ejemplo:
                    // Accesorios
                    // Biyutería
                    // Make Up

                    echo $fila["subcategoria"];

                    ?>

                </a>

            </td>


            <!-- Enlace para ver productos -->

            <td>

                <a href="<?php echo $fila["archivo"]; ?>">

                    Ver precios →

                </a>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todas las subcategorías.

        ?>

    </table>


    <!-- Botón para volver al inicio -->

    <p class="centro">

        <a
        class="boton"
        href="../index.php">

            ← Volver al inicio

        </a>

    </p>

</main>

<?php

// Incluye el pie de página común.
// Cierra el body y html del sitio.
include "../php/includes/footer.php";

?>