<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: menu.php');
    exit;
}

// Obtener datos del producto
$producto_id = (int)$_POST['producto_id'];
$producto_nombre = htmlspecialchars($_POST['producto_nombre']);
$producto_precio = (float)$_POST['producto_precio'];
$cantidad = (int)$_POST['cantidad'] ?? 1;

// Validaciones básicas
if ($producto_id <= 0 || $cantidad <= 0 || $cantidad > 10) {
    header('Location: menu.php');
    exit;
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Verificar si el producto ya está en el carrito
$producto_existe = false;
foreach ($_SESSION['carrito'] as &$item) {
    if ($item['id'] === $producto_id) {
        $item['cantidad'] += $cantidad;
        $producto_existe = true;
        break;
    }
}

// Si no existe, agregarlo
if (!$producto_existe) {
    $_SESSION['carrito'][] = array(
        'id' => $producto_id,
        'nombre' => $producto_nombre,
        'precio' => $producto_precio,
        'cantidad' => $cantidad
    );
}

// Redirigir al menú con mensaje de éxito
$_SESSION['mensaje_exito'] = "¡$producto_nombre agregada al carrito! 🛒";
header('Location: menu.php');
exit;
?>
