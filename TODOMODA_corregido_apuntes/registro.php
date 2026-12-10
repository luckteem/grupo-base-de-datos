<?php
include "sesion_usuario.php";

$error = "";
$exito = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = mysqli_real_escape_string($con, trim($_POST["nombre"] ?? ""));
    $email  = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $pass   = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    if ($nombre === "" || $email === "" || strlen($pass) < 4) {
        $error = "Completá nombre, correo y una contraseña de al menos 4 caracteres.";
    } else {
        $res = mysqli_query($con, "CALL sp_registrar_usuario('$nombre', '$email', '$pass')");
        $fila = mysqli_fetch_assoc($res);
        if (($fila["ok"] ?? 0) == 1) {
            $exito = "Cuenta creada correctamente. Ya podés iniciar sesión.";
        } else {
            $error = "Ese correo ya está registrado.";
        }
    }
}

$tituloPagina = "Crear cuenta - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Crear cuenta</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($exito !== ""): ?><div class="alert alert-success"><?= htmlspecialchars($exito) ?> <a href="login.php">Iniciar sesión</a></div><?php endif; ?>
    <form method="post" class="bg-white p-4 border rounded">
        <div class="mb-3"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Correo electrónico</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required minlength="4"></div>
        <button type="submit" class="btn btn-todomoda w-100">Registrarse</button>
    </form>
</div>
<?php include "footer.php"; ?>
