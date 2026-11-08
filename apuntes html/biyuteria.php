<?php

// Categoría: 8. Biyutería

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debemos subir un nivel para llegar a la raíz del proyecto.
$base = "../";

// Título de la página.
// Aparece en la pestaña del navegador.
$titulo = "8. Biyutería";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no inició sesión,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión a la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias de la tabla biyuteria.
// e es un alias de la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas usando:
//
// t.id_etiqueta = e.id
//
// Se usa LEFT JOIN para mostrar todos los productos,
// incluso aquellos que no tienen hashtag asociado.
//
// ORDER BY t.id ordena los resultados por ID.

$sql = "SELECT t.producto,
               t.material,
               t.precio,
               t.stock,
               e.hashtag
        FROM biyuteria t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>8. Biyutería</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/biyuteria.svg"
        alt="8. Biyutería">

    </p>


    <!-- Tabla donde se mostrarán todos los productos -->

    <table>

        <!-- Encabezados de las columnas -->

        <tr>

            <th>Producto</th>

            <th>Material</th>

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
        // El ciclo continúa hasta que no queden más registros.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre del producto -->

            <td>

                <?php

                echo $fila["producto"];

                ?>

            </td>


            <!-- Material del producto -->

            <td>

                <?php

                // Muestra el material.
                // Ejemplo: Acero, Plata, Metal, etc.

                echo $fila["material"];

                ?>

            </td>


            <!-- Precio -->

            <td>

                $

                <?php

                // number_format formatea el número.
                //
                // Por ejemplo:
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

                // Si no hay stock,
                // muestra "Agotado".

                if ($fila["stock"] == 0) {

                    echo "Agotado";

                }

                else {

                    // Si hay stock,
                    // muestra la cantidad disponible.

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

// Incluye el pie de página común del sitio.
include "../php/includes/footer.php";

?>