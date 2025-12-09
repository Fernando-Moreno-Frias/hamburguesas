<?php
session_start();

// Verificar si hay pedido confirmado
if (!isset($_SESSION['pedido_confirmado'])) {
    header('Location: menu.php');
    exit;
}

$pedido_id = $_SESSION['pedido_confirmado'];
$pedido_total = $_SESSION['pedido_total'] ?? 0;

// Limpiar las variables
unset($_SESSION['pedido_confirmado']);
unset($_SESSION['pedido_total']);

$titulo_pagina = 'Pedido Confirmado - Hamburguesas Deliciosas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .contenedor-confirmacion {
            max-width: 600px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .tarjeta-confirmacion {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icono-confirmacion {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-out;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .titulo-confirmacion {
            font-size: 32px;
            color: #27ae60;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .subtitulo-confirmacion {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }

        .detalles-pedido {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            border-left: 4px solid #27ae60;
        }

        .detalle-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 16px;
        }

        .detalle-item:last-child {
            margin-bottom: 0;
            border-top: 2px solid #ddd;
            padding-top: 12px;
            font-weight: 700;
            color: #f5a623;
        }

        .tiempo-estimado {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-size: 16px;
            font-weight: 600;
        }

        .botones-finales {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }

        .boton-final {
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .boton-final.primario {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
        }

        .boton-final.primario:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(39, 174, 96, 0.3);
        }

        .boton-final.secundario {
            background: #3498db;
            color: white;
        }

        .boton-final.secundario:hover {
            background: #2980b9;
        }

        .informacion-adicional {
            background: #eef5ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
            color: #333;
        }

        .informacion-adicional strong {
            color: #2c3e50;
        }

        @media (max-width: 600px) {
            .tarjeta-confirmacion {
                padding: 25px;
            }

            .titulo-confirmacion {
                font-size: 24px;
            }

            .botones-finales {
                grid-template-columns: 1fr;
            }

            .icono-confirmacion {
                font-size: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="contenedor-confirmacion">
        <div class="tarjeta-confirmacion">
            <div class="icono-confirmacion">✅</div>
            
            <h1 class="titulo-confirmacion">¡Pedido Confirmado!</h1>
            <p class="subtitulo-confirmacion">Gracias por tu compra</p>

            <div class="detalles-pedido">
                <div class="detalle-item">
                    <span>Número de Pedido:</span>
                    <strong>#<?php echo str_pad($pedido_id, 6, '0', STR_PAD_LEFT); ?></strong>
                </div>
                <div class="detalle-item">
                    <span>Cliente:</span>
                    <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
                </div>
                <div class="detalle-item">
                    <span>Total a Pagar:</span>
                    <strong>$<?php echo number_format($pedido_total, 2); ?></strong>
                </div>
            </div>

            <div class="tiempo-estimado">
                🚚 Tiempo de Entrega: 30-45 minutos
            </div>

            <div class="informacion-adicional">
                <p><strong>📧 Confirmación:</strong> Se ha enviado un correo de confirmación a tu bandeja de entrada</p>
                <p style="margin-top: 10px;"><strong>📱 Seguimiento:</strong> Podrás ver el estado de tu pedido en tu perfil</p>
            </div>

            <div class="botones-finales">
                <a href="menu.php" class="boton-final primario">
                    🍔 Ordenar Más
                </a>
                <a href="perfil.php" class="boton-final secundario">
                    📦 Ver Pedidos
                </a>
            </div>
        </div>
    </div>
</body>
</html>
