-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 09-12-2025 a las 16:05:09
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hamburguesas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedidos`
--

CREATE TABLE `detalles_pedidos` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalles_pedidos`
--

INSERT INTO `detalles_pedidos` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio`) VALUES
(1, 1, 1, 1, 5.99),
(2, 2, 1, 1, 5.99),
(3, 3, 1, 2, 5.99);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `menu_hamburguesas`
--

CREATE TABLE `menu_hamburguesas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(8,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `menu_hamburguesas`
--

INSERT INTO `menu_hamburguesas` (`id`, `nombre`, `descripcion`, `precio`, `imagen`, `disponible`, `fecha_creacion`) VALUES
(1, 'Clásica', 'Pan, carne, lechuga, tomate y cebolla', 5.99, NULL, 1, '2025-12-02 16:27:29'),
(2, 'Deluxe', 'Pan, doble carne, queso, tomate, lechuga, cebolla y salsa BBQ', 8.99, NULL, 1, '2025-12-02 16:27:29'),
(3, 'Queso Derretido', 'Pan, carne, doble queso cheddar y salsa de queso', 7.49, NULL, 1, '2025-12-02 16:27:29'),
(4, 'Tocino & Queso', 'Pan, carne, tocino crujiente y queso suizo', 8.49, NULL, 1, '2025-12-02 16:27:29'),
(5, 'Vegetariana', 'Pan, hamburguesa vegetal, aguacate, lechuga, tomate', 6.99, NULL, 1, '2025-12-02 16:27:29'),
(6, 'Spicy Jalapeño', 'Pan, carne, jalapeños, queso pepper jack y salsa picante', 7.99, NULL, 1, '2025-12-02 16:27:29'),
(7, 'Champiñones', 'Pan, carne, champiñones salteados y queso', 7.49, NULL, 1, '2025-12-02 16:27:29'),
(8, 'La Gigante', 'Pan, triple carne, queso, tocino, cebolla caramelizada', 11.99, NULL, 1, '2025-12-02 16:27:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` varchar(50) DEFAULT 'confirmado',
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `direccion` text DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `usuario_id`, `total`, `estado`, `fecha_pedido`, `direccion`, `metodo_pago`, `notas`) VALUES
(1, 1, 6.59, 'confirmado', '2025-12-02 16:31:57', 'calle victoria col. soledad', 'paypal', 'sin cebolla'),
(2, 1, 6.59, 'confirmado', '2025-12-03 14:55:46', 'calle juan aldama, col. independesia #506', 'tarjeta_credito', 'sin cebolla'),
(3, 1, 13.18, 'confirmado', '2025-12-03 15:18:49', 'dfdsffdfsf', 'tarjeta_credito', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro`
--

CREATE TABLE `registro` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `teléfono` varchar(20) NOT NULL,
  `contraseña` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `telefono`, `contrasena`, `fecha_registro`, `activo`) VALUES
(1, 'Fernando Moreno Frías', 'fer.moreno1512@gmail.com', '+528991478675', '$2y$10$/RI9NG104tUP7RvHy7zb2uw0hhRoHlmByEkAJOhVj9JcXqWt0h2sW', '2025-12-02 16:28:53', 1),
(2, 'Abraham', 'aeli.rmzdiaz@gmail.com', '8992278755', '$2y$10$8az0jvLNg.wvM.GApEpnU.MgWKhrZ3o/7loarQ.NHl6en.hl7bOdO', '2025-12-03 14:49:42', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `menu_hamburguesas`
--
ALTER TABLE `menu_hamburguesas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_id` (`usuario_id`),
  ADD KEY `idx_fecha_pedido` (`fecha_pedido`);

--
-- Indices de la tabla `registro`
--
ALTER TABLE `registro`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `menu_hamburguesas`
--
ALTER TABLE `menu_hamburguesas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `registro`
--
ALTER TABLE `registro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_pedidos`
--
ALTER TABLE `detalles_pedidos`
  ADD CONSTRAINT `detalles_pedidos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalles_pedidos_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `menu_hamburguesas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
