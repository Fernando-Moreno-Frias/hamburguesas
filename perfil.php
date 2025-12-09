<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require 'conexion.php';

// Obtener información del usuario
try {
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();
    
    // Obtener historial de pedidos
    $stmt = $conexion->prepare(
        "SELECT p.*, 
                (SELECT COUNT(*) FROM detalles_pedidos dp WHERE dp.pedido_id = p.id) as cantidad_items
         FROM pedidos p 
         WHERE p.usuario_id = ? 
         ORDER BY p.fecha_pedido DESC 
         LIMIT 10"
    );
    $stmt->execute([$_SESSION['usuario_id']]);
    $pedidos = $stmt->fetchAll();
} catch (PDOException $e) {
    $usuario = array();
    $pedidos = array();
}

$titulo_pagina = 'Perfil - Hamburguesas Deliciosas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .contenedor-perfil {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .titulo-perfil {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
        }

        .grid-perfil {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .tarjeta-perfil {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .seccion-titulo {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f5a623;
        }

        .info-campo {
            margin-bottom: 15px;
        }

        .info-etiqueta {
            color: #999;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .info-valor {
            color: #333;
            font-size: 16px;
            word-break: break-word;
        }

        .estatus-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .estatus-confirmado {
            background: #d4edda;
            color: #155724;
        }

        .estatus-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .estatus-entregado {
            background: #cfe2ff;
            color: #084298;
        }

        .estadisticas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .estadistica-item {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .estadistica-numero {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .estadistica-etiqueta {
            font-size: 12px;
            opacity: 0.9;
        }

        .historial-pedidos {
            grid-column: 1 / -1;
        }

        .tabla-pedidos {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-pedidos thead {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
        }

        .tabla-pedidos th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        .tabla-pedidos td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .tabla-pedidos tr:hover {
            background: #f9f9f9;
        }

        .no-pedidos {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .boton-editar {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .boton-editar:hover {
            background: #2980b9;
        }

        .boton-detalles {
            background: #27ae60;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .boton-detalles:hover {
            background: #229954;
        }

        @media (max-width: 768px) {
            .grid-perfil {
                grid-template-columns: 1fr;
            }

            .historial-pedidos {
                grid-column: 1;
            }

            .tabla-pedidos {
                font-size: 14px;
            }

            .tabla-pedidos th,
            .tabla-pedidos td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="contenedor-perfil">
        <h1 class="titulo-perfil">👤 Mi Perfil</h1>

        <div class="grid-perfil">
            <!-- Información Personal -->
            <div class="tarjeta-perfil">
                <div class="seccion-titulo">📋 Información Personal</div>
                
                <div class="info-campo">
                    <div class="info-etiqueta">Nombre</div>
                    <div class="info-valor"><?php echo htmlspecialchars($usuario['nombre'] ?? 'No disponible'); ?></div>
                </div>

                <div class="info-campo">
                    <div class="info-etiqueta">Correo</div>
                    <div class="info-valor"><?php echo htmlspecialchars($usuario['correo'] ?? 'No disponible'); ?></div>
                </div>

                <div class="info-campo">
                    <div class="info-etiqueta">Teléfono</div>
                    <div class="info-valor"><?php echo htmlspecialchars($usuario['telefono'] ?? 'No disponible'); ?></div>
                </div>

                <div class="info-campo">
                    <div class="info-etiqueta">Miembro Desde</div>
                    <div class="info-valor">
                        <?php 
                        if (isset($usuario['fecha_registro'])) {
                            echo date('d/m/Y', strtotime($usuario['fecha_registro']));
                        } else {
                            echo 'No disponible';
                        }
                        ?>
                    </div>
                </div>

                <button class="boton-editar" style="width: 100%; margin-top: 15px;">
                    ✏️ Editar Perfil
                </button>
            </div>

            <!-- Estadísticas -->
            <div class="tarjeta-perfil">
                <div class="seccion-titulo">📊 Mis Estadísticas</div>
                
                <div class="estadisticas">
                    <div class="estadistica-item">
                        <div class="estadistica-numero"><?php echo count($pedidos); ?></div>
                        <div class="estadistica-etiqueta">Pedidos Totales</div>
                    </div>
                    
                    <div class="estadistica-item">
                        <div class="estadistica-numero">
                            <?php 
                            $total_gastado = 0;
                            foreach ($pedidos as $pedido) {
                                $total_gastado += $pedido['total'];
                            }
                            echo '$' . number_format($total_gastado, 0);
                            ?>
                        </div>
                        <div class="estadistica-etiqueta">Total Gastado</div>
                    </div>
                </div>
            </div>

            <!-- Historial de Pedidos -->
            <div class="tarjeta-perfil historial-pedidos">
                <div class="seccion-titulo">📦 Historial de Pedidos</div>
                
                <?php if (!empty($pedidos)): ?>
                    <table class="tabla-pedidos">
                        <thead>
                            <tr>
                                <th>#Pedido</th>
                                <th>Fecha</th>
                                <th>Cantidad</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td>#<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pedido['fecha_pedido'])); ?></td>
                                    <td><?php echo $pedido['cantidad_items']; ?> items</td>
                                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                    <td>
                                        <span class="estatus-badge estatus-<?php echo $pedido['estado']; ?>">
                                            <?php echo ucfirst($pedido['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="boton-detalles">Ver</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-pedidos">
                        <p>No tienes pedidos aún. ¡Comienza a ordenar! 🍔</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
