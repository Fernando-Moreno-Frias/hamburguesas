<?php
session_start();

// Si el usuario ya está logueado, redirigir al menú
if (isset($_SESSION['usuario_id'])) {
    header('Location: menu.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'conexion.php';
    
    $correo = htmlspecialchars(trim($_POST['correo'] ?? ''), ENT_QUOTES, 'UTF-8');
    $contrasena = $_POST['contrasena'] ?? '';
    
    if (empty($correo) || empty($contrasena)) {
        $error = 'Por favor completa todos los campos';
    } else {
        try {
            $stmt = $conexion->prepare("SELECT id, nombre, correo, contrasena FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
                // Credenciales correctas
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_correo'] = $usuario['correo'];
                
                header('Location: menu.php');
                exit;
            } else {
                $error = 'Correo o contraseña incorrectos';
            }
        } catch (PDOException $e) {
            $error = 'Error en la base de datos';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Hamburguesas Deliciosas</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .formulario-login {
            animation: slideIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="contenedor-principal">
        <div class="contenedor-registro">
            <div class="encabezado">
                <h1>🍔 Hamburguesas Deliciosas</h1>
                <p>Inicia sesión para continuar comprando</p>
            </div>

            <?php if ($error): ?>
                <div style="background: #fee; border: 1px solid #fcc; color: #c33; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="formulario-login">
                
                <div class="grupo-campo">
                    <label for="correo">
                        <span class="icono">📧</span> Correo Electrónico
                    </label>
                    <input 
                        type="email" 
                        id="correo" 
                        name="correo" 
                        placeholder="tu@correo.com"
                        required
                    >
                </div>

                <div class="grupo-campo">
                    <label for="contrasena">
                        <span class="icono">🔐</span> Contraseña
                    </label>
                    <input 
                        type="password" 
                        id="contrasena" 
                        name="contrasena" 
                        placeholder="Tu contraseña"
                        required
                    >
                </div>

                <button type="submit" class="boton-registro">Iniciar Sesión</button>
            </form>

            <div class="pie-registro">
                <p>¿No tienes cuenta? <a href="index.html">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>
