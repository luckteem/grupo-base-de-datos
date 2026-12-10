<?php
// GUÍA DE LECTURA: Muestra el formulario para registrar una cuenta nueva y guarda los datos del usuario.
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
    $nombre = mysqli_real_escape_string($con, trim($_POST["nombre"] ?? ""));
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $email  = mysqli_real_escape_string($con, trim($_POST["email"] ?? ""));
    // Prepara el texto escapando caracteres especiales antes de incorporarlo a esta consulta SQL.
    $pass   = mysqli_real_escape_string($con, $_POST["password"] ?? "");

    // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
    if ($nombre === "" || $email === "" || strlen($pass) < 4) {
        // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
        $error = "Completá nombre, correo y una contraseña de al menos 4 caracteres.";
    // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
    } else {
        // Envía una consulta SQL a MySQL utilizando la conexión guardada en $con.
        $res = mysqli_query($con, "CALL sp_registrar_usuario('$nombre', '$email', '$pass')");
        // Obtiene una fila del resultado de MySQL como un arreglo asociativo.
        $fila = mysqli_fetch_assoc($res);
        // Evalúa una condición para decidir si se ejecuta el bloque siguiente.
        if (($fila["ok"] ?? 0) == 1) {
            // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
            $exito = "Cuenta creada correctamente. Ya podés iniciar sesión.";
        // Continúa la estructura condicional para ejecutar una alternativa cuando no se cumple la condición anterior.
        } else {
            // Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
            $error = "Ese correo ya está registrado.";
        // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
        }
    // Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
    }
// Cierra el bloque, la llamada o la estructura que comenzó anteriormente.
}

// Guarda en una variable el valor obtenido o calculado para utilizarlo más adelante.
$tituloPagina = "Crear cuenta - TODOMODA";
// Incluye y ejecuta otro archivo PHP para reutilizar su código.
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
