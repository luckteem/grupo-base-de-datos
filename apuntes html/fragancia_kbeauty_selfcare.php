<?php

// Categoría: 12. Fragancia, K-Beauty y Self-Care

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Aparece en la pestaña del navegador.
$titulo = "12. Fragancia, K-Beauty y Self-Care";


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
// Carga HTML, CSS y el menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla fragancia_kbeauty_selfcare.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Esto permite obtener el hashtag asociado
// a cada producto.
//
// Se utiliza LEFT JOIN para mostrar todos los productos,
// incluso aquellos que no tengan etiqueta.
//
// ORDER BY t.id ordena los resultados por ID.

$sql = "SELECT t.categoria,
               t.producto,
               t.precio,
               t.stock,
               e.hashtag
        FROM fragancia_kbeauty_selfcare t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL en MySQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>12. Fragancia, K-Beauty y Self-Care</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/fragancia_kbeauty_selfcare.svg"
        alt="12. Fragancia, K-Beauty y Self-Care">

    </p>


    <!-- Tabla que mostrará todos los productos -->

    <table>

        <!-- Encabezados de las columnas -->

        <tr>

            <th>Categoría</th>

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
        // Cada vuelta del ciclo genera una fila nueva
        // dentro de la tabla HTML.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Categoría del producto -->

            <td>

                <?php

                // Muestra la categoría.
                // Ejemplo:
                // Fragancia
                // K-Beauty
                // Self-Care

                echo $fila["categoria"];

                ?>

            </td>


            <!-- Nombre del producto -->

            <td>

                <?php

                echo $fila["producto"];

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
        // Ya se mostraron todos los productos.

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
// Cierra el HTML de la página.
include "../php/includes/footer.php";

?>