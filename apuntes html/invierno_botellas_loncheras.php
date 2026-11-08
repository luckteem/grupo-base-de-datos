<?php

// Categoría: 14. Invierno, Botellas y Loncheras

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Aparecerá en la pestaña del navegador.
$titulo = "14. Invierno, Botellas y Loncheras";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no inició sesión,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión a la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común del sitio.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla invierno_botellas_loncheras.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Gracias a esto se puede obtener el hashtag
// que corresponde a cada producto.
//
// Se utiliza LEFT JOIN para que aparezcan
// todos los productos, incluso si alguno
// no tiene etiqueta asociada.
//
// ORDER BY t.id ordena los registros por ID.

$sql = "SELECT t.producto,
               t.temporada,
               t.precio,
               t.stock,
               e.hashtag
        FROM invierno_botellas_loncheras t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>14. Invierno, Botellas y Loncheras</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/invierno_botellas_loncheras.svg"
        alt="14. Invierno, Botellas y Loncheras">

    </p>


    <!-- Tabla donde se mostrarán los productos -->

    <table>

        <!-- Encabezados de columnas -->

        <tr>

            <th>Producto</th>

            <th>Temporada</th>

            <th>Precio</th>

            <th>Stock</th>

            <th>Etiqueta</th>

        </tr>


        <?php

        // while recorre todos los registros obtenidos.
        //
        // mysqli_fetch_assoc convierte cada fila
        // en un array asociativo.
        //
        // Cada vuelta del ciclo genera una fila nueva
        // dentro de la tabla.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre del producto -->

            <td>

                <?php

                echo $fila["producto"];

                ?>

            </td>


            <!-- Temporada a la que pertenece -->

            <td>

                <?php

                // Muestra la temporada del producto.
                // Ejemplo:
                // Invierno
                // Verano

                echo $fila["temporada"];

                ?>

            </td>


            <!-- Precio -->

            <td>

                $

                <?php

                // number_format formatea los números.
                //
                // Ejemplo:
                // 15000
                //
                // se muestra como:
                // 15.000

                echo number_format(
                    $fila["precio"],
                    0,
                    ",",
                    "."
                );

                ?>

            </td>


            <!-- Stock -->

            <td>

                <?php

                // Si el stock es igual a 0,
                // muestra "Agotado".

                if ($fila["stock"] == 0) {

                    echo "Agotado";

                }

                else {

                    // Si hay unidades disponibles,
                    // muestra la cantidad en stock.

                    echo $fila["stock"];

                }

                ?>

            </td>


            <!-- Hashtag obtenido mediante LEFT JOIN -->

            <td class="etiqueta">

                <?php

                echo $fila["hashtag"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todos los productos de la categoría.

        ?>

    </table>


    <!-- Botones de navegación -->

    <p class="centro">

        <!-- Regresa al catálogo general -->

        <a
        class="boton"
        href="catalogo_general.php">

            ← Catálogo general

        </a>


        <!-- Regresa a la página principal -->

        <a
        class="boton"
        href="../index.php">

            Volver al inicio

        </a>

    </p>

</main>

<?php

// Incluye el pie de página común.
// Cierra el HTML de la página.
include "../php/includes/footer.php";

?>