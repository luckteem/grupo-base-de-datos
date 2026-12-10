<?php
// GUÍA DE LECTURA: Permite actualizar la contraseña de una cuenta, ya sea con una sesión iniciada o indicando el correo.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.

// Carga el archivo que gestiona la sesión del usuario.
//
// Generalmente este archivo:
// - conecta con la base de datos
// - inicia la sesión
// - define variables como:
//      $sesionIniciada
//      $idCliente
//      $nombreUsuario
include "sesion_usuario.php";

// Variable para almacenar mensajes de error.
// Comienza vacía porque todavía no ocurrió ningún problema.
$error = "";

// Variable para almacenar mensajes de éxito.
// Comienza vacía porque todavía no se realizó ninguna actualización.
$exito = "";

// Verifica si la página fue enviada mediante un formulario.
// Cuando el usuario presiona el botón "Guardar nueva contraseña",
// el método del formulario es POST.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Operador ternario:
    //
    // Si el usuario tiene sesión iniciada:
    //      guarda cadena vacía.
    //
    // Si NO tiene sesión iniciada:
    //      obtiene el email enviado desde el formulario.
    //
    // trim() elimina espacios al principio y al final.
    // mysqli_real_escape_string() protege caracteres especiales
    // antes de usarlos dentro de una consulta SQL.
    $email = $sesionIniciada
        ? ""
        : mysqli_real_escape_string(
            $con,
            trim($_POST["email"] ?? "")
        );

    // Obtiene la nueva contraseña escrita por el usuario.
    //
    // Si el campo no existe, utiliza una cadena vacía.
    $pass1 = $_POST["nueva_password"] ?? "";

    // Obtiene la confirmación de contraseña.
    //
    // Luego se comparará con la primera contraseña
    // para asegurarse de que ambas coinciden.
    $pass2 = $_POST["confirmar_password"] ?? "";

    // Comprueba dos condiciones:
    //
    // 1) Que la contraseña tenga al menos 4 caracteres.
    // 2) Que las dos contraseñas sean iguales.
    //
    // Si alguna falla, se muestra un error.
    if (strlen($pass1) < 4 || $pass1 !== $pass2) {

        // Guarda el mensaje que aparecerá en pantalla.
        $error = "La contraseña debe tener al menos 4 caracteres y coincidir.";

    // Si el usuario NO tiene sesión iniciada
    // y además no escribió un correo electrónico.
    } elseif (!$sesionIniciada && $email === "") {

        // Informa que el correo es obligatorio.
        $error = "Ingresá el correo de tu cuenta.";

    // Si pasó todas las validaciones anteriores.
    } else {

        // Escapa caracteres especiales de la contraseña
        // para poder enviarla de forma segura en la consulta SQL.
        $passEsc = mysqli_real_escape_string($con, $pass1);

        // Llama al procedimiento almacenado sp_cambiar_password.
        //
        // Parámetros:
        // $idCliente  -> id del usuario logueado
        // $email      -> email ingresado
        // $passEsc    -> nueva contraseña
        //
        // El procedimiento decide automáticamente
        // si actualizar por ID o por email.
        $res = mysqli_query(
            $con,
            "CALL sp_cambiar_password($idCliente, '$email', '$passEsc')"
        );

        // Obtiene la primera fila devuelta por el procedimiento.
        //
        // Espera recibir algo como:
        //
        // ok = 1   (actualización exitosa)
        // ok = 0   (usuario no encontrado)
        $fila = mysqli_fetch_assoc($res);

        // Verifica el valor devuelto por el procedimiento.
        if (($fila["ok"] ?? 0) == 1) {

            // Mensaje para mostrar que todo salió correctamente.
            $exito = "Contraseña actualizada y guardada en la base de datos.";

        } else {

            // Mensaje cuando no existe el usuario indicado.
            $error = "No se encontró una cuenta con ese correo.";

        }
    }
}

// Define el título que mostrará esta página
// en la pestaña del navegador.
$tituloPagina = "Actualizar contraseña - TODOMODA";

// Carga el encabezado común del sitio.
include "header.php";
?>

<!-- Contenedor principal centrado -->
<div class="container mt-4" style="max-width: 480px;">

    <!-- Título principal de la página -->
    <h2 class="titulo">
        Actualizar contraseña
    </h2>

    <!-- Si existe un mensaje de error lo muestra en rojo -->
    <?php if ($error !== ""): ?>

        <div class="alert alert-danger">

            <!-- htmlspecialchars evita problemas de seguridad
                 al mostrar texto proveniente de variables -->
            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>

    <!-- Si existe un mensaje de éxito -->
    <?php if ($exito !== ""): ?>

        <div class="alert alert-success">

            <!-- Muestra el mensaje de éxito -->
            <?= htmlspecialchars($exito) ?>

            <!-- Si el usuario NO está logueado,
                 ofrece un enlace para iniciar sesión -->
            <?php if (!$sesionIniciada): ?>

                <a href="login.php" class="alert-link">
                    Iniciar sesión
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <!-- Formulario para cambiar la contraseña -->
    <form method="post" class="bg-white p-4 border rounded">

        <!-- Si el usuario ya inició sesión -->
        <?php if ($sesionIniciada): ?>

            <!-- Muestra el nombre del usuario actual -->
            <p class="small text-muted mb-3">

                Usuario actual:

                <strong>
                    <?= htmlspecialchars($nombreUsuario) ?>
                </strong>

            </p>

        <?php else: ?>

            <!-- Si no hay sesión iniciada,
                 se solicita el correo electrónico -->

            <div class="mb-3">

                <!-- Etiqueta descriptiva -->
                <label class="form-label">
                    Correo electrónico de la cuenta
                </label>

                <!-- Campo para escribir el email -->
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                    placeholder="maria@todomoda.com"
                >

            </div>

        <?php endif; ?>

        <!-- Campo para introducir la nueva contraseña -->
        <div class="mb-3">

            <label class="form-label">
                Nueva contraseña
            </label>

            <!-- Campo ocultando los caracteres escritos -->
            <input
                type="password"
                name="nueva_password"
                class="form-control"
                required
                minlength="4"
            >

        </div>

        <!-- Campo para repetir la contraseña -->
        <div class="mb-3">

            <label class="form-label">
                Confirmar nueva contraseña
            </label>

            <!-- Debe coincidir con el campo anterior -->
            <input
                type="password"
                name="confirmar_password"
                class="form-control"
                required
                minlength="4"
            >

        </div>

        <!-- Botón que envía el formulario -->
        <button
            type="submit"
            class="btn btn-todomoda w-100"
        >
            Guardar nueva contraseña
        </button>

    </form>

    <!-- Zona inferior con botón de regreso -->
    <div class="text-center mt-3">

        <!-- Operador ternario:
             Si hay sesión -> vuelve al inicio.
             Si no hay sesión -> vuelve al login. -->

        <a
            href="<?= $sesionIniciada ? "index.php" : "login.php" ?>"
            class="btn btn-outline-secondary btn-sm"
        >
            ← Volver
        </a>

    </div>

</div>

<?php

// Carga el pie de página común del sitio.
include "footer.php";

?>
