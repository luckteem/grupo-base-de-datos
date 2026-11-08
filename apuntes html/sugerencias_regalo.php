<?php

// Categoría: 5. Sugerencias de Regalo

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Se mostrará en la pestaña del navegador.
$titulo = "5. Sugerencias de Regalo";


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
// Obtiene dos columnas:
//
// para_quien -> para quién está pensado el regalo
// idea -> sugerencia de regalo
//
// FROM indica de qué tabla se obtienen los datos.
//
// ORDER BY id ordena los registros por ID.

$sql = "SELECT para_quien,
               idea
        FROM sugerencias_regalo
        ORDER BY id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal -->

    <h2>5. Sugerencias de Regalo</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/sugerencias_regalo.svg"
        alt="5. Sugerencias de Regalo">

    </p>


    <!-- Tabla donde se mostrarán las sugerencias -->

    <table>

        <!-- Encabezados de las columnas -->

        <tr>

            <th>Para quién</th>

            <th>Idea</th>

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

            <!-- Destinatario del regalo -->

            <td>

                <?php

                // Muestra para quién está pensada
                // la sugerencia.
                //
                // Ejemplo:
                // Amiga
                // Hermana
                // Niña
                // Mamá

                echo $fila["para_quien"];

                ?>

            </td>


            <!-- Idea de regalo -->

            <td>

                <?php

                // Muestra la sugerencia de regalo
                // correspondiente.

                echo $fila["idea"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todas las sugerencias de regalo.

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
// Cierra el body y el html de la página.
include "../php/includes/footer.php";

?>