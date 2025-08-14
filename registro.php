<?php
session_start();

// Ruta al archivo de usuarios
$archivoUsuarios = 'usuarios.json';

// Leer usuarios
$usuarios = file_exists($archivoUsuarios) ? json_decode(file_get_contents($archivoUsuarios), true) : [];

// Registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['reg_username'] ?? '');
    $clave = $_POST['reg_password'] ?? '';
    $confirmar = $_POST['confirm_password'] ?? '';

    if (!$usuario || !$clave || !$confirmar) {
        $error = 'Por favor, completa todos los campos.';
    } elseif ($clave !== $confirmar) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (isset($usuarios[$usuario])) {
        $error = 'El nombre de usuario ya está registrado.';
    } else {
        // Guardar el nuevo usuario (contraseña hasheada)
        $usuarios[$usuario] = password_hash($clave, PASSWORD_DEFAULT);
        file_put_contents($archivoUsuarios, json_encode($usuarios, JSON_PRETTY_PRINT));
      // ...
$_SESSION['username'] = $usuario;
header('Location: dashboard.php'); // en lugar de index.php
exit;

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro – Belleza</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="auth-container">
    <h2>Crear Cuenta</h2>
    <?php if (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Usuario:</label>
        <input type="text" name="reg_username" required>

        <label>Contraseña:</label>
        <input type="password" name="reg_password" required>

        <label>Confirmar Contraseña:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" class="btn-rosa">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
</div>
</body>
</html>
