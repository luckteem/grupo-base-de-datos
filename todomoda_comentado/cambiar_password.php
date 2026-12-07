<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "sesion_usuario.php";

// $error: mensaje de error
$error = "";
// $exito: mensaje de éxito
$exito = "";

// if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $_SERVER: información del servidor y del pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $email: correo del usuario; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; ?? usa lo de la derecha si no existe lo de la izquierda; $nuevaPass: contraseña nueva; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $nuevaPass = mysqli_real_escape_string($con, $_POST["nueva_password"] ?? "");
    // ?? usa lo de la derecha si no existe lo de la izquierda; $confirmarPass: repetición de la contraseña nueva; $_POST: datos enviados por un formulario
    $confirmarPass = $_POST["confirmar_password"] ?? "";

    // strlen(): mide la cantidad de caracteres; if: ejecuta solo si la condición es verdadera; === compara valor y tipo; || significa "o"; $email: correo del usuario; $nuevaPass: contraseña nueva
    if ($email === "" || strlen($nuevaPass) < 4) {
        // $error: mensaje de error
        $error = "Ingresá tu correo y una nueva contraseña de al menos 4 caracteres.";
    // elseif: prueba otra condición; !== significa distinto; $nuevaPass: contraseña nueva; $confirmarPass: repetición de la contraseña nueva
    } elseif ($nuevaPass !== $confirmarPass) {
        // $error: mensaje de error
        $error = "Las contraseñas nuevas no coinciden.";
    // else: lo que se hace si no se cumplió
    } else {
        // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos; $email: correo del usuario
        $res = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
        // mysqli_num_rows(): cuenta las filas encontradas; if: ejecuta solo si la condición es verdadera; && significa "y"; $res: resultado que devolvió una consulta
        if ($res && mysqli_num_rows($res) > 0) {
            // mysqli_query(): envía una consulta a la base; UPDATE modifica registros; WHERE filtra cuáles; SET indica los nuevos valores; $con: la conexión con la base de datos; $nuevaPass: contraseña nueva; $email: correo del usuario
            mysqli_query($con, "UPDATE usuarios SET password = '$nuevaPass' WHERE email = '$email'");
            // $exito: mensaje de éxito
            $exito = "Contraseña actualizada correctamente.";
        // else: lo que se hace si no se cumplió
        } else {
            // $error: mensaje de error
            $error = "No existe ninguna cuenta con ese correo electrónico.";
        // cierra el bloque o la lista abierta arriba
        }
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// $tituloPagina: título de la pestaña
$tituloPagina = "Actualizar contraseña - TODOMODA";
// include: trae el código de otro archivo
include "header.php";
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4" style="max-width: 480px;">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Actualizar contraseña</h2>

<?php /* if: ejecuta solo si la condición es verdadera; !== significa distinto; $error: mensaje de error */ ?>
    <?php if ($error !== ""): ?>
<?php /* <div>: caja que agrupa contenido; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $error: mensaje de error */ ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>

<?php /* if: ejecuta solo si la condición es verdadera; !== significa distinto; $exito: mensaje de éxito */ ?>
    <?php if ($exito !== ""): ?>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="alert alert-success">
<?php /* htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $exito: mensaje de éxito */ ?>
            <?php echo htmlspecialchars($exito); ?>
<?php /* if: ejecuta solo si la condición es verdadera; $sesionIniciada: verdadero si hay sesión abierta */ ?>
            <?php if (!$sesionIniciada): ?>
<?php /* <a>: enlace */ ?>
                <a href="login.php" class="alert-link">Iniciar sesión ahora</a>
<?php /* endif: termina el if */ ?>
            <?php endif; ?>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>

<?php /* <form>: formulario que envía datos */ ?>
    <form method="post" action="cambiar_password.php" class="bg-white p-4 border rounded">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Correo electrónico de la cuenta</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Nueva contraseña</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="password" name="nueva_password" class="form-control" required minlength="4">
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Confirmar nueva contraseña</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="password" name="confirmar_password" class="form-control" required minlength="4">
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <button>: botón */ ?>
        <button type="submit" class="btn btn-todomoda w-100">Actualizar contraseña</button>
<?php /* cierra una etiqueta HTML */ ?>
    </form>

<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="text-center mt-3">
<?php /* <a>: enlace; echo: escribe en la página; $sesionIniciada: verdadero si hay sesión abierta */ ?>
        <a href="<?php echo $sesionIniciada ? "index.php" : "login.php"; ?>" class="btn btn-outline-secondary btn-sm">&larr; Volver</a>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
