<?php
include "sesion_usuario.php";
if ($sesionIniciada) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    $pass  = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    $res = mysqli_query($con, "CALL sp_validar_login('$email', '$pass')");
    if ($res && ($u = mysqli_fetch_assoc($res))) {
        $_SESSION["id"] = (int)$u["id"];
        $_SESSION["id_usuario"] = (int)$u["id"];
        $_SESSION["nombre"] = $u["nombre"];
        $_SESSION["rol"] = $u["rol"] ?: "cliente";
        unset($_SESSION["id_carrito"]);
        header("Location: index.php");
        exit;
    }
    $error = "Correo o contraseña incorrectos.";
}

$tituloPagina = "Iniciar sesión - TODOMODA";
include "header.php";
?>
<div class="container mt-4" style="max-width: 480px;">
    <h2 class="titulo">Iniciar sesión</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" class="bg-white p-4 border rounded">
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
            <a href="cambiar_password.php" class="small">¿Querés actualizar tu contraseña?</a>
        </div>
    </form>
    <div class="alert alert-light border mt-3 small">
        <strong>Usuarios de prueba:</strong><br>
        Admin: <code>admin@todomoda.com</code> / <code>admin123</code><br>
        Cliente María: <code>maria@todomoda.com</code> / <code>maria123</code>
    </div>
</div>
<?php include "footer.php"; ?>
