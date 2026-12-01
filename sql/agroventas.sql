-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 00:48:55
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
-- Base de datos: `agroventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Semillas'),
(2, 'Fertilizantes'),
(3, 'Herramientas'),
(4, 'Agroquímicos'),
(5, 'Riego');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ciudad` varchar(60) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `ciudad`, `telefono`, `email`, `direccion`) VALUES
(1, 'Cooperativa Santa Rosa', 'Guayaquil', NULL, NULL, NULL),
(2, 'Asociación Nuevo Amanecer', 'Yaguachi', NULL, NULL, NULL),
(3, 'Finca El Paraíso', 'Babahoyo', NULL, NULL, NULL),
(4, 'Finca La Esperanza', 'Yaguachi', NULL, NULL, NULL),
(5, 'Juan Pérez', 'Naranjito', NULL, NULL, NULL),
(6, 'Agrícola Los Ríos', 'Babahoyo', NULL, NULL, NULL),
(7, 'Hacienda El Porvenir', 'Milagro', NULL, NULL, NULL),
(8, 'Luis Torres', 'Naranjito', NULL, NULL, NULL),
(9, 'Rosa Alvarado', 'Milagro', NULL, NULL, NULL),
(10, 'Carlos Mendoza', 'El Triunfo', NULL, NULL, NULL),
(11, 'Agropecuaria San José', 'Durán', NULL, NULL, NULL),
(12, 'María Vera', 'Daule', NULL, NULL, NULL),
(13, 'kenya bernabe', 'Guayaquil', '0991764890', 'kdomenica.1428@gmail.com', 'Horizontes del guerrero mz 2109'),
(14, 'MARTHA MARTINEZ', 'guayaquil', '0927261718', 'martha@gmail.com', 'floresta'),
(15, 'PABLO MEDINA', 'guayaquil', '0917283928', 'pablomedina@gmail.com', 'floresta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` int(11) NOT NULL,
  `proveedor_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `proveedor_id`, `producto_id`, `cantidad`, `costo_unitario`, `total`, `fecha`) VALUES
(1, 5, 26, 9, 102.78, 925.02, '2026-05-02'),
(2, 3, 14, 20, 31.62, 632.40, '2026-05-02'),
(3, 4, 20, 45, 11.90, 535.50, '2026-05-02'),
(4, 4, 19, 55, 13.24, 728.20, '2026-05-02'),
(5, 3, 13, 50, 6.39, 319.50, '2026-05-02'),
(6, 2, 11, 135, 24.29, 3279.15, '2026-05-02'),
(7, 3, 15, 30, 8.86, 265.80, '2026-05-02'),
(8, 1, 4, 70, 4.42, 309.40, '2026-05-02'),
(9, 5, 27, 12, 68.63, 823.56, '2026-05-02'),
(10, 5, 24, 25, 24.16, 604.00, '2026-05-03'),
(11, 3, 17, 55, 3.54, 194.70, '2026-05-03'),
(12, 4, 21, 45, 15.26, 686.70, '2026-05-03'),
(13, 5, 23, 22, 24.15, 531.30, '2026-05-03'),
(14, 1, 5, 65, 5.26, 341.90, '2026-05-03'),
(15, 1, 3, 100, 6.84, 684.00, '2026-05-03'),
(16, 2, 10, 105, 17.70, 1858.50, '2026-05-03'),
(17, 3, 16, 30, 6.93, 207.90, '2026-05-03'),
(18, 2, 9, 95, 9.56, 908.20, '2026-05-04'),
(19, 5, 25, 40, 6.33, 253.20, '2026-05-04'),
(20, 3, 18, 35, 7.78, 272.30, '2026-05-04'),
(21, 2, 8, 90, 27.72, 2494.80, '2026-05-04'),
(22, 2, 12, 100, 9.35, 935.00, '2026-05-04'),
(23, 4, 22, 40, 12.88, 515.20, '2026-05-04'),
(24, 1, 2, 65, 30.76, 1999.40, '2026-05-04'),
(25, 1, 1, 60, 8.60, 516.00, '2026-05-04'),
(26, 1, 6, 40, 7.14, 285.60, '2026-05-04'),
(27, 2, 7, 135, 23.37, 3154.95, '2026-05-04'),
(28, 2, 8, 90, 26.08, 2347.20, '2026-05-22'),
(29, 3, 13, 25, 6.22, 155.50, '2026-05-22'),
(30, 1, 3, 50, 7.24, 362.00, '2026-05-25'),
(31, 5, 25, 14, 6.44, 90.16, '2026-05-26'),
(32, 5, 25, 13, 6.18, 80.34, '2026-05-30'),
(33, 5, 23, 12, 25.33, 303.96, '2026-06-06'),
(34, 4, 22, 20, 12.74, 254.80, '2026-06-09'),
(35, 3, 16, 15, 6.84, 102.60, '2026-06-09'),
(36, 1, 2, 22, 32.09, 705.98, '2026-06-15'),
(37, 2, 11, 135, 24.33, 3284.55, '2026-06-16'),
(38, 2, 7, 135, 22.64, 3056.40, '2026-06-18'),
(39, 3, 17, 28, 3.64, 101.92, '2026-06-23'),
(40, 5, 25, 13, 6.31, 82.03, '2026-06-26'),
(41, 5, 24, 25, 23.63, 590.75, '2026-06-26'),
(42, 3, 15, 30, 9.19, 275.70, '2026-06-28'),
(43, 3, 18, 35, 7.99, 279.65, '2026-06-30'),
(44, 4, 19, 18, 13.33, 239.94, '2026-07-01'),
(45, 1, 3, 50, 6.83, 341.50, '2026-07-01'),
(46, 3, 14, 20, 31.16, 623.20, '2026-07-08'),
(47, 1, 2, 21, 32.35, 679.35, '2026-07-08'),
(48, 2, 12, 33, 8.97, 296.01, '2026-07-09'),
(49, 4, 19, 19, 12.93, 245.67, '2026-07-11'),
(50, 5, 23, 11, 24.57, 270.27, '2026-07-24'),
(51, 1, 6, 40, 7.17, 286.80, '2026-07-26'),
(52, 3, 13, 25, 6.40, 160.00, '2026-07-30'),
(53, 4, 22, 20, 12.15, 243.00, '2026-08-01'),
(54, 1, 5, 65, 5.40, 351.00, '2026-08-01'),
(55, 4, 21, 23, 14.43, 331.89, '2026-08-05'),
(56, 1, 4, 23, 4.45, 102.35, '2026-08-13'),
(57, 2, 10, 105, 18.33, 1924.65, '2026-08-15'),
(58, 3, 16, 15, 7.14, 107.10, '2026-08-28'),
(59, 2, 9, 47, 9.66, 454.02, '2026-08-31'),
(60, 2, 9, 48, 9.33, 447.84, '2026-09-06'),
(61, 1, 4, 24, 4.36, 104.64, '2026-09-11'),
(62, 2, 12, 33, 9.30, 306.90, '2026-09-13'),
(63, 1, 2, 22, 30.66, 674.52, '2026-09-13'),
(64, 1, 1, 30, 8.56, 256.80, '2026-09-14'),
(65, 5, 27, 13, 69.40, 902.20, '2026-09-14'),
(66, 3, 17, 27, 3.57, 96.39, '2026-09-15'),
(67, 1, 4, 23, 4.43, 101.89, '2026-09-17'),
(68, 1, 1, 30, 8.36, 250.80, '2026-09-18'),
(69, 5, 26, 9, 101.51, 913.59, '2026-09-22'),
(70, 4, 21, 22, 15.31, 336.82, '2026-09-24'),
(71, 2, 12, 34, 8.96, 304.64, '2026-09-29'),
(72, 4, 20, 45, 12.29, 553.05, '2026-09-30'),
(73, 4, 19, 18, 12.95, 233.10, '2026-10-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio`, `subtotal`) VALUES
(1, 1, 23, 1, 39.00, 39.00),
(2, 1, 25, 1, 9.40, 9.40),
(3, 1, 27, 3, 98.00, 294.00),
(4, 2, 23, 1, 39.00, 39.00),
(5, 2, 26, 1, 165.00, 165.00),
(6, 3, 27, 1, 98.00, 98.00),
(7, 4, 23, 1, 39.00, 39.00),
(8, 5, 26, 2, 165.00, 330.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(160) DEFAULT NULL,
  `ciudad` varchar(60) DEFAULT NULL,
  `metodo_pago` varchar(30) DEFAULT NULL,
  `estado_pago` varchar(20) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `codigo` varchar(16) DEFAULT NULL,
  `ult4` char(4) DEFAULT NULL,
  `referencia` varchar(40) DEFAULT NULL,
  `pagado_en` datetime DEFAULT NULL,
  `canal` varchar(10) NOT NULL DEFAULT 'Web',
  `subtotal` decimal(10,2) DEFAULT NULL,
  `iva` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente_id`, `nombre`, `telefono`, `email`, `direccion`, `ciudad`, `metodo_pago`, `estado_pago`, `total`, `fecha`, `codigo`, `ult4`, `referencia`, `pagado_en`, `canal`, `subtotal`, `iva`) VALUES
(1, 13, 'kenya bernabe', '0991764890', 'kdomenica.1428@gmail.com', 'HORIZONTES DEL FORTN MZ 2109 SL 22 Y CERCA DE LA COLINA DE LA FLORIDA', 'GUAYAQUIL', 'Tarjeta', 'Pagado', 342.40, '2026-11-24 15:36:08', NULL, NULL, NULL, NULL, 'Web', 342.40, 0.00),
(2, 13, 'kenya bernabe', '0991764890', 'kdomenica.1428@gmail.com', 'HORIZONTES DEL FORTN MZ 2109 SL 22 Y CERCA DE LA COLINA DE LA FLORIDA', 'GUAYAQUIL', 'Contra entrega', 'Anulado', 204.00, '2026-11-24 16:01:35', '85e29b81ea70', NULL, NULL, NULL, 'Web', 204.00, 0.00),
(3, 13, 'kenya bernabe', '0991764890', 'kdomenica.1428@gmail.com', 'Horizontes del guerrero mz 2109', 'Guayaquil', 'Contra entrega', 'Pagado', 98.00, '2026-11-24 20:01:43', 'b5c964d2a4f6', NULL, NULL, '2026-11-24 20:02:33', 'Web', 98.00, 0.00),
(4, 14, 'MARTHA MARTINEZ', '0927261718', 'martha@gmail.com', 'floresta', 'guayaquil', 'Tarjeta', 'Pagado', 44.85, '2026-11-28 21:29:20', '12e462f2aab8', '1111', NULL, '2026-11-29 03:29:20', 'Web', 39.00, 5.85),
(5, 15, 'PABLO MEDINA', '0917283928', 'pablomedina@gmail.com', 'floresta', 'guayaquil', 'Tarjeta', 'Pagado', 379.50, '2026-11-29 16:38:11', '8d1acc7d8cb4', '1111', NULL, '2026-11-29 22:38:11', 'Web', 330.00, 49.50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(120) DEFAULT NULL,
  `categoria_id` int(11) NOT NULL,
  `creado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`, `categoria_id`, `creado`) VALUES
(1, 'Semilla de maíz híbrido', 'Funda de 1 kg, alto rendimiento para clima cálido', 12.50, 150, 'semilla-de-maiz-hibrido.jpg', 1, '2026-10-20 21:16:30'),
(2, 'Semilla de arroz certificada', 'Saco de 25 kg, ciclo corto', 48.00, 90, 'semilla-de-arroz-certificada.jpg', 1, '2026-10-20 21:16:30'),
(3, 'Semilla de tomate riñón', 'Sobre de 100 g para semillero', 9.75, 120, 'semilla-de-tomate-rinon.jpg', 1, '2026-10-20 21:16:30'),
(4, 'Semilla de pepino', 'Sobre de 50 g, variedad slicer', 6.50, 100, 'semilla-de-pepino.jpg', 1, '2026-10-20 21:16:30'),
(5, 'Semilla de pimiento', 'Sobre de 50 g, fruto grande', 7.80, 80, 'semilla-de-pimiento.jpg', 1, '2026-10-20 21:16:30'),
(6, 'Semilla de sandía', 'Lata de 100 g, alta dulzura', 11.00, 70, 'semilla-de-sandia.jpg', 1, '2026-10-20 21:16:30'),
(7, 'Urea 46%', 'Saco de 50 kg, fuente de nitrógeno', 34.00, 220, 'urea-46.jpg', 2, '2026-10-20 21:16:30'),
(8, 'Fertilizante NPK 15-15-15', 'Saco de 50 kg para todo cultivo', 41.50, 180, 'fertilizante-npk-15-15-15.jpg', 2, '2026-10-20 21:16:30'),
(9, 'Abono orgánico compostado', 'Saco de 25 kg, mejora el suelo', 15.00, 159, 'abono-organico-compostado.jpg', 2, '2026-10-20 21:16:30'),
(10, 'Sulfato de amonio', 'Saco de 50 kg, aporta nitrógeno y azufre', 28.50, 130, 'sulfato-de-amonio.jpg', 2, '2026-10-20 21:16:30'),
(11, 'Muriato de potasio', 'Saco de 50 kg, aporta potasio', 39.00, 110, 'muriato-de-potasio.jpg', 2, '2026-10-20 21:16:30'),
(12, 'Fertilizante foliar completo', 'Frasco de 1 litro, aplicación foliar', 14.25, 95, 'fertilizante-foliar-completo.jpg', 2, '2026-10-20 21:16:30'),
(13, 'Machete 22 pulgadas', 'Acero templado con mango de madera', 8.50, 110, 'machete-22-pulgadas.jpg', 3, '2026-10-20 21:16:30'),
(14, 'Fumigadora de mochila 20 L', 'Bomba manual con lanza ajustable', 46.00, 45, 'fumigadora-de-mochila-20-l.jpg', 3, '2026-10-20 21:16:30'),
(15, 'Pala de punta', 'Hoja de acero, mango de 1 metro', 13.90, 60, 'pala-de-punta.jpg', 3, '2026-10-20 21:16:30'),
(16, 'Tijera de podar', 'Corte de ramas hasta 2 cm', 11.20, 75, 'tijera-de-podar.jpg', 3, '2026-10-20 21:16:30'),
(17, 'Guantes de trabajo', 'Par de guantes reforzados de cuero', 4.80, 130, 'guantes-de-trabajo.jpg', 3, '2026-10-20 21:16:30'),
(18, 'Bota de caucho', 'Par, suela antideslizante', 12.00, 85, 'bota-de-caucho.jpg', 3, '2026-10-20 21:16:30'),
(19, 'Herbicida selectivo', 'Botella de 1 litro, control de malezas', 18.90, 100, 'herbicida-selectivo.jpg', 4, '2026-10-20 21:16:30'),
(20, 'Fungicida cúprico', 'Bolsa de 1 kg, previene hongos', 16.40, 85, 'fungicida-cuprico.jpg', 4, '2026-10-20 21:16:30'),
(21, 'Insecticida piretroide', 'Frasco de 500 ml, control de plagas', 21.60, 70, 'insecticida-piretroide.jpg', 4, '2026-10-20 21:16:30'),
(22, 'Regulador de crecimiento', 'Frasco de 250 ml', 19.30, 55, 'regulador-de-crecimiento.jpg', 4, '2026-10-20 21:16:30'),
(23, 'Manguera de riego 50 m', 'Reforzada, resistente al sol', 39.00, 48, 'manguera-de-riego-50-m.jpg', 5, '2026-10-20 21:16:30'),
(24, 'Cinta de goteo 100 m', 'Rollo para riego por goteo', 32.00, 65, 'cinta-de-goteo-100-m.jpg', 5, '2026-10-20 21:16:30'),
(25, 'Aspersor de impacto', 'Cobertura de hasta 15 m', 9.40, 89, 'aspersor-de-impacto.jpg', 5, '2026-10-20 21:16:30'),
(26, 'Bomba de agua 1 HP', 'Bomba centrífuga para riego', 165.00, 16, 'bomba-de-agua-1-hp.jpg', 5, '2026-10-20 21:16:30'),
(27, 'Tanque de agua 1000 L', 'Polietileno con tapa', 98.00, 18, 'tanque-de-agua-1000-l.jpg', 5, '2026-10-20 21:16:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ciudad` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `ciudad`) VALUES
(1, 'Semillas del Pacífico S.A.', 'Guayaquil'),
(2, 'Agroinsumos del Litoral', 'Guayaquil'),
(3, 'Ferretería Agrícola Milagro', 'Milagro'),
(4, 'Distribuidora Santa Elena', 'Milagro'),
(5, 'Riegos y Plásticos del Ecuador', 'Guayaquil');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `cliente_id`, `producto_id`, `cantidad`, `total`, `fecha`) VALUES
(1, 1, 13, 6, 51.00, '2026-05-04'),
(2, 7, 24, 4, 128.00, '2026-05-04'),
(3, 6, 5, 8, 62.40, '2026-05-05'),
(4, 2, 4, 6, 39.00, '2026-05-05'),
(5, 4, 3, 13, 126.75, '2026-05-06'),
(6, 8, 2, 3, 144.00, '2026-05-06'),
(7, 2, 1, 2, 25.00, '2026-05-08'),
(8, 10, 2, 8, 384.00, '2026-05-08'),
(9, 3, 12, 27, 384.75, '2026-05-08'),
(10, 4, 11, 14, 546.00, '2026-05-08'),
(11, 5, 2, 10, 480.00, '2026-05-08'),
(12, 6, 25, 3, 28.20, '2026-05-09'),
(13, 6, 20, 3, 49.20, '2026-05-09'),
(14, 6, 7, 12, 408.00, '2026-05-09'),
(15, 2, 8, 24, 996.00, '2026-05-09'),
(16, 2, 17, 6, 28.80, '2026-05-09'),
(17, 10, 19, 3, 56.70, '2026-05-09'),
(18, 3, 4, 13, 84.50, '2026-05-09'),
(19, 4, 11, 15, 585.00, '2026-05-09'),
(20, 5, 12, 7, 99.75, '2026-05-09'),
(21, 2, 19, 9, 170.10, '2026-05-11'),
(22, 6, 4, 13, 84.50, '2026-05-14'),
(23, 1, 6, 3, 33.00, '2026-05-15'),
(24, 3, 16, 5, 56.00, '2026-05-15'),
(25, 10, 1, 6, 75.00, '2026-05-16'),
(26, 4, 21, 15, 324.00, '2026-05-16'),
(27, 7, 11, 22, 858.00, '2026-05-16'),
(28, 6, 19, 11, 207.90, '2026-05-18'),
(29, 6, 6, 14, 154.00, '2026-05-18'),
(30, 8, 5, 3, 23.40, '2026-05-18'),
(31, 9, 1, 9, 112.50, '2026-05-18'),
(32, 9, 4, 3, 19.50, '2026-05-18'),
(33, 1, 26, 1, 165.00, '2026-05-19'),
(34, 1, 7, 11, 374.00, '2026-05-20'),
(35, 4, 12, 21, 299.25, '2026-05-20'),
(36, 4, 11, 27, 1053.00, '2026-05-20'),
(37, 8, 4, 8, 52.00, '2026-05-20'),
(38, 7, 18, 2, 24.00, '2026-05-21'),
(39, 10, 9, 11, 165.00, '2026-05-22'),
(40, 3, 18, 3, 36.00, '2026-05-22'),
(41, 3, 3, 11, 107.25, '2026-05-22'),
(42, 11, 11, 15, 585.00, '2026-05-23'),
(43, 6, 9, 13, 195.00, '2026-05-23'),
(44, 1, 15, 1, 13.90, '2026-05-23'),
(45, 1, 4, 10, 65.00, '2026-05-23'),
(46, 6, 12, 16, 228.00, '2026-05-25'),
(47, 1, 5, 6, 46.80, '2026-05-25'),
(48, 3, 3, 8, 78.00, '2026-05-25'),
(49, 7, 12, 17, 242.25, '2026-05-26'),
(50, 2, 12, 7, 99.75, '2026-05-29'),
(51, 1, 11, 29, 1131.00, '2026-05-29'),
(52, 6, 11, 16, 624.00, '2026-05-30'),
(53, 3, 13, 6, 51.00, '2026-05-30'),
(54, 1, 5, 6, 46.80, '2026-06-02'),
(55, 10, 3, 10, 97.50, '2026-06-03'),
(56, 1, 4, 7, 45.50, '2026-06-03'),
(57, 2, 5, 15, 117.00, '2026-06-04'),
(58, 1, 11, 17, 663.00, '2026-06-04'),
(59, 4, 7, 22, 748.00, '2026-06-04'),
(60, 11, 9, 20, 300.00, '2026-06-06'),
(61, 2, 22, 11, 212.30, '2026-06-06'),
(62, 1, 10, 17, 484.50, '2026-06-06'),
(63, 3, 21, 12, 259.20, '2026-06-06'),
(64, 7, 8, 10, 415.00, '2026-06-06'),
(65, 7, 12, 13, 185.25, '2026-06-06'),
(66, 11, 27, 4, 392.00, '2026-06-08'),
(67, 2, 11, 28, 1092.00, '2026-06-08'),
(68, 3, 21, 6, 129.60, '2026-06-08'),
(69, 4, 8, 15, 622.50, '2026-06-08'),
(70, 8, 18, 5, 60.00, '2026-06-08'),
(71, 4, 1, 12, 150.00, '2026-06-09'),
(72, 5, 6, 15, 165.00, '2026-06-09'),
(73, 11, 23, 5, 195.00, '2026-06-10'),
(74, 7, 4, 10, 65.00, '2026-06-10'),
(75, 12, 13, 6, 51.00, '2026-06-10'),
(76, 11, 10, 13, 370.50, '2026-06-11'),
(77, 2, 9, 26, 390.00, '2026-06-11'),
(78, 5, 12, 9, 128.25, '2026-06-11'),
(79, 1, 3, 2, 19.50, '2026-06-12'),
(80, 12, 7, 25, 850.00, '2026-06-12'),
(81, 11, 27, 4, 392.00, '2026-06-13'),
(82, 6, 26, 2, 330.00, '2026-06-13'),
(83, 6, 4, 6, 39.00, '2026-06-13'),
(84, 6, 3, 4, 39.00, '2026-06-13'),
(85, 1, 9, 18, 270.00, '2026-06-13'),
(86, 6, 21, 5, 108.00, '2026-06-15'),
(87, 4, 9, 14, 210.00, '2026-06-15'),
(88, 7, 19, 15, 283.50, '2026-06-15'),
(89, 7, 12, 8, 114.00, '2026-06-17'),
(90, 1, 19, 4, 75.60, '2026-06-19'),
(91, 6, 9, 13, 195.00, '2026-06-20'),
(92, 10, 6, 8, 88.00, '2026-06-20'),
(93, 1, 14, 2, 92.00, '2026-06-20'),
(94, 4, 22, 7, 135.10, '2026-06-20'),
(95, 9, 20, 13, 213.20, '2026-06-22'),
(96, 6, 26, 1, 165.00, '2026-06-23'),
(97, 1, 21, 10, 216.00, '2026-06-23'),
(98, 12, 10, 24, 684.00, '2026-06-23'),
(99, 1, 4, 14, 91.00, '2026-06-24'),
(100, 5, 2, 9, 432.00, '2026-06-24'),
(101, 12, 4, 10, 65.00, '2026-06-24'),
(102, 6, 11, 14, 546.00, '2026-06-25'),
(103, 1, 11, 29, 1131.00, '2026-06-25'),
(104, 1, 4, 6, 39.00, '2026-06-26'),
(105, 4, 3, 11, 107.25, '2026-06-26'),
(106, 1, 17, 5, 24.00, '2026-06-27'),
(107, 1, 3, 14, 136.50, '2026-06-27'),
(108, 7, 5, 10, 78.00, '2026-06-27'),
(109, 9, 12, 29, 413.25, '2026-06-27'),
(110, 1, 19, 7, 132.30, '2026-06-30'),
(111, 4, 5, 15, 117.00, '2026-06-30'),
(112, 6, 10, 28, 798.00, '2026-07-01'),
(113, 2, 3, 6, 58.50, '2026-07-01'),
(114, 6, 15, 3, 41.70, '2026-07-02'),
(115, 6, 4, 5, 32.50, '2026-07-02'),
(116, 7, 20, 4, 65.60, '2026-07-02'),
(117, 11, 5, 13, 101.40, '2026-07-03'),
(118, 4, 7, 12, 408.00, '2026-07-03'),
(119, 11, 7, 22, 748.00, '2026-07-04'),
(120, 2, 3, 15, 146.25, '2026-07-04'),
(121, 7, 22, 5, 96.50, '2026-07-04'),
(122, 7, 7, 20, 680.00, '2026-07-04'),
(123, 10, 4, 15, 97.50, '2026-07-06'),
(124, 6, 12, 16, 228.00, '2026-07-09'),
(125, 1, 22, 7, 135.10, '2026-07-09'),
(126, 4, 11, 21, 819.00, '2026-07-09'),
(127, 2, 3, 15, 146.25, '2026-07-10'),
(128, 1, 18, 6, 72.00, '2026-07-10'),
(129, 1, 15, 5, 69.50, '2026-07-10'),
(130, 7, 12, 25, 356.25, '2026-07-10'),
(131, 5, 4, 10, 65.00, '2026-07-10'),
(132, 2, 13, 3, 25.50, '2026-07-11'),
(133, 7, 26, 1, 165.00, '2026-07-11'),
(134, 7, 19, 6, 113.40, '2026-07-11'),
(135, 11, 4, 8, 52.00, '2026-07-14'),
(136, 10, 14, 5, 230.00, '2026-07-14'),
(137, 11, 22, 7, 135.10, '2026-07-15'),
(138, 4, 11, 23, 897.00, '2026-07-17'),
(139, 6, 4, 14, 91.00, '2026-07-18'),
(140, 2, 21, 13, 280.80, '2026-07-18'),
(141, 3, 19, 9, 170.10, '2026-07-18'),
(142, 1, 8, 28, 1162.00, '2026-07-20'),
(143, 1, 3, 9, 87.75, '2026-07-20'),
(144, 9, 22, 4, 77.20, '2026-07-20'),
(145, 1, 15, 1, 13.90, '2026-07-21'),
(146, 7, 12, 9, 128.25, '2026-07-21'),
(147, 10, 27, 4, 392.00, '2026-07-22'),
(148, 7, 3, 7, 68.25, '2026-07-22'),
(149, 4, 23, 3, 117.00, '2026-07-23'),
(150, 2, 8, 6, 249.00, '2026-07-25'),
(151, 1, 24, 2, 64.00, '2026-07-25'),
(152, 4, 22, 11, 212.30, '2026-07-25'),
(153, 8, 2, 6, 288.00, '2026-07-28'),
(154, 1, 19, 13, 245.70, '2026-07-29'),
(155, 4, 8, 7, 290.50, '2026-07-29'),
(156, 11, 12, 23, 327.75, '2026-07-30'),
(157, 11, 7, 7, 238.00, '2026-07-30'),
(158, 6, 22, 13, 250.90, '2026-07-30'),
(159, 1, 10, 8, 228.00, '2026-07-31'),
(160, 3, 7, 29, 986.00, '2026-08-01'),
(161, 7, 14, 4, 184.00, '2026-08-01'),
(162, 8, 14, 5, 230.00, '2026-08-01'),
(163, 9, 24, 6, 192.00, '2026-08-01'),
(164, 6, 7, 7, 238.00, '2026-08-03'),
(165, 6, 2, 2, 96.00, '2026-08-04'),
(166, 2, 26, 2, 330.00, '2026-08-05'),
(167, 7, 9, 19, 285.00, '2026-08-05'),
(168, 7, 8, 24, 996.00, '2026-08-05'),
(169, 7, 11, 19, 741.00, '2026-08-05'),
(170, 7, 3, 9, 87.75, '2026-08-05'),
(171, 9, 22, 11, 212.30, '2026-08-05'),
(172, 1, 4, 15, 97.50, '2026-08-06'),
(173, 1, 7, 9, 306.00, '2026-08-06'),
(174, 7, 10, 6, 171.00, '2026-08-06'),
(175, 6, 1, 10, 125.00, '2026-08-07'),
(176, 6, 10, 6, 171.00, '2026-08-08'),
(177, 10, 24, 2, 64.00, '2026-08-08'),
(178, 3, 14, 3, 138.00, '2026-08-08'),
(179, 5, 8, 21, 871.50, '2026-08-10'),
(180, 5, 10, 13, 370.50, '2026-08-10'),
(181, 6, 10, 27, 769.50, '2026-08-11'),
(182, 3, 2, 2, 96.00, '2026-08-11'),
(183, 7, 7, 9, 306.00, '2026-08-12'),
(184, 1, 15, 2, 27.80, '2026-08-13'),
(185, 4, 17, 1, 4.80, '2026-08-13'),
(186, 6, 3, 7, 68.25, '2026-08-14'),
(187, 1, 4, 2, 13.00, '2026-08-14'),
(188, 1, 1, 7, 87.50, '2026-08-15'),
(189, 5, 25, 5, 47.00, '2026-08-15'),
(190, 7, 18, 5, 60.00, '2026-08-17'),
(191, 2, 15, 4, 55.60, '2026-08-18'),
(192, 2, 6, 4, 44.00, '2026-08-18'),
(193, 4, 11, 12, 468.00, '2026-08-18'),
(194, 3, 22, 4, 77.20, '2026-08-19'),
(195, 3, 2, 13, 624.00, '2026-08-19'),
(196, 1, 10, 20, 570.00, '2026-08-20'),
(197, 7, 11, 12, 468.00, '2026-08-20'),
(198, 1, 22, 9, 173.70, '2026-08-21'),
(199, 6, 2, 15, 720.00, '2026-08-22'),
(200, 6, 7, 25, 850.00, '2026-08-22'),
(201, 2, 5, 15, 117.00, '2026-08-22'),
(202, 1, 2, 5, 240.00, '2026-08-22'),
(203, 4, 6, 10, 110.00, '2026-08-22'),
(204, 9, 22, 12, 231.60, '2026-08-25'),
(205, 1, 24, 6, 192.00, '2026-08-26'),
(206, 1, 4, 7, 45.50, '2026-08-26'),
(207, 9, 16, 3, 33.60, '2026-08-26'),
(208, 11, 22, 7, 135.10, '2026-08-27'),
(209, 2, 8, 11, 456.50, '2026-08-27'),
(210, 1, 12, 25, 356.25, '2026-08-27'),
(211, 7, 3, 6, 58.50, '2026-08-28'),
(212, 9, 17, 5, 24.00, '2026-08-28'),
(213, 2, 27, 2, 196.00, '2026-08-29'),
(214, 6, 25, 4, 37.60, '2026-08-31'),
(215, 4, 3, 10, 97.50, '2026-08-31'),
(216, 4, 10, 26, 741.00, '2026-08-31'),
(217, 3, 6, 14, 154.00, '2026-09-01'),
(218, 11, 2, 13, 624.00, '2026-09-02'),
(219, 6, 2, 6, 288.00, '2026-09-02'),
(220, 5, 14, 2, 92.00, '2026-09-02'),
(221, 6, 8, 24, 996.00, '2026-09-03'),
(222, 3, 27, 4, 392.00, '2026-09-03'),
(223, 7, 5, 15, 117.00, '2026-09-03'),
(224, 10, 2, 3, 144.00, '2026-09-04'),
(225, 10, 1, 15, 187.50, '2026-09-04'),
(226, 7, 7, 13, 442.00, '2026-09-04'),
(227, 6, 14, 2, 92.00, '2026-09-05'),
(228, 2, 10, 20, 570.00, '2026-09-05'),
(229, 5, 11, 19, 741.00, '2026-09-05'),
(230, 6, 15, 3, 41.70, '2026-09-07'),
(231, 7, 2, 11, 528.00, '2026-09-07'),
(232, 1, 5, 9, 70.20, '2026-09-10'),
(233, 5, 5, 5, 39.00, '2026-09-10'),
(234, 9, 2, 15, 720.00, '2026-09-10'),
(235, 1, 10, 12, 342.00, '2026-09-11'),
(236, 6, 11, 30, 1170.00, '2026-09-12'),
(237, 2, 13, 6, 51.00, '2026-09-12'),
(238, 2, 3, 14, 136.50, '2026-09-12'),
(239, 5, 4, 12, 78.00, '2026-09-12'),
(240, 6, 12, 22, 313.50, '2026-09-14'),
(241, 3, 24, 3, 96.00, '2026-09-14'),
(242, 1, 12, 20, 285.00, '2026-09-15'),
(243, 4, 7, 12, 408.00, '2026-09-15'),
(244, 11, 10, 5, 142.50, '2026-09-17'),
(245, 6, 10, 19, 541.50, '2026-09-17'),
(246, 10, 13, 1, 8.50, '2026-09-17'),
(247, 1, 3, 6, 58.50, '2026-09-17'),
(248, 6, 5, 5, 39.00, '2026-09-18'),
(249, 3, 5, 14, 109.20, '2026-09-18'),
(250, 7, 11, 28, 1092.00, '2026-09-18'),
(251, 10, 21, 11, 237.60, '2026-09-19'),
(252, 1, 3, 7, 68.25, '2026-09-19'),
(253, 11, 12, 21, 299.25, '2026-09-21'),
(254, 11, 11, 24, 936.00, '2026-09-21'),
(255, 12, 13, 6, 51.00, '2026-09-21'),
(256, 1, 19, 10, 189.00, '2026-09-23'),
(257, 7, 15, 5, 69.50, '2026-09-23'),
(258, 4, 9, 8, 120.00, '2026-09-24'),
(259, 8, 5, 9, 70.20, '2026-09-24'),
(260, 10, 12, 27, 384.75, '2026-09-25'),
(261, 1, 7, 13, 442.00, '2026-09-26'),
(262, 7, 12, 21, 299.25, '2026-09-26'),
(263, 9, 21, 9, 194.40, '2026-09-28'),
(264, 11, 6, 2, 22.00, '2026-09-29'),
(265, 1, 5, 3, 23.40, '2026-09-29'),
(266, 5, 20, 9, 147.60, '2026-09-29'),
(267, 2, 21, 4, 86.40, '2026-09-30'),
(268, 1, 15, 6, 83.40, '2026-09-30'),
(269, 4, 26, 1, 165.00, '2026-09-30'),
(270, 4, 15, 2, 27.80, '2026-09-30'),
(271, 3, 16, 4, 44.80, '2026-10-01'),
(272, 7, 8, 21, 871.50, '2026-10-02'),
(273, 8, 19, 4, 75.60, '2026-10-02'),
(274, 11, 26, 2, 330.00, '2026-10-03'),
(275, 11, 10, 22, 627.00, '2026-10-03'),
(276, 6, 7, 19, 646.00, '2026-10-03'),
(277, 2, 6, 4, 44.00, '2026-10-03'),
(278, 4, 7, 20, 680.00, '2026-10-03'),
(279, 1, 15, 4, 55.60, '2026-10-06'),
(280, 3, 26, 2, 330.00, '2026-10-07'),
(281, 10, 5, 11, 85.80, '2026-10-08'),
(282, 10, 21, 13, 280.80, '2026-10-09'),
(283, 4, 15, 5, 69.50, '2026-10-10'),
(284, 7, 14, 6, 276.00, '2026-10-10'),
(285, 5, 18, 3, 36.00, '2026-10-10'),
(286, 10, 25, 5, 47.00, '2026-10-12'),
(287, 1, 22, 13, 250.90, '2026-10-12'),
(288, 8, 13, 1, 8.50, '2026-10-12'),
(289, 6, 20, 14, 229.60, '2026-10-13'),
(290, 10, 16, 5, 56.00, '2026-10-13'),
(291, 7, 27, 1, 98.00, '2026-10-13'),
(292, 12, 19, 13, 245.70, '2026-10-13'),
(293, 12, 3, 15, 146.25, '2026-10-14'),
(294, 6, 1, 4, 50.00, '2026-10-15'),
(295, 10, 4, 4, 26.00, '2026-10-15'),
(296, 11, 10, 21, 598.50, '2026-10-16'),
(297, 6, 19, 14, 264.60, '2026-10-17'),
(298, 2, 10, 17, 484.50, '2026-10-17'),
(299, 1, 1, 15, 187.50, '2026-10-17'),
(300, 1, 27, 2, 196.00, '2026-10-17'),
(301, 4, 10, 17, 484.50, '2026-10-17'),
(302, 7, 18, 2, 24.00, '2026-10-17'),
(303, 6, 2, 15, 720.00, '2026-10-19'),
(304, 2, 9, 10, 150.00, '2026-10-19'),
(305, 5, 9, 10, 150.00, '2026-10-19'),
(306, 6, 10, 20, 570.00, '2026-10-24'),
(307, 1, 6, 13, 143.00, '2026-10-24'),
(308, 9, 7, 13, 442.00, '2026-10-24'),
(309, 7, 27, 6, 588.00, '2026-10-28'),
(310, 1, 18, 2, 24.00, '2026-10-30'),
(311, 13, 23, 1, 39.00, '2026-11-24'),
(312, 13, 25, 1, 9.40, '2026-11-24'),
(313, 13, 27, 3, 294.00, '2026-11-24'),
(314, 6, 9, 1, 15.00, '2026-11-24'),
(315, 13, 27, 1, 98.00, '2026-11-24'),
(316, 14, 23, 1, 39.00, '2026-11-28'),
(317, 15, 26, 2, 330.00, '2026-11-29');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proveedor_id` (`proveedor_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=318;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`),
  ADD CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
