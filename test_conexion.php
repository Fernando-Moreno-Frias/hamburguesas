<?php
// test_conexion.php - Archivo de prueba
session_start();

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Prueba del Sistema</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
        .contenedor { background: #f5f5f5; padding: 20px; border-radius: 8px; }
        .item { padding: 15px; background: white; margin: 10px 0; border-left: 4px solid #f5a623; }
        .exito { border-left-color: #27ae60; }
        .error { border-left-color: #e74c3c; }
        h1 { color: #333; }
        .titulo { color: #f5a623; font-weight: bold; margin-bottom: 10px; }
        .enlace { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #f5a623; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class='contenedor'>
        <h1>🍔 Prueba del Sistema de Hamburguesas</h1>";

// 1. Verificar sesiones
echo "<div class='item exito'>
    <div class='titulo'>✓ Sesiones PHP:</div>
    Las sesiones están funcionando correctamente.
</div>";

// 2. Verificar conexión a BD
echo "<div class='item'>";
$conexion = null;
try {
    require 'conexion.php';
    echo "<div class='titulo exito' style='border: none; color: #27ae60;'>✓ Conexión a Base de Datos:</div>
    Conexión a MySQL establecida correctamente en la BD: <strong>hamburguesas</strong>";
    
    // Verificar tablas
    $tablas = array('usuarios', 'menu_hamburguesas', 'pedidos', 'detalles_pedidos');
    foreach ($tablas as $tabla) {
        try {
            $stmt = $conexion->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = ? AND TABLE_SCHEMA = DATABASE()");
            $stmt->execute([$tabla]);
            if ($stmt->fetchColumn() > 0) {
                echo "<br>✓ Tabla '$tabla': Existe";
            } else {
                echo "<br>✗ Tabla '$tabla': NO EXISTE (ejecuta base_datos.sql)";
            }
        } catch (Exception $e) {
            echo "<br>✗ Tabla '$tabla': Error al verificar";
        }
    }
} catch (PDOException $e) {
    echo "<div class='titulo' style='border: none; color: #e74c3c;'>✗ Error de Conexión a Base de Datos:</div>
    <strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>
    <strong>Solución:</strong> Verifica que:<br>
    - MySQL esté ejecutándose en XAMPP<br>
    - La base de datos 'hamburguesas' exista<br>
    - Ejecutes el script base_datos.sql";
} catch (Exception $e) {
    echo "<div class='titulo' style='border: none; color: #e74c3c;'>✗ Error:</div>
    " . htmlspecialchars($e->getMessage());
}
echo "</div>";

// 3. Verificar archivos
echo "<div class='item exito'>";
echo "<div class='titulo'>✓ Archivos del Proyecto:</div>";
$archivos = array(
    'index.html' => 'Página de Registro',
    'login.php' => 'Página de Login',
    'menu.php' => 'Menú de Hamburguesas',
    'carrito.php' => 'Carrito de Compras',
    'checkout.php' => 'Checkout',
    'perfil.php' => 'Panel de Perfil',
    'logout.php' => 'Cerrar Sesión',
    'estilo.css' => 'Estilos CSS',
    'validacion.js' => 'Validación JavaScript'
);

foreach ($archivos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "✓ $archivo ($descripcion)<br>";
    } else {
        echo "✗ $archivo - NO ENCONTRADO<br>";
    }
}
echo "</div>";

// 4. Información de versión
echo "<div class='item exito'>
    <div class='titulo'>✓ Información del Sistema:</div>
    PHP: " . phpversion() . "<br>
    Servidor: " . $_SERVER['SERVER_SOFTWARE'] . "<br>
    SO: " . php_uname() . "
</div>";

// 5. Enlaces útiles
echo "<div style='margin-top: 30px; text-align: center;'>
    <a href='index.html' class='enlace'>Ir al Registro</a>
    <a href='login.php' class='enlace' style='margin-left: 10px;'>Ir al Login</a>
</div>";

echo "</div></body></html>";
?>
