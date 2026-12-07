<?php
// GUÍA DE LECTURA: Este archivo procesa el alta de una cuenta nueva y muestra el formulario de registro.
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
    $nombre = mysqli_real_escape_string($con, trim($_POST["nombre"] ?? ""));
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
    $password = mysqli_real_escape_string($con, $_POST["password"] ?? "");

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
    if ($nombre === "" || $email === "" || strlen($password) < 4) {
// Guarda un valor en una variable para utilizarlo más adelante.
        $error = "Completá nombre, correo y una contraseña de al menos 4 caracteres.";
    } else {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
        $existe = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
// Cuenta cuántas filas devolvió la consulta.
        if (mysqli_num_rows($existe) > 0) {
// Guarda un valor en una variable para utilizarlo más adelante.
            $error = "Ese correo ya está registrado.";
        } else {
// Envía esta consulta SQL a MySQL usando la conexión disponible.
            mysqli_query($con, "INSERT INTO usuarios (nombre, email, password, rol) VALUES ('$nombre', '$email', '$password', 'cliente')");
// Guarda un valor en una variable para utilizarlo más adelante.
            $exito = "Cuenta creada correctamente. Ya podés iniciar sesión.";
        }
    }
}

// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Crear cuenta - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Crear cuenta</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($exito !== ""): ?><div class="alert alert-success"><?php echo htmlspecialchars($exito); ?> <a href="login.php">Iniciar sesión</a></div><?php endif; ?>
    <form method="post" action="registro.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Registrarse</button>
    </form>
</div>
<?php include "footer.php"; ?>
