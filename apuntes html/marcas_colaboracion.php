<?php

// Categoría: 4. Marcas de Colaboración

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Se mostrará en la pestaña del navegador.
$titulo = "4. Marcas de Colaboración";


// Incluye proteger.php.
//
// Inicia la sesión.
// Verifica si existe $_SESSION["id"].
// Si el usuario no inició sesión,
// lo redirige automáticamente al login.
include "../php/includes/proteger.php";


// Incluye la conexión con la base de datos.
include "../php/conexion.php";


// Incluye la cabecera común del sitio.
// Carga HTML, CSS y menú de navegación.
include "../php/includes/header.php";


// Consulta SQL.
//
// Obtiene las columnas:
//
// marca
// coleccion
//
// de la tabla marcas_colaboracion.
//
// ORDER BY id ordena los registros por ID.

$sql = "SELECT marca,
               coleccion
        FROM marcas_colaboracion
        ORDER BY id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal -->

    <h2>4. Marcas de Colaboración</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/marcas_colaboracion.svg"
        alt="4. Marcas de Colaboración">

    </p>


    <!-- Tabla que mostrará todas las marcas -->

    <table>

        <!-- Encabezados de columnas -->

        <tr>

            <th>Marca</th>

            <th>Colección</th>

        </tr>


        <?php

        // while recorre todos los registros obtenidos.
        //
        // mysqli_fetch_assoc convierte cada fila
        // en un array asociativo.
        //
        // Cada vuelta genera una nueva fila en la tabla.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <!-- Nombre de la marca -->

            <td>

                <?php

                // Muestra la marca colaboradora.
                // Ejemplo:
                // Disney
                // Hello Kitty
                // Sanrio

                echo $fila["marca"];

                ?>

            </td>


            <!-- Nombre de la colección -->

            <td>

                <?php

                // Muestra la colección asociada
                // a esa marca.

                echo $fila["coleccion"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todas las marcas y colecciones.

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
// Cierra el body y el html.
include "../php/includes/footer.php";

?>