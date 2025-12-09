<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require 'conexion.php';

// Obtener hamburguesas de la base de datos
try {
    $stmt = $conexion->prepare("SELECT * FROM menu_hamburguesas WHERE disponible = TRUE ORDER BY id");
    $stmt->execute();
    $hamburguesas = $stmt->fetchAll();
} catch (PDOException $e) {
    $hamburguesas = array();
}

$titulo_pagina = 'Menú - Hamburguesas Deliciosas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        .contenedor-menu {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .bienvenida {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 40px;
            text-align: center;
        }

        .bienvenida h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .bienvenida p {
            font-size: 16px;
            opacity: 0.9;
        }

        .titulo-seccion {
            font-size: 24px;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }

        .grid-hamburguesas {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .tarjeta-hamburguesa {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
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

        .tarjeta-hamburguesa:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .imagen-hamburguesa {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            overflow: hidden;
        }

        .imagen-hamburguesa img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .contenido-hamburguesa {
            padding: 20px;
        }

        .contenido-hamburguesa h3 {
            color: #333;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .contenido-hamburguesa p {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .precio-hamburguesa {
            font-size: 24px;
            color: #f5a623;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .cantidad-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .cantidad-selector button {
            background: #f0f0f0;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .cantidad-selector button:hover {
            background: #d35400;
            color: white;
        }

        .cantidad-selector input {
            width: 50px;
            text-align: center;
            border: 2px solid #f5a623;
            border-radius: 6px;
            padding: 8px;
            font-weight: bold;
        }

        .boton-agregar {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .boton-agregar:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(213, 52, 0, 0.3);
        }

        .boton-agregar:active {
            transform: scale(0.98);
        }

        .sin-hamburguesas {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .grid-hamburguesas {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .bienvenida h2 {
                font-size: 22px;
            }

            .titulo-seccion {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="contenedor-menu">
        <div class="bienvenida">
            <h2>¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>! 👋</h2>
            <p>Disfruta de nuestras deliciosas hamburguesas artesanales</p>
        </div>

        <h2 class="titulo-seccion">📋 Nuestro Menú</h2>

        <?php if (!empty($hamburguesas)): ?>
            <div class="grid-hamburguesas">
                <?php foreach ($hamburguesas as $hamburguesa): ?>
                    <div class="tarjeta-hamburguesa">
                        <div class="imagen-hamburguesa">
                            <?php if (!empty($hamburguesa['imagen'])): ?>
                                <img src="<?php echo htmlspecialchars($hamburguesa['imagen']); ?>" alt="<?php echo htmlspecialchars($hamburguesa['nombre']); ?>">
                            <?php else: ?>
                                🍔
                            <?php endif; ?>
                        </div>
                        <div class="contenido-hamburguesa">
                            <h3><?php echo htmlspecialchars($hamburguesa['nombre']); ?></h3>
                            <p><?php echo htmlspecialchars($hamburguesa['descripcion'] ?? 'Sin descripción'); ?></p>
                            <div class="precio-hamburguesa">$<?php echo number_format($hamburguesa['precio'], 2); ?></div>
                            
                            <form action="agregar_carrito.php" method="POST" class="formulario-agregar">
                                <input type="hidden" name="producto_id" value="<?php echo $hamburguesa['id']; ?>">
                                <input type="hidden" name="producto_nombre" value="<?php echo htmlspecialchars($hamburguesa['nombre']); ?>">
                                <input type="hidden" name="producto_precio" value="<?php echo $hamburguesa['precio']; ?>">
                                
                                <div class="cantidad-selector">
                                    <button type="button" onclick="restarCantidad(this)">−</button>
                                    <input type="number" name="cantidad" value="1" min="1" max="10" readonly>
                                    <button type="button" onclick="sumarCantidad(this)">+</button>
                                </div>
                                
                                <button type="submit" class="boton-agregar">
                                    🛒 Agregar al Carrito
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="sin-hamburguesas">
                <p>No hay hamburguesas disponibles en este momento. ¡Vuelve pronto!</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function sumarCantidad(btn) {
            const input = btn.parentElement.querySelector('input');
            if (parseInt(input.value) < 10) {
                input.value = parseInt(input.value) + 1;
            }
        }

        function restarCantidad(btn) {
            const input = btn.parentElement.querySelector('input');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
    </script>
</body>
</html>
