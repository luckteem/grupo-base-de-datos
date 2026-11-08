<?php

// Categoría: 9. Accesorios de Pelo

// Ruta base.
// Como estamos dentro de la carpeta categorias,
// debemos subir una carpeta para volver a la raíz.
$base = "../";

// Título de la página.
$titulo = "9. Accesorios de Pelo";


// Incluye proteger.php.
// Inicia la sesión.
// Verifica que exista $_SESSION["id"].
// Si el usuario no inició sesión,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión con la base de datos.
include "../php/conexion.php";


// Incluye el encabezado común.
// Carga HTML, CSS, menú y navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla accesorios_pelo.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN une ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Se utiliza LEFT JOIN para mostrar todos los productos,
// incluso si alguno no tiene etiqueta asociada.
//
// ORDER BY t.id ordena los resultados según el ID.

$sql = "SELECT t.producto,
               t.precio,
               t.stock,
               e.hashtag
        FROM accesorios_pelo t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta en MySQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título visible de la categoría -->

    <h2>9. Accesorios de Pelo</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/accesorios_pelo.svg"
        alt="9. Accesorios de Pelo">

    </p>


    <!-- Tabla donde se mostrarán los productos -->

    <table>

        <!-- Encabezado de la tabla -->

        <tr>

            <th>Producto</th>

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
        // Se repetirá una vez por cada producto.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre del producto -->

            <td>

                <?php echo $fila["producto"]; ?>

            </td>


            <!-- Precio -->

            <td>

                $

                <?php

                // number_format da formato al número.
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

                // Si stock es igual a 0
                // muestra "Agotado".

                if ($fila["stock"] == 0) {

                    echo "Agotado";

                }

                else {

                    // Si tiene unidades disponibles
                    // muestra el valor del stock.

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
        // Cuando termina significa que ya se mostraron
        // todos los productos encontrados.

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


        <!-- Vuelve al inicio -->

        <a
        class="boton"
        href="../index.php">

            Volver al inicio

        </a>

    </p>

</main>

<?php

// Incluye el pie de página común del sitio.
include "../php/includes/footer.php";

?>