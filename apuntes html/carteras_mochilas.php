<?php

// Categoría: 7. Carteras y Mochilas

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Aparecerá en la pestaña del navegador.
$titulo = "7. Carteras y Mochilas";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica que exista $_SESSION["id"].
// Si no existe una sesión activa,
// redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión con MySQL.
include "../php/conexion.php";


// Incluye la cabecera común.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla carteras_mochilas.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Se utiliza LEFT JOIN para que aparezcan
// todos los productos aunque alguno no tenga hashtag.
//
// ORDER BY t.id ordena los registros por ID.

$sql = "SELECT t.modelo,
               t.precio,
               t.stock,
               e.hashtag
        FROM carteras_mochilas t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta en la base de datos.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>7. Carteras y Mochilas</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/carteras_mochilas.svg"
        alt="7. Carteras y Mochilas">

    </p>


    <!-- Tabla que mostrará los productos -->

    <table>

        <!-- Encabezados de columnas -->

        <tr>

            <th>Modelo</th>

            <th>Precio</th>

            <th>Stock</th>

            <th>Etiqueta</th>

        </tr>


        <?php

        // while recorre una por una todas las filas
        // obtenidas por la consulta SQL.
        //
        // mysqli_fetch_assoc convierte cada registro
        // en un array asociativo.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Modelo de cartera o mochila -->

            <td>

                <?php

                echo $fila["modelo"];

                ?>

            </td>


            <!-- Precio -->

            <td>

                $

                <?php

                // number_format da formato al precio.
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

                // Si stock es igual a cero,
                // muestra la palabra "Agotado".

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

                echo $fila["hashtag"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Todos los productos fueron mostrados en la tabla.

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

// Incluye el pie de página común del sitio.
include "../php/includes/footer.php";

?>