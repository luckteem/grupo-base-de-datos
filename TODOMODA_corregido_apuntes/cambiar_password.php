<?php
// GUÍA DE LECTURA: Permite actualizar la contraseña de una cuenta, ya sea con una sesión iniciada o indicando el correo.
// Los comentarios describen el propósito de las instrucciones y no cambian su funcionamiento.
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
include "sesion_usuario.php";

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$error = "";
// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$exito = "";
// Evalúa una condición para decidir si se ejecuta el bloque siguiente.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $email = $sesionIniciada ? "" : mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $pass1 = $_POST["nueva_password"] ?? "";
    // Obtiene un dato enviado por un formulario mediante el método POST.
    $pass2 = $_POST["confirmar_password"] ?? "";

    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if (strlen($pass1) < 4 || $pass1 !== $pass2) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $error = "La contraseña debe tener al menos 4 caracteres y coincidir.";
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } elseif (!$sesionIniciada && $email === "") {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $error = "Ingresá el correo de tu cuenta.";
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } else {
        // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
        $passEsc = mysqli_real_escape_string($con, $pass1);
        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        $res = mysqli_query($con, "CALL sp_cambiar_password($idCliente, '$email', '$passEsc')");
        // Obtiene una fila del resultado de MySQL como un arreglo asociativo.
        $fila = mysqli_fetch_assoc($res);
        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if (($fila["ok"] ?? 0) == 1) {
            // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
            $exito = "Contraseña actualizada y guardada en la base de datos.";
        // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
        } else {
            // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
            $error = "No se encontró una cuenta con ese correo.";
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Actualizar contraseña - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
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
