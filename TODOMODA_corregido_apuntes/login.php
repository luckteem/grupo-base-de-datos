<?php
// GUÍA DE LECTURA: Muestra el formulario de inicio de sesión y valida los datos del usuario.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "sesion_usuario.php";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($sesionIniciada) { header("Location: index.php"); exit; }

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$error = "";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $email = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $pass  = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
    $res = mysqli_query($con, "CALL sp_validar_login('$email', '$pass')");
    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($res && ($u = mysqli_fetch_assoc($res))) {
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["id"] = (int)$u["id"];
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["id_usuario"] = (int)$u["id"];
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["nombre"] = $u["nombre"];
        // Lee o actualiza un dato guardado en la sesión del usuario.
        $_SESSION["rol"] = $u["rol"] ?: "cliente";
        // Lee o actualiza un dato guardado en la sesión del usuario.
        unset($_SESSION["id_carrito"]);
        // Envía una instrucción de cabecera HTTP; en este caso se utiliza para redirigir a otra página.
        header("Location: index.php");
        // Detiene inmediatamente la ejecución del archivo PHP.
        exit;
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
    // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
    $error = "Correo o contraseña incorrectos.";
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Iniciar sesión - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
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
