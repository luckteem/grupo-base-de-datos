<?php

// Categoría: 2. Accesorios

// Ruta base.
// Como este archivo está dentro de la carpeta "categorias",
// debe subir un nivel para acceder a la raíz del proyecto.
$base = "../";

// Título que aparecerá en la pestaña del navegador.
$titulo = "2. Accesorios";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no está logueado,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión a la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común del sitio.
// Carga el HTML inicial, CSS y menú.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla accesorios.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Se utiliza LEFT JOIN para mostrar todos los accesorios,
// tengan o no una etiqueta asociada.
//
// ORDER BY t.id ordena los resultados por ID.

$sql = "SELECT t.tipo,
               t.color,
               t.precio,
               t.stock,
               e.hashtag
        FROM accesorios t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal -->

    <h2>2. Accesorios</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/accesorios.svg"
        alt="2. Accesorios">

    </p>


    <!-- Tabla que mostrará todos los accesorios -->

    <table>

        <!-- Encabezado de la tabla -->

        <tr>

            <th>Tipo</th>

            <th>Color</th>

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
        // El ciclo se repite hasta que no queden registros.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Tipo de accesorio -->

            <td>

                <?php

                // Muestra el tipo.
                // Ejemplo: Collar, Pulsera, Anillo.

                echo $fila["tipo"];

                ?>

            </td>


            <!-- Color -->

            <td>

                <?php

                // Muestra el color del accesorio.

                echo $fila["color"];

                ?>

            </td>


            <!-- Precio -->

            <td>

                $

                <?php

                // number_format formatea números.
                //
                // Ejemplo:
                //
                // 15000
                //
                // se muestra como:
                //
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

                // Si stock es igual a 0,
                // muestra "Agotado".

                if ($fila["stock"] == 0) {

                    echo "Agotado";

                }

                else {

                    // Si tiene stock disponible,
                    // muestra la cantidad.

                    echo $fila["stock"];

                }

                ?>

            </td>


            <!-- Hashtag obtenido mediante LEFT JOIN -->

            <td class="etiqueta">

                <?php

                // Muestra la etiqueta asociada al producto.

                echo $fila["hashtag"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todos los productos encontrados.

        ?>

    </table>


    <!-- Botones de navegación -->

    <p class="centro">

        <!-- Vuelve al catálogo general -->

        <a
        class="boton"
        href="catalogo_general.php">

            ← Catálogo general

        </a>


        <!-- Vuelve al inicio del proyecto -->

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