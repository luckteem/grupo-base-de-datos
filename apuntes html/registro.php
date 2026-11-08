<?php

// Inicia una sesión o recupera una existente.
// Permite utilizar $_SESSION.
session_start();

// Ruta base para volver a la raíz del proyecto.
$base = "../../";

// Título de la página.
$titulo = "Crear cuenta";

// Incluye la conexión con la base de datos.
include "../conexion.php";


// Variable para guardar mensajes de error.
$msg = "";


// Verifica si el formulario fue enviado mediante POST.
// Esto ocurre cuando el usuario presiona "Registrarme".
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtiene el nombre ingresado.
    trim elimina espacios vacíos al inicio y al final.
    $nombre = trim($_POST["nombre"]);

    // Obtiene el email ingresado.
    $email = trim($_POST["email"]);

    // Obtiene la contraseña.
    $clave = $_POST["clave"];


    // Verifica que ningún campo esté vacío.
    if ($nombre == "" || $email == "" || $clave == "") {

        $msg = "Completá todos los campos.";

    }

    // strlen cuenta la cantidad de caracteres.
    // Verifica que la contraseña tenga mínimo 6 caracteres.
    elseif (strlen($clave) < 6) {

        $msg = "La contraseña debe tener al menos 6 caracteres.";

    }

    else {

        // Busca si el email ya existe.
        // Se usa prepare para evitar inyección SQL.
        $st = mysqli_prepare(
            $con,
            "SELECT id FROM usuarios WHERE email = ?"
        );

        // El parámetro "s" indica string.
        mysqli_stmt_bind_param($st, "s", $email);

        // Ejecuta la consulta.
        mysqli_stmt_execute($st);

        // Guarda resultados internamente.
        mysqli_stmt_store_result($st);

        // Cuenta cuántas filas encontró.
        $existe = mysqli_stmt_num_rows($st);

        // Cierra la consulta.
        mysqli_stmt_close($st);


        // Si encontró registros significa
        // que el email ya está registrado.
        if ($existe > 0) {

            $msg = "Ese email ya existe.";

        }

        else {

            // Convierte la contraseña en hash.
            // Nunca se guarda en texto plano.
            $hash = password_hash(
                $clave,
                PASSWORD_DEFAULT
            );


            // Inserta el nuevo usuario.
            $st2 = mysqli_prepare(
                $con,
                "INSERT INTO usuarios
                (nombre, email, password)
                VALUES (?, ?, ?)"
            );

            // Las tres variables son strings.
            mysqli_stmt_bind_param(
                $st2,
                "sss",
                $nombre,
                $email,
                $hash
            );

            // Ejecuta el INSERT.
            mysqli_stmt_execute($st2);

            // Redirecciona al login.
            // Envía el parámetro registro=ok.
            header("Location: login.php?registro=ok");

            exit;
        }
    }
}


// Incluye la cabecera del sitio.
include "../includes/header.php";

?>

<main>

    <div class="caja">

        <!-- Título -->
        <h2>Crear cuenta</h2>

        <?php

        // Si existe un mensaje de error
        // lo muestra en pantalla.

        if ($msg != "") {

            echo '<p class="error">' . $msg . '</p>';

        }

        ?>

        <!-- Formulario -->

        <form method="post">

            <!-- Nombre -->

            <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required
            >

            <!-- Email -->

            <input
            type="email"
            name="email"
            placeholder="Email"
            required
            >

            <!-- Contraseña -->

            <input
            type="password"
            name="clave"
            placeholder="Contraseña (mínimo 6)"
            required
            minlength="6"
            >

            <!-- Botón -->

            <button type="submit">

                Registrarme

            </button>

        </form>

        <!-- Enlace al login -->

        <p>

            ¿Ya tenés cuenta?

            <a href="login.php">

                Iniciar sesión

            </a>

        </p>

    </div>

</main>

<?php

// Carga el pie de página.
include "../includes/footer.php";

?>