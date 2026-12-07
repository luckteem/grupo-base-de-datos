<?php
// GUÍA DE LECTURA: Este archivo procesa el inicio de sesión: recibe email y contraseña, busca el usuario y valida sus credenciales.
// Los comentarios explican la función de las instrucciones sin cambiar lo que ejecuta PHP.
?>

<?php
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "sesion_usuario.php";

// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
if ($sesionIniciada) {
// Redirige el navegador hacia otra página.
    header("Location: index.php");
// Detiene la ejecución del archivo para que no continúe el código.
    exit;
}

// Guarda un valor en una variable para utilizarlo más adelante.
$error = "";

// Consulta información que el servidor proporciona sobre la solicitud actual.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
// Escapa caracteres especiales del texto antes de incorporarlo a esta consulta SQL.
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
// Lee un dato enviado por un formulario mediante el método POST.
    $password = $_POST["password"] ?? "";

// Envía esta consulta SQL a MySQL usando la conexión disponible.
    $res = mysqli_query($con, "SELECT id, nombre, password, rol FROM usuarios WHERE email = '$email'");

// Obtiene la siguiente fila del resultado como un arreglo asociativo.
    if ($res && ($usuario = mysqli_fetch_assoc($res))) {
// Evalúa una condición: el bloque siguiente se ejecuta solo si se cumple.
        if ($password === $usuario["password"]) {
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["id"] = (int)$usuario["id"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["id_usuario"] = (int)$usuario["id"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["nombre"] = $usuario["nombre"];
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            $_SESSION["rol"] = $usuario["rol"] ?: "cliente";
// Lee o guarda un dato de sesión que se conserva al navegar por el sitio.
            unset($_SESSION["id_carrito"]);

// Redirige el navegador hacia otra página.
            header("Location: index.php");
// Detiene la ejecución del archivo para que no continúe el código.
            exit;
        } else {
// Guarda un valor en una variable para utilizarlo más adelante.
            $error = "Contraseña incorrecta.";
        }
    } else {
// Guarda un valor en una variable para utilizarlo más adelante.
        $error = "No existe un usuario con ese correo.";
    }
}

// Guarda un valor en una variable para utilizarlo más adelante.
$tituloPagina = "Iniciar sesión - TODOMODA";
// Incluye y ejecuta otro archivo PHP; así se reutiliza código compartido.
include "header.php";
// Aquí termina este bloque PHP y continúa el contenido de la página.
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Iniciar sesión</h2>
    <?php if ($error !== ""): ?>
// Convierte caracteres especiales para mostrarlos como texto HTML de forma segura.
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Ingresar</button>
        <div class="text-center mt-3">
            <a href="cambiar_password.php" class="small">¿Olvidaste tu contraseña? Actualizar contraseña</a>
        </div>
    </form>

    <div class="alert alert-light border mt-3 small">
        <strong>Usuarios de prueba en BD:</strong><br>
        Admin: <code>admin@todomoda.com</code> / <code>admin123</code><br>
        Cliente María: <code>maria@todomoda.com</code> / <code>maria123</code>
    </div>
</div>
<?php include "footer.php"; ?>
