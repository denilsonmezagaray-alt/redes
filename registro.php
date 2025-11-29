<?php
session_start();
include 'php/db.php';

$mensaje = "";
$clase_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($usuario) || empty($password)) {
        $mensaje = "⚠️ Completa todos los campos.";
        $clase_mensaje = "error-msg";
    } 
    elseif ($password !== $confirm_password) {
        $mensaje = "❌ Las contraseñas no coinciden.";
        $clase_mensaje = "error-msg";
    } 
    else {
        $check = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $check->bind_param("s", $usuario);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mensaje = "⚠️ El usuario ya existe.";
            $clase_mensaje = "error-msg";
        } else {
            $insert = $conexion->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
            $insert->bind_param("ss", $usuario, $password);

            if ($insert->execute()) {
                $mensaje = "✅ Cuenta creada. <a href='index.php'>Iniciar Sesión</a>";
                $clase_mensaje = "success-msg";
            } else {
                $mensaje = "Error del sistema.";
                $clase_mensaje = "error-msg";
            }
            $insert->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="css/registro.css">
</head>
<body>
    
    <div class="login-wrapper">
        <div class="login-box">
            
            <div class="logo-formal">👤</div>

            <h2>Registro de Usuario</h2>
            <p class="login-subtitle">Crea tus credenciales de acceso</p>
            
            <form method="POST" action="">
                
                <div class="input-group">
                    <input type="text" name="usuario" placeholder="Nombre de Usuario" required autocomplete="off">
                </div>
                
                <div class="input-group">
                    <input type="password" name="password" placeholder="Contraseña" required>
                </div>

                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="Confirmar Contraseña" required>
                </div>
                
                <button type="submit" class="btn-register-action">Registrarme</button>

            </form>

            <?php if(!empty($mensaje)): ?>
                <div class="<?php echo $clase_mensaje; ?>"><?php echo $mensaje; ?></div>
            <?php endif; ?>

            <a href="index.php" class="back-link">← Volver al inicio de sesión</a>

        </div>
    </div>

</body>
</html>