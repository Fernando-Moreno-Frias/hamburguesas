<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Verificar si hay artículos en el carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit;
}

require 'conexion.php';

$error = '';
$pedido_realizado = false;

// Procesar el pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $direccion = htmlspecialchars(trim($_POST['direccion'] ?? ''), ENT_QUOTES, 'UTF-8');
    $metodo_pago = htmlspecialchars(trim($_POST['metodo_pago'] ?? ''), ENT_QUOTES, 'UTF-8');
    $notas = htmlspecialchars(trim($_POST['notas'] ?? ''), ENT_QUOTES, 'UTF-8');

    if (empty($direccion) || empty($metodo_pago)) {
        $error = 'Por favor completa todos los campos requeridos';
    } else {
        try {
            // Calcular totales
            $subtotal = 0;
            foreach ($_SESSION['carrito'] as $item) {
                $subtotal += $item['precio'] * $item['cantidad'];
            }
            $impuesto = $subtotal * 0.10;
            $total = $subtotal + $impuesto;

            // Insertar pedido
            $stmt = $conexion->prepare(
                "INSERT INTO pedidos (usuario_id, total, estado, fecha_pedido, direccion, metodo_pago, notas) 
                 VALUES (?, ?, ?, NOW(), ?, ?, ?)"
            );
            
            $resultado = $stmt->execute([
                $_SESSION['usuario_id'],
                $total,
                'confirmado',
                $direccion,
                $metodo_pago,
                $notas
            ]);

            if ($resultado) {
                $pedido_id = $conexion->lastInsertId();
                
                // Guardar detalles del pedido
                foreach ($_SESSION['carrito'] as $item) {
                    $stmt = $conexion->prepare(
                        "INSERT INTO detalles_pedidos (pedido_id, producto_id, cantidad, precio) 
                         VALUES (?, ?, ?, ?)"
                    );
                    $stmt->execute([
                        $pedido_id,
                        $item['id'],
                        $item['cantidad'],
                        $item['precio']
                    ]);
                }

                // Limpiar carrito
                unset($_SESSION['carrito']);
                $_SESSION['pedido_confirmado'] = $pedido_id;
                $_SESSION['pedido_total'] = $total;
                
                header('Location: pedido_confirmado.php');
                exit;
            } else {
                $error = 'Error al crear el pedido. Intenta nuevamente.';
            }
        } catch (PDOException $e) {
            $error = 'Error en la base de datos: ' . $e->getMessage();
        }
    }
}

// Calcular totales
$subtotal = 0;
$cantidad_items = 0;
foreach ($_SESSION['carrito'] as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
    $cantidad_items += $item['cantidad'];
}
$impuesto = $subtotal * 0.10;
$total = $subtotal + $impuesto;

// Obtener datos del usuario
try {
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    $usuario = array();
}

$titulo_pagina = 'Checkout - Hamburguesas Deliciosas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .contenedor-checkout {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .titulo-checkout {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
        }

        .grid-checkout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }

        .formulario-checkout {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .seccion-checkout {
            margin-bottom: 30px;
        }

        .seccion-checkout:last-child {
            margin-bottom: 0;
        }

        .seccion-titulo {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f5a623;
        }

        .grupo-campo {
            margin-bottom: 15px;
        }

        .grupo-campo label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .grupo-campo input,
        .grupo-campo select,
        .grupo-campo textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        .grupo-campo input:focus,
        .grupo-campo select:focus,
        .grupo-campo textarea:focus {
            outline: none;
            border-color: #f5a623;
            box-shadow: 0 0 0 3px rgba(245, 166, 35, 0.1);
        }

        .grupo-campo textarea {
            resize: vertical;
            min-height: 100px;
        }

        .resumen-checkout {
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
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f5a623;
        }

        .item-resumen {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .item-resumen:last-child {
            border-bottom: 2px solid #f5a623;
            margin-bottom: 15px;
        }

        .renglon-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #666;
        }

        .renglon-total.total {
            font-size: 18px;
            font-weight: 700;
            color: #f5a623;
        }

        .boton-confirmar {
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

        .boton-confirmar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(39, 174, 96, 0.3);
        }

        .boton-volver {
            width: 100%;
            padding: 12px;
            background: #95a5a6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .boton-volver:hover {
            background: #7f8c8d;
        }

        .error-mensaje {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .grid-checkout {
                grid-template-columns: 1fr;
            }

            .resumen-checkout {
                position: static;
                top: auto;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="contenedor-checkout">
        <h1 class="titulo-checkout">💳 Checkout</h1>

        <?php if ($error): ?>
            <div class="error-mensaje">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="grid-checkout">
            <div class="formulario-checkout">
                <div class="seccion-checkout">
                    <div class="seccion-titulo">👤 Información Personal</div>
                    
                    <div class="grupo-campo">
                        <label>Nombre</label>
                        <input type="text" value="<?php echo htmlspecialchars($usuario['nombre'] ?? ''); ?>" disabled>
                    </div>
                    
                    <div class="grupo-campo">
                        <label>Correo</label>
                        <input type="email" value="<?php echo htmlspecialchars($usuario['correo'] ?? ''); ?>" disabled>
                    </div>
                    
                    <div class="grupo-campo">
                        <label>Teléfono</label>
                        <input type="tel" value="<?php echo htmlspecialchars($usuario['telefono'] ?? ''); ?>" disabled>
                    </div>
                </div>

                <div class="seccion-checkout">
                    <div class="seccion-titulo">📍 Dirección de Entrega</div>
                    
                    <div class="grupo-campo">
                        <label for="direccion">Dirección Completa *</label>
                        <textarea name="direccion" id="direccion" placeholder="Calle, número, apartamento, ciudad, estado, código postal" required></textarea>
                    </div>
                </div>

                <div class="seccion-checkout">
                    <div class="seccion-titulo">💳 Método de Pago</div>
                    
                    <div class="grupo-campo">
                        <label for="metodo_pago">Selecciona un método *</label>
                        <select name="metodo_pago" id="metodo_pago" required>
                            <option value="">-- Selecciona --</option>
                            <option value="tarjeta_credito">Tarjeta de Crédito</option>
                            <option value="tarjeta_debito">Tarjeta de Débito</option>
                            <option value="paypal">PayPal</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                            <option value="efectivo">Pago en Efectivo</option>
                        </select>
                    </div>
                </div>

                <div class="seccion-checkout">
                    <div class="seccion-titulo">📝 Notas Adicionales</div>
                    
                    <div class="grupo-campo">
                        <label for="notas">Instrucciones especiales (opcional)</label>
                        <textarea name="notas" id="notas" placeholder="Ej: Sin cebolla, extra queso, etc."></textarea>
                    </div>
                </div>
            </div>

            <div class="resumen-checkout">
                <div class="resumen-titulo">📊 Tu Pedido</div>
                
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <div class="item-resumen">
                        <span><?php echo htmlspecialchars($item['nombre']); ?> x<?php echo $item['cantidad']; ?></span>
                        <span>$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="renglon-total">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                
                <div class="renglon-total">
                    <span>Impuesto (10%):</span>
                    <span>$<?php echo number_format($impuesto, 2); ?></span>
                </div>
                
                <div class="renglon-total total">
                    <span>Total a Pagar:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>

                <button type="submit" class="boton-confirmar">
                    Confirmar Pedido ✓
                </button>
                <button type="button" class="boton-volver" onclick="location.href='carrito.php'">
                    Volver al Carrito
                </button>
            </div>
        </form>
    </div>
</body>
</html>
