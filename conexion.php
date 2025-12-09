<?php
// Configuración de la conexión a MySQL (XAMPP)
$host = 'localhost';           // Host de XAMPP (generalmente localhost)
$usuario = 'root';             // Usuario por defecto en XAMPP
$contrasena = '';              // Contraseña vacía por defecto en XAMPP
$base_datos = 'hamburguesas';     // Cambiar por el nombre de tu base de datos

try {
    // Crear conexión usando PDO (más seguro que mysqli)
    $conexion = new PDO(
        "mysql:host=$host;dbname=$base_datos;charset=utf8mb4",
        $usuario,
        $contrasena,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        )
    );
    
    // Conexión establecida correctamente
    
} catch (PDOException $e) {
    // Manejo de errores
    die("Error de conexión: " . $e->getMessage());
}
?>
