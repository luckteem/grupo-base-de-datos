<?php

// Categoría: 3. Etiquetas Características

// Ruta base.
// Como este archivo está dentro de la carpeta categorias,
// debe subir un nivel para volver a la raíz del proyecto.
$base = "../";

// Título de la página.
// Aparece en la pestaña del navegador.
$titulo = "3. Etiquetas Características";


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
// Carga el HTML inicial, CSS y el menú.
include "../php/includes/header.php";


// Consulta SQL.
//
// Obtiene todos los hashtags almacenados
// en la tabla etiquetas_caracteristicas.
//
// ORDER BY id ordena los hashtags según su ID.

$sql = "SELECT hashtag
        FROM etiquetas_caracteristicas
        ORDER BY id";


// Ejecuta la consulta SQL.
$resultado = mysqli_query($con, $sql);

?>

<main>

    <!-- Título principal de la categoría -->

    <h2>3. Etiquetas Características</h2>


    <!-- Imagen representativa de la categoría -->

    <p class="centro">

        <img
        class="icono"
        src="../img/categorias/etiquetas_caracteristicas.svg"
        alt="3. Etiquetas Características">

    </p>


    <!-- Tabla que mostrará todos los hashtags -->

    <table>

        <!-- Encabezado de la tabla -->

        <tr>

            <th>Hashtag</th>

        </tr>


        <?php

        // while recorre todos los resultados obtenidos.
        //
        // mysqli_fetch_assoc convierte cada fila
        // en un array asociativo.
        //
        // Cada vuelta del ciclo agrega una fila nueva
        // a la tabla HTML.

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <tr>

            <td>

                <?php

                // Muestra el hashtag guardado
                // en la base de datos.
                //
                // Ejemplo:
                // #Coquette
                // #Kawaii
                // #Brillos

                echo $fila["hashtag"];

                ?>

            </td>

        </tr>

        <?php

        }

        // Fin del while.
        // Ya se mostraron todas las etiquetas.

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
// Cierra el HTML de la página.
include "../php/includes/footer.php";

?>