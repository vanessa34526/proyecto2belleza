<?php
session_start();

$archivoUsuarios = 'usuarios.json';
$usuarios = file_exists($archivoUsuarios) ? json_decode(file_get_contents($archivoUsuarios), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['login_username'] ?? '');
    $clave = $_POST['login_password'] ?? '';

    if (isset($usuarios[$usuario]) && password_verify($clave, $usuarios[$usuario])) {
        $_SESSION['username'] = $usuario;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión – Belleza</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="auth-container">
    <h2>Iniciar Sesión</h2>
    <?php if (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label for="login_username">Usuario:</label>
        <input type="text" id="login_username" name="login_username" required>

        <label for="login_password">Contraseña:</label>
        <input type="password" id="login_password" name="login_password" required>

        <button type="submit" class="btn-rosa">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</div>
</body>
</html>
