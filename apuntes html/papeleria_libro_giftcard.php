<?php

// Categoría: 13. Papelería, Libros y Gift Card

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Se mostrará en la pestaña del navegador.
$titulo = "13. Papelería, Libros y Gift Card";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no inició sesión,
// es redirigido automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión con la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// t es un alias para la tabla papeleria_libro_giftcard.
// e es un alias para la tabla etiquetas_caracteristicas.
//
// LEFT JOIN relaciona ambas tablas mediante:
//
// t.id_etiqueta = e.id
//
// Esto permite mostrar el hashtag asociado
// a cada producto.
//
// Se utiliza LEFT JOIN para mostrar todos los productos,
// incluso si alguno no tiene etiqueta.
//
// ORDER BY t.id ordena los registros por ID.

$sql = "SELECT t.producto,
               t.uso_tipo,
               t.precio,
               t.stock,
               e.hashtag
        FROM papeleria_libro_giftcard t
        LEFT JOIN etiquetas_caracteristicas e
        ON t.id_etiqueta = e.id
        ORDER BY t.id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>13. Papelería, Libros y Gift Card</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/papeleria_libro_giftcard.svg"
        alt="13. Papelería, Libros y Gift Card">

    </p>


    <!-- Tabla que mostrará todos los productos -->

    <table>

        <!-- Encabezados de columnas -->

        <tr>

            <th>Producto</th>

            <th>Uso</th>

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
        // Cada vuelta del ciclo genera una nueva fila
        // dentro de la tabla HTML.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre del producto -->

            <td>

                <?php

                echo $fila["producto"];

                ?>

            </td>


            <!-- Tipo de uso del producto -->

            <td>

                <?php

                // Muestra para qué sirve el producto.
                // Ejemplo:
                // Papelería
                // Libro
                // Gift Card

                echo $fila["uso_tipo"];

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

                    // Si hay unidades disponibles,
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