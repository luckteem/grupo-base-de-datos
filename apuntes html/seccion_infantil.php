<?php

// Categoría: 6. Sección Infantil

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Se mostrará en la pestaña del navegador.
$titulo = "6. Sección Infantil";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no inició sesión,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión con la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla seccion_infantil.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Esto permite mostrar el hashtag relacionado
// con cada producto.
//
// Se utiliza LEFT JOIN para que aparezcan todos los productos,
// aunque alguno no tenga etiqueta.
//
// ORDER BY t.id ordena los registros por ID.

$sql = "SELECT t.personaje,
               t.producto,
               t.precio,
               t.stock,
               e.hashtag
        FROM seccion_infantil t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>6. Sección Infantil</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/seccion_infantil.svg"
        alt="6. Sección Infantil">

    </p>


    <!-- Tabla donde se mostrarán todos los productos -->

    <table>

        <!-- Encabezados de las columnas -->

        <tr>

            <th>Personaje</th>

            <th>Producto</th>

            <th>Precio</th>

            <th>Stock</th>

            <th>Etiqueta</th>

        </tr>


        <?php

        // while recorre todos los registros obtenidos.
        //
        // mysqli_fetch_assoc convierte cada registro
        // en un array asociativo.
        //
        // Cada vuelta del ciclo genera una nueva fila
        // dentro de la tabla HTML.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Personaje asociado al producto -->

            <td>

                <?php

                // Muestra el personaje relacionado.
                // Ejemplo:
                // Stitch
                // Hello Kitty
                // My Melody

                echo $fila["personaje"];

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

                // number_format sirve para formatear números.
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

                    // Si hay stock disponible,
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
        // Ya se mostraron todos los productos encontrados.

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
// Cierra el body y el html de la página.
include "../php/includes/footer.php";

?>