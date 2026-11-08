<?php

// Inicia una sesión o recupera una existente.
// Permite usar la variable $_SESSION.
session_start();

// Ruta base para volver a la raíz del proyecto.
$base = "../../";

// Título de la página.
$titulo = "Iniciar sesión";

// Incluye la conexión a la base de datos.
include "../conexion.php";


// Si ya inició sesión, lo mando al inicio.
// isset verifica si existe la variable.
if (isset($_SESSION["id"])) {

    // Redirecciona al usuario.
    header("Location: inicio.php");

    // Detiene completamente el script.
    exit;
}


// Variables para mostrar mensajes.
$msg = "";
$ok = "";


// Recibe el mensaje enviado desde registro.php.
// Por ejemplo: login.php?registro=ok
if (isset($_GET["registro"]) && $_GET["registro"] == "ok") {

    // Mensaje de éxito luego de crear la cuenta.
    $ok = "Cuenta creada correctamente. Ya podés iniciar sesión.";
}


// Verifica que el formulario haya sido enviado por POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // trim elimina espacios al principio y al final.
    $email = trim($_POST["email"]);

    // Obtiene la contraseña ingresada.
    $clave = $_POST["clave"];


    // Consulta preparada para buscar un usuario por email.
    // Se usa prepare para evitar inyección SQL.
    $st = mysqli_prepare(
        $con,
        "SELECT id, nombre, password FROM usuarios WHERE email = ?"
    );

    // "s" indica que el dato enviado es un string.
    mysqli_stmt_bind_param($st, "s", $email);

    // Ejecuta la consulta.
    mysqli_stmt_execute($st);

    // Guarda los resultados obtenidos.
    mysqli_stmt_bind_result(
        $st,
        $id,
        $nombre,
        $hash
    );


    // mysqli_stmt_fetch obtiene los datos encontrados.
    // password_verify compara la clave ingresada con el hash guardado.
    if (
        mysqli_stmt_fetch($st)
        &&
        password_verify($clave, $hash)
    ) {

        // Guarda el ID del usuario en la sesión.
        $_SESSION["id"] = $id;

        // Guarda el nombre del usuario en la sesión.
        $_SESSION["nombre"] = $nombre;

        // Lo envía al panel de inicio.
        header("Location: inicio.php");

        exit;
    }


    // Si algo falla muestra error.
    $msg = "Email o contraseña incorrectos.";
}


// Carga el encabezado común.
include "../includes/header.php";

?>
<main>
    <div class="caja">

        <!-- Título de la página -->
        <h2>Iniciar sesión</h2>

        <?php

        // Si existe mensaje de éxito lo muestra.
        if ($ok != "") {

            echo '<p class="ok">' . $ok . '</p>';

        }

        ?>

        <?php

        // Si existe mensaje de error lo muestra.
        if ($msg != "") {

            echo '<p class="error">' . $msg . '</p>';

        }

        ?>


        <!-- Formulario -->
        <form method="post">

            <!-- Campo email -->
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
            >

            <!-- Campo contraseña -->
            <input
                type="password"
                name="clave"
                placeholder="Contraseña"
                required
            >

            <!-- Botón que envía el formulario -->
            <button type="submit">

                Entrar

            </button>

        </form>


        <!-- Enlace hacia registro.php -->
        <p>

            ¿No tenés cuenta?

            <a href="registro.php">

                Crear cuenta

            </a>

        </p>

    </div>
</main>


<?php

// Pie de página común.
include "../includes/footer.php";

?>