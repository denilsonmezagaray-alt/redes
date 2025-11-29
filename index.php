<?php
// index.php
session_start();
include 'php/db.php';

if (isset($_SESSION['usuario'])) {
    header("Location: calculadora.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    // NOTA DE SEGURIDAD: Para un proyecto real, usa password_verify() y hashes.
    // Para este ejercicio académico con contraseñas planas (12345):
    $stmt = $conexion->prepare("SELECT id, usuario FROM usuarios WHERE usuario = ? AND password = ?");
    $stmt->bind_param("ss", $usuario, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['usuario'] = $row['usuario'];
        header("Location: calculadora.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Calculadora IP</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" href="img/icono.png" type="image/png">
</head>
<body>
    
    <div class="login-wrapper">
        <div class="login-box">
            
            <img src="img/login_logo.png" alt="Logo" class="login-logo">

            <h2>Iniciar Sesión</h2>
            <p class="login-subtitle">Ingresa para usar la calculadora profesional</p>
            
            <form method="POST" action="">
                <div class="input-group">
                    <input type="text" name="usuario" placeholder="Usuario" required autocomplete="off">
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>
                
                <button type="submit" class="login-btn">Entrar</button>
            </form>

            <?php if(!empty($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="register-section">
                <p>¿Aún no tienes cuenta?</p>
                <a href="registro.php" class="register-btn">Crear una cuenta nueva</a>
            </div>

        </div>
    </div>

</body>
</html>