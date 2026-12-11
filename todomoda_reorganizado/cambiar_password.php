<?php
$raiz = "";
include $raiz . "logica/sesion_usuario.php";

$error = "";
$exito = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $nuevaPassword = mysqli_real_escape_string($con, $_POST["nueva_password"] ?? "");
    $confirmarPassword = mysqli_real_escape_string($con, $_POST["confirmar_password"] ?? "");

    if ($email === "" || strlen($nuevaPassword) < 4) {
        $error = "Ingresá tu correo y una nueva contraseña de al menos 4 caracteres.";
    } elseif ($nuevaPassword !== $confirmarPassword) {
        $error = "Las contraseñas nuevas no coinciden.";
    } else {
        $resultadoCuenta = mysqli_query($con, "SELECT id FROM usuarios WHERE email = '$email'");
        if (mysqli_num_rows($resultadoCuenta) > 0) {
            mysqli_query($con, "UPDATE usuarios SET password = '$nuevaPassword' WHERE email = '$email'");
            $exito = "Contraseña actualizada correctamente.";
        } else {
            $error = "No existe ninguna cuenta con ese correo electrónico.";
        }
    }
}

$tituloPagina = "Actualizar contraseña - TODOMODA";
include $raiz . "logica/header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Actualizar contraseña</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($exito !== ""): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($exito) ?>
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
        <button class="btn btn-todomoda w-100">Actualizar contraseña</button>
    </form>

    <div class="text-center mt-3">
        <a href="<?= $sesionIniciada ? "index.php" : "login.php" ?>" class="btn btn-outline-secondary btn-sm">&larr; Volver</a>
    </div>
</div>
<?php include $raiz . "logica/footer.php"; ?>
