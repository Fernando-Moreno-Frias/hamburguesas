<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina ?? 'Hamburguesas Deliciosas'; ?></title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        header {
            background: linear-gradient(135deg, #f5a623 0%, #d35400 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        header .contenedor-header {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }

        header .logo:hover {
            opacity: 0.9;
        }

        header nav {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        header nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        header nav a:hover {
            opacity: 0.8;
        }

        header .usuario-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        header .carrito-icono {
            position: relative;
            cursor: pointer;
            font-size: 20px;
        }

        header .carrito-contador {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        header .boton-logout {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border: 2px solid white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        header .boton-logout:hover {
            background: white;
            color: #d35400;
        }

        @media (max-width: 768px) {
            header nav {
                gap: 15px;
            }

            header .logo {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="contenedor-header">
            <a href="menu.php" class="logo">
                🍔 Hamburguesas Deliciosas
            </a>

            <nav>
                <a href="menu.php">Menú</a>
                <a href="perfil.php">Mi Perfil</a>
                
                <div class="usuario-menu">
                    <a href="carrito.php" class="carrito-icono">
                        🛒
                        <?php
                        $cantidad_carrito = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
                        if ($cantidad_carrito > 0):
                        ?>
                        <span class="carrito-contador"><?php echo $cantidad_carrito; ?></span>
                        <?php endif; ?>
                    </a>

                    <button class="boton-logout" onclick="location.href='logout.php'">
                        Salir
                    </button>
                </div>
            </nav>
        </div>
    </header>
</body>
</html>
