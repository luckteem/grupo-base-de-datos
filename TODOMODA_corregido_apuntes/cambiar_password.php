<?php
include "sesion_usuario.php";

$error = "";
$exito = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $sesionIniciada ? "" : mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $pass1 = $_POST["nueva_password"] ?? "";
    $pass2 = $_POST["confirmar_password"] ?? "";

    if (strlen($pass1) < 4 || $pass1 !== $pass2) {
        $error = "La contraseña debe tener al menos 4 caracteres y coincidir.";
    } elseif (!$sesionIniciada && $email === "") {
        $error = "Ingresá el correo de tu cuenta.";
    } else {
        $passEsc = mysqli_real_escape_string($con, $pass1);
        $res = mysqli_query($con, "CALL sp_cambiar_password($idCliente, '$email', '$passEsc')");
        $fila = mysqli_fetch_assoc($res);
        if (($fila["ok"] ?? 0) == 1) {
            $exito = "Contraseña actualizada y guardada en la base de datos.";
        } else {
            $error = "No se encontró una cuenta con ese correo.";
        }
    }
}

$tituloPagina = "Actualizar contraseña - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Actualizar contraseña</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($exito !== ""): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($exito) ?>
            <?php if (!$sesionIniciada): ?><a href="login.php" class="alert-link">Iniciar sesión</a><?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="bg-white p-4 border rounded">
        <?php if ($sesionIniciada): ?>
            <p class="small text-muted mb-3">Usuario actual: <strong><?= htmlspecialchars($nombreUsuario) ?></strong></p>
        <?php else: ?>
            <div class="mb-3">
                <label class="form-label">Correo electrónico de la cuenta</label>
                <input type="email" name="email" class="form-control" required placeholder="maria@todomoda.com">
            </div>
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" name="nueva_password" class="form-control" required minlength="4">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña</label>
            <input type="password" name="confirmar_password" class="form-control" required minlength="4">
        </div>
        <button type="submit" class="btn btn-todomoda w-100">Guardar nueva contraseña</button>
    </form>
    <div class="text-center mt-3">
        <a href="<?= $sesionIniciada ? "index.php" : "login.php" ?>" class="btn btn-outline-secondary btn-sm">&larr; Volver</a>
    </div>
</div>
<?php include "footer.php"; ?>
