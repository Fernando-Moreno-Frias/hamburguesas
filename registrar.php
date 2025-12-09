<?php
session_start();
require 'conexion.php';

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.html');
    exit;
}

// Obtener y sanitizar datos
$nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''), ENT_QUOTES, 'UTF-8');
$correo = htmlspecialchars(trim($_POST['correo'] ?? ''), ENT_QUOTES, 'UTF-8');
$telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''), ENT_QUOTES, 'UTF-8');
$contrasena = $_POST['contrasena'] ?? '';
$confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';

// Array para almacenar errores
$errores = array();

// Validaciones
if (empty($nombre) || strlen($nombre) < 3) {
    $errores[] = "El nombre debe tener al menos 3 caracteres";
}

if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Correo inválido";
}

if (empty($telefono) || strlen(preg_replace('/\D/', '', $telefono)) < 9) {
    $errores[] = "Teléfono inválido";
}

if (empty($contrasena) || strlen($contrasena) < 8) {
    $errores[] = "La contraseña debe tener al menos 8 caracteres";
}

if ($contrasena !== $confirmar_contrasena) {
    $errores[] = "Las contraseñas no coinciden";
}

// Si hay errores, regresar al formulario
if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    header('Location: index.html');
    exit;
}

try {
    // Verificar si el correo ya existe
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['errores'] = array("Este correo ya está registrado");
        header('Location: index.html');
        exit;
    }
    
    // Encriptar contraseña
    $contrasena_encriptada = password_hash($contrasena, PASSWORD_BCRYPT);
    
    // Insertar nuevo usuario
    $stmt = $conexion->prepare(
        "INSERT INTO usuarios (nombre, correo, telefono, contrasena, fecha_registro) 
         VALUES (?, ?, ?, ?, NOW())"
    );
    
    $resultado = $stmt->execute([
        $nombre,
        $correo,
        $telefono,
        $contrasena_encriptada
    ]);
    
    if ($resultado) {
        $_SESSION['exito'] = "¡Registro exitoso! Bienvenido a Hamburguesas Deliciosas";
        $_SESSION['usuario_id'] = $conexion->lastInsertId();
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_correo'] = $correo;
        header('Location: menu.php');
        exit;
    } else {
        $_SESSION['errores'] = array("Error al registrar el usuario. Intenta nuevamente");
        header('Location: index.html');
        exit;
    }
    
} catch (PDOException $e) {
    $_SESSION['errores'] = array("Error en la base de datos: " . $e->getMessage());
    header('Location: index.html');
    exit;
}
?>
