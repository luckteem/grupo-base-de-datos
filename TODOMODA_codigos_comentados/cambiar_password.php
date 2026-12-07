<?php
// GUÍA DE LECTURA: Este archivo procesa el cambio de contraseña y muestra el formulario para ingresar los datos.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "sesion_usuario.php";

// Guarda un valor en una variable para utilizarlo más adelante.
$error = "";
// Guarda un valor en una variable para utilizarlo más adelante.
$exito = "";

// Consulta información que el servidor proporciona sobre la solicitud actual.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
    $nuevaPass = mysqli_real_escape_string($con, $_POST["nueva_password"] ?? "");
// Lee un dato enviado por un formulario mediante el método POST.
    $confirmarPass = $_POST["confirmar_password"] ?? "";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($email === "" || strlen($nuevaPass) < 4) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $error = "Ingresá tu correo y una nueva contraseña de al menos 4 caracteres.";
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    } elseif ($nuevaPass !== $confirmarPass) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $error = "Las contraseñas nuevas no coinciden.";
    } else {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
        $res = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
// Cuenta cuántas filas devolvió la consulta.
        if ($res && mysqli_num_rows($res) > 0) {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "UPDATE usuarios SET password = '$nuevaPass' WHERE email = '$email'");
// Guarda un valor en una variable para utilizarlo más adelante.
            $exito = "Contraseña actualizada correctamente.";
        } else {
// Guarda un valor en una variable para utilizarlo más adelante.
            $error = "No existe ninguna cuenta con ese correo electrónico.";
        }
    }
}

// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Actualizar contraseña - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Actualizar contraseña</h2>

    <?php if ($error !== ""): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($exito !== ""): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($exito); ?>
            <?php if (!$sesionIniciada): ?>
                <a href="login.php" class="alert-link">Iniciar sesión ahora</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="cambiar_password.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Correo electrónico de la cuenta</label>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="nueva_password" class="form-control" required minlength="4">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña</label>
            <input type="password" name="confirmar_password" class="form-control" required minlength="4">
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Actualizar contraseña</button>
    </form>

    <div class="text-center mt-3">
// Envía contenido desde PHP al HTML que verá el navegador.
        <a href="<?php echo $sesionIniciada ? "index.php" : "login.php"; ?>" class="btn btn-outline-secondary btn-sm">&larr; Volver</a>
    </div>
</div>
<?php include "footer.php"; ?>
