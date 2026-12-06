<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['todomoda_admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = $_POST['clave'] ?? '';

    if (hash_equals(ADMIN_USER, $usuario) && password_verify($clave, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['todomoda_admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Acceso administrador - TodoModa</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#fff7fa;color:#352630;margin:0;min-height:100vh;display:grid;place-items:center;padding:20px}.login{background:#fff;width:100%;max-width:390px;padding:28px;border:1px solid #f0d5e0;border-radius:14px;box-shadow:0 8px 24px #7c3a5415}h1{color:#9f4568;margin-top:0}label{display:block;margin:14px 0 6px}input{width:100%;padding:12px;border:1px solid #d8c8cf;border-radius:7px;font-size:16px}button{width:100%;margin-top:20px;padding:12px;background:#b94f79;color:white;border:0;border-radius:7px;font-size:16px;cursor:pointer}.error{background:#ffe1e5;color:#8b2038;padding:10px;border-radius:7px}.back{display:block;text-align:center;margin-top:18px;color:#9f4568;text-decoration:none}
</style>
</head>
<body><main class="login">
<h1>TodoModa</h1><p>Iniciar sesión como administrador</p>
<?php if ($error): ?><p class="error"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?>
<form method="post" autocomplete="on">
<label for="usuario">Usuario</label><input id="usuario" name="usuario" required autocomplete="username">
<label for="clave">Contraseña</label><input id="clave" type="password" name="clave" required autocomplete="current-password">
<button type="submit">Iniciar sesión</button>
</form><a class="back" href="../index.html">Volver a la tienda</a>
</main></body></html>
