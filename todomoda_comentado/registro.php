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
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $nombre: nombre; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $nombre = mysqli_real_escape_string($con, trim($_POST["nombre"] ?? ""));
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; trim(): quita espacios al principio y al final; ?? usa lo de la derecha si no existe lo de la izquierda; $email: correo del usuario; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // mysqli_real_escape_string(): protege comillas para que no rompan el SQL; ?? usa lo de la derecha si no existe lo de la izquierda; $password: contraseña escrita; $con: la conexión con la base de datos; $_POST: datos enviados por un formulario
    $password = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    // strlen(): mide la cantidad de caracteres; if: ejecuta solo si la condición es verdadera; === compara valor y tipo; || significa "o"; $nombre: nombre; $email: correo del usuario; $password: contraseña escrita
    if ($nombre === "" || $email === "" || strlen($password) < 4) {
        // $error: mensaje de error
        $error = "Completá nombre, correo y una contraseña de al menos 4 caracteres.";
    // else: lo que se hace si no se cumplió
    } else {
        // mysqli_query(): envía una consulta a la base; SELECT lee datos; FROM indica la tabla; WHERE filtra cuáles; $existe: resultado de buscar si ya existe; $con: la conexión con la base de datos; $email: correo del usuario
        $existe = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
        // mysqli_num_rows(): cuenta las filas encontradas; if: ejecuta solo si la condición es verdadera; $existe: resultado de buscar si ya existe
        if (mysqli_num_rows($existe) > 0) {
            // $error: mensaje de error
            $error = "Ese correo ya está registrado.";
        // else: lo que se hace si no se cumplió
        } else {
            // mysqli_query(): envía una consulta a la base; INSERT INTO añade un registro; VALUES son los datos a guardar; $con: la conexión con la base de datos; $nombre: nombre; $email: correo del usuario; $password: contraseña escrita
            mysqli_query($con, "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', 'cliente')");
            // $exito: mensaje de éxito
            $exito = "Cuenta creada correctamente. Ya podés iniciar sesión.";
        // cierra el bloque o la lista abierta arriba
        }
    // cierra el bloque o la lista abierta arriba
    }
// cierra el bloque o la lista abierta arriba
}

// $tituloPagina: título de la pestaña
$tituloPagina = "Crear cuenta - TODOMODA";
// include: trae el código de otro archivo
include "header.php";
// aquí termina PHP y sigue HTML
?>
<?php /* <div>: caja que agrupa contenido */ ?>
<div class="container mt-4" style="max-width: 480px;">
<?php /* <h2>: título */ ?>
    <h2 class="titulo">Crear cuenta</h2>
<?php /* <div>: caja que agrupa contenido; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; if: ejecuta solo si la condición es verdadera; endif: termina el if; !== significa distinto; $error: mensaje de error */ ?>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php /* <div>: caja que agrupa contenido; <a>: enlace; htmlspecialchars(): muestra texto sin que se interprete como HTML; echo: escribe en la página; if: ejecuta solo si la condición es verdadera; endif: termina el if; !== significa distinto; $exito: mensaje de éxito */ ?>
    <?php if ($exito !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($exito); ?> <a href="login.php">Iniciar sesión</a></div><?php endif; ?>
<?php /* <form>: formulario que envía datos */ ?>
    <form method="post" action="registro.php" class="bg-white p-4 border rounded">
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Nombre</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="text" name="nombre" class="form-control" required>
<?php /* cierra una etiqueta HTML */ ?>
        </div>
<?php /* <div>: caja que agrupa contenido */ ?>
        <div class="mb-3">
<?php /* <label>: nombre de un campo */ ?>
            <label class="form-label">Correo electrónico</label>
<?php /* <input>: campo de entrada o dato oculto */ ?>
            <input type="email" name="email" class="form-control" required>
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
        <button type="submit" class="btn btn-todomoda w-100">Registrarse</button>
<?php /* cierra una etiqueta HTML */ ?>
    </form>
<?php /* cierra una etiqueta HTML */ ?>
</div>
<?php /* include: trae el código de otro archivo */ ?>
<?php include "footer.php"; ?>
