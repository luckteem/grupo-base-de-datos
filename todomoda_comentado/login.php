<?php
// aquí empieza el código PHP
// include: trae el código de otro archivo
include "sesion_usuario.php";

// if: ejecuta solo si la condición es verdadera; $sesionIniciada: verdadero si hay sesión abierta
if ($sesionIniciada) {
    // header("Location: ..."): redirige a otra página
    header("Location: index.php");
    // exit: detiene el programa
    exit;
// cierra el bloque o la lista abierta arriba
}

// $error: mensaje de error
$error = "";

// if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $_SERVER: información del servidor y del pedido
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $email: correo del usuario; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // ?? usa lo de la derecha si no existe lo de la izquierda; $password: contraseña escrita; $_POST: datos enviados por un formulario
    $password = $_POST["password"] ?? "";

    // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $res: resultado que devolvió una consulta; $con: la conexión con la base de datos; $email: correo del usuario
    $res = mysqli_query($con, "SELECT id, nombre, password, rol FROM usuarios WHERE email = '$email'");

    // mysqli_fetch_assoc(): toma una fila, con los nombres de columna; if: ejecuta solo si la condición es verdadera; && significa "y"; $res: resultado que devolvió una consulta; $usuario: datos del usuario leídos de la base
    if ($res && ($usuario = mysqli_fetch_assoc($res))) {
        // if: ejecuta solo si la condición es verdadera; === compara valor y tipo; $password: contraseña escrita; $usuario: datos del usuario leídos de la base
        if ($password === $usuario["password"]) {
            // (int) convierte a número entero; $_SESSION: datos que se recuerdan del usuario entre páginas; $usuario: datos del usuario leídos de la base
            $_SESSION["id"] = (int)$usuario["id"];
            // (int) convierte a número entero; $_SESSION: datos que se recuerdan del usuario entre páginas; $usuario: datos del usuario leídos de la base
            $_SESSION["id_usuario"] = (int)$usuario["id"];
            // $_SESSION: datos que se recuerdan del usuario entre páginas; $usuario: datos del usuario leídos de la base
            $_SESSION["nombre"] = $usuario["nombre"];
            // $_SESSION: datos que se recuerdan del usuario entre páginas; $usuario: datos del usuario leídos de la base
            $_SESSION["rol"] = $usuario["rol"] ?: "cliente";
            // unset(): borra una variable; $_SESSION: datos que se recuerdan del usuario entre páginas
            unset($_SESSION["id_carrito"]);

            // header("Location: ..."): redirige a otra página
            header("Location: index.php");
            // exit: detiene el programa
            exit;
        // else: lo que se hace si no se cumplió
        } else {
            // $error: mensaje de error
            $error = "Contraseña incorrecta.";
        // cierra el bloque o la lista abierta arriba
        }
    // else: lo que se hace si no se cumplió
    } else {
        // $error: mensaje de error
        $error = "No existe un usuario con ese correo.";
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// $tituloPagina: título de la pestaña
$tituloPagina = "Iniciar sesión - TODOMODA";
// include: trae el código de otro archivo
include "header.php";
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4" style="max-width: 480px;">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Iniciar sesión</h2>
<?php /* if: ejecuta solo si la condición es verdadera; !== significa distinto; $error: mensaje de error */ ?>
    <?php if ($error !== ""): ?>
<?php /* <div>: caja que agrupa contenido; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; $error: mensaje de error */ ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php /* endif: termina el if */ ?>
    <?php endif; ?>

<?php /* <form>: formulario que envía datos */ ?>
    <form method="post" action="login.php" class="bg-white p-4 border rounded">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Correo electrónico</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Contraseña</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="password" name="password" class="form-control" required>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <button>: botón */ ?>
        <button type="submit" class="btn btn-todomoda w-100">Ingresar</button>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="text-center mt-3">
<?php /* <a>: enlace */ ?>
            <a href="cambiar_password.php" class="small">¿Olvidaste tu contraseña? Actualizar contraseña</a>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* cierra una etiqueta HTML */ ?>
    </form>

<?php /* <div>: caja que agrupa contenido */ ?>
    <div class="alert alert-light border mt-3 small">
<?php /* <strong>: negrita */ ?>
        <strong>Usuarios de prueba en BD:</strong><br>
<?php /* <code>: texto como código */ ?>
        Admin: <code>admin@todomoda.com</code> / <code>admin123</code><br>
<?php /* <code>: texto como código */ ?>
        Cliente María: <code>maria@todomoda.com</code> / <code>maria123</code>
<?php /* cierra una etiqueta HTML */ ?>
    </div>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
