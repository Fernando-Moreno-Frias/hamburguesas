<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Procesar acciones del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $producto_id = (int)($_POST['producto_id'] ?? 0);

    if ($accion === 'eliminar' && $producto_id > 0) {
        // Eliminar producto del carrito
        foreach ($_SESSION['carrito'] as $key => $item) {
            if ($item['id'] === $producto_id) {
                unset($_SESSION['carrito'][$key]);
                break;
            }
        }
        // Reindeizar el array
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    } elseif ($accion === 'actualizar_cantidad') {
        $nueva_cantidad = (int)($_POST['cantidad'] ?? 0);
        if ($nueva_cantidad > 0 && $nueva_cantidad <= 10) {
            foreach ($_SESSION['carrito'] as &$item) {
                if ($item['id'] === $producto_id) {
                    $item['cantidad'] = $nueva_cantidad;
                    break;
                }
            }
        }
    } elseif ($accion === 'vaciar') {
        $_SESSION['carrito'] = array();
    }
}

// Calcular totales
$subtotal = 0;
$impuesto = 0;
$total = 0;

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $subtotal += $item['precio'] * $item['cantidad'];
    }
    $impuesto = $subtotal * 0.10; // 10% de impuesto
    $total = $subtotal + $impuesto;
}

$titulo_pagina = 'Carrito - Hamburguesas Deliciosas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .contenedor-carrito {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .titulo-carrito {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
        }

        .contenedor-carrito-contenido {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }

        .tabla-carrito {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .tabla-carrito table {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-carrito th {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .tabla-carrito td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .tabla-carrito tr:last-child td {
            border-bottom: none;
        }

        .fila-producto {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .nombre-producto {
            font-weight: 600;
            color: #333;
        }

        .cantidad-selector {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .cantidad-selector input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
        }

        .cantidad-selector button {
            background: #f0f0f0;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .cantidad-selector button:hover {
            background: #d35400;
            color: white;
        }

        .precio {
            color: #f5a623;
            font-weight: 600;
        }

        .boton-eliminar {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }

        .boton-eliminar:hover {
            background: #c0392b;
        }

        .resumen-pedido {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .resumen-titulo {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #f5a623;
            padding-bottom: 10px;
        }

        .renglon-resumen {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #666;
        }

        .renglon-resumen.total {
            border-top: 2px solid #f0f0f0;
            padding-top: 12px;
            margin-top: 12px;
            font-size: 18px;
            font-weight: 700;
            color: #f5a623;
        }

        .boton-checkout {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .boton-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(39, 174, 96, 0.3);
        }

        .boton-continuar {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .boton-continuar:hover {
            background: #2980b9;
        }

        .carrito-vacio {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .carrito-vacio h2 {
            font-size: 24px;
            color: #999;
            margin-bottom: 20px;
        }

        .carrito-vacio a {
            display: inline-block;
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .carrito-vacio a:hover {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .contenedor-carrito-contenido {
                grid-template-columns: 1fr;
            }

            .resumen-pedido {
                position: static;
                top: auto;
            }

            .tabla-carrito th:nth-child(3),
            .tabla-carrito td:nth-child(3) {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="contenedor-carrito">
        <h1 class="titulo-carrito">🛒 Mi Carrito de Compras</h1>

        <?php if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): ?>
            <div class="contenedor-carrito-contenido">
                <div class="tabla-carrito">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['carrito'] as $item): ?>
                                <tr>
                                    <td class="nombre-producto"><?php echo htmlspecialchars($item['nombre']); ?></td>
                                    <td>
                                        <form method="POST" style="display: flex; gap: 5px;">
                                            <input type="hidden" name="accion" value="actualizar_cantidad">
                                            <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                            <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" min="1" max="10" style="width: 50px;">
                                            <button type="submit" style="background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">✓</button>
                                        </form>
                                    </td>
                                    <td class="precio">$<?php echo number_format($item['precio'], 2); ?></td>
                                    <td class="precio">$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="accion" value="eliminar">
                                            <input type="hidden" name="producto_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" class="boton-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="resumen-pedido">
                    <div class="resumen-titulo">📊 Resumen del Pedido</div>
                    
                    <div class="renglon-resumen">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="renglon-resumen">
                        <span>Impuesto (10%):</span>
                        <span>$<?php echo number_format($impuesto, 2); ?></span>
                    </div>
                    
                    <div class="renglon-resumen total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>

                    <a href="checkout.php" class="boton-checkout">Proceder al Pago 💳</a>
                    <button class="boton-continuar" onclick="location.href='menu.php'">Continuar Comprando</button>
                </div>
            </div>
        <?php else: ?>
            <div class="carrito-vacio">
                <h2>Tu carrito está vacío 😢</h2>
                <p style="color: #666; margin-bottom: 20px;">Agrega deliciosas hamburguesas para comenzar</p>
                <a href="menu.php">← Volver al Menú</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
