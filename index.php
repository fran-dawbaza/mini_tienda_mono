<?php
require 'includes/db.php';

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_id'])) {
    header("Location: " . ($_SESSION['rol'] === 'admin' ? 'admin.php' : 'tienda.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $clave = $_POST['clave'] ?? '';

    $stmt = $conexion->prepare("SELECT id, usuario, clave, rol FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificación MD5 (igual que antes para compatibilidad)
    if ($user && md5($clave) === $user['clave']) {
        // Guardamos datos en SESIÓN PHP (en el servidor)
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['usuario'];
        $_SESSION['rol'] = $user['rol'];

        header("Location: " . ($user['rol'] === 'admin' ? 'admin.php' : 'tienda.php'));
        exit;
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Monolito</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor contenedor-login">
        <h1>Iniciar Sesión (PHP Session)</h1>
        <?php if($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="grupo-formulario">
                <input type="text" name="usuario" placeholder="Usuario" required>
            </div>
            <div class="grupo-formulario">
                <input type="password" name="clave" placeholder="Contraseña" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>