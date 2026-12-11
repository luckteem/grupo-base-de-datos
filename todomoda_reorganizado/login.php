<?php
$raiz = "";
include $raiz . "logica/sesion_usuario.php";

if ($sesionIniciada) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $resultadoLogin = mysqli_query($con, "SELECT id, password FROM usuarios WHERE email = '$email'");
    $usuario = mysqli_fetch_assoc($resultadoLogin);

    if (!$usuario) {
        $error = "No existe un usuario con ese correo.";
    } elseif ($password !== $usuario["password"]) {
        $error = "Contraseña incorrecta.";
    } else {
        $_SESSION["id_usuario"] = (int)$usuario["id"];
        unset($_SESSION["id_carrito"]);
        header("Location: index.php");
        exit;
    }
}

$tituloPagina = "Iniciar sesión - TODOMODA";
include $raiz . "logica/header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Iniciar sesión</h2>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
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
        <button class="btn btn-todomoda w-100">Ingresar</button>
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
<?php include $raiz . "logica/footer.php"; ?>
