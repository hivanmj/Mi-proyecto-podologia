-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 19-09-2025 a las 12:32:35
-- Versión del servidor: 10.6.22-MariaDB-cll-lve
-- Versión de PHP: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hector_db_podologia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `disponibilidades`
--

CREATE TABLE `disponibilidades` (
  `id` int(11) NOT NULL,
  `podologo_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `hora` time NOT NULL,
  `disponible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `disponibilidades`
--

INSERT INTO `disponibilidades` (`id`, `podologo_id`, `fecha`, `hora_inicio`, `hora_fin`, `hora`, `disponible`) VALUES
(1, 2, '2025-08-04', '09:00:00', '09:59:00', '00:00:00', 0),
(2, 2, '2025-08-04', '11:00:00', '11:59:00', '00:00:00', 0),
(3, 2, '2025-08-04', '14:00:00', '14:59:00', '00:00:00', 0),
(4, 2, '2025-08-03', '15:00:00', '15:59:00', '00:00:00', 0),
(5, 2, '2025-08-03', '16:00:00', '16:59:00', '00:00:00', 0),
(6, 2, '2025-08-03', '17:00:00', '17:59:00', '00:00:00', 0),
(7, 2, '2025-08-03', '18:00:00', '18:59:00', '00:00:00', 0),
(8, 2, '2025-08-04', '10:00:00', '10:59:00', '00:00:00', 0),
(9, 2, '2025-08-04', '12:00:00', '12:59:00', '00:00:00', 0),
(10, 2, '2025-08-05', '17:00:00', '17:59:00', '00:00:00', 0),
(11, 2, '2025-08-05', '09:00:00', '09:59:00', '00:00:00', 0),
(12, 2, '2025-08-05', '10:00:00', '10:59:00', '00:00:00', 0),
(13, 2, '2025-08-05', '12:00:00', '12:59:00', '00:00:00', 0),
(14, 2, '2025-08-06', '09:00:00', '09:59:00', '00:00:00', 0),
(15, 2, '2025-08-06', '10:00:00', '10:59:00', '00:00:00', 0),
(16, 2, '2025-08-06', '11:00:00', '11:59:00', '00:00:00', 0),
(17, 2, '2025-08-06', '12:00:00', '12:59:00', '00:00:00', 0),
(18, 2, '2025-08-07', '09:00:00', '09:59:00', '00:00:00', 0),
(20, 2, '2025-08-11', '09:00:00', '09:59:00', '00:00:00', 0),
(21, 2, '2025-08-11', '10:00:00', '10:59:00', '00:00:00', 0),
(22, 2, '2025-08-11', '11:00:00', '11:59:00', '00:00:00', 0),
(23, 2, '2025-08-12', '09:00:00', '09:59:00', '00:00:00', 0),
(24, 2, '2025-08-12', '10:00:00', '10:59:00', '00:00:00', 0),
(25, 2, '2025-08-12', '14:00:00', '14:59:00', '00:00:00', 0),
(26, 2, '2025-08-12', '16:00:00', '16:59:00', '00:00:00', 0),
(27, 2, '2025-08-13', '10:00:00', '10:59:00', '00:00:00', 0),
(28, 2, '2025-08-12', '18:00:00', '18:59:00', '00:00:00', 0),
(29, 2, '2025-08-12', '20:00:00', '20:59:00', '00:00:00', 0),
(30, 2, '2025-08-12', '22:00:00', '22:58:00', '00:00:00', 0),
(31, 2, '2025-08-13', '08:00:00', '08:59:00', '00:00:00', 0),
(32, 2, '2025-08-13', '09:00:00', '09:59:00', '00:00:00', 0),
(33, 2, '2025-08-13', '11:00:00', '11:59:00', '00:00:00', 0),
(34, 2, '2025-08-13', '12:00:00', '12:59:00', '00:00:00', 0),
(35, 2, '2025-08-13', '13:00:00', '13:59:00', '00:00:00', 0),
(36, 2, '2025-08-13', '16:00:00', '16:59:00', '00:00:00', 0),
(38, 2, '2025-08-13', '17:00:00', '17:59:00', '00:00:00', 0),
(39, 2, '2025-08-13', '18:00:00', '18:59:00', '00:00:00', 0),
(40, 2, '2025-08-13', '19:00:00', '19:59:00', '00:00:00', 0),
(41, 2, '2025-09-08', '09:00:00', '09:59:00', '00:00:00', 0),
(44, 2, '2025-09-15', '09:00:00', '09:59:00', '00:00:00', 0),
(45, 2, '2025-09-15', '12:00:00', '12:59:00', '00:00:00', 0),
(46, 2, '2025-09-20', '19:00:00', '19:59:00', '00:00:00', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluaciones`
--

CREATE TABLE `evaluaciones` (
  `id` int(11) NOT NULL,
  `reserva_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `puntaje` tinyint(4) NOT NULL CHECK (`puntaje` between 1 and 5),
  `comentario` text DEFAULT NULL,
  `fecha_evaluacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evaluaciones`
--

INSERT INTO `evaluaciones` (`id`, `reserva_id`, `paciente_id`, `puntaje`, `comentario`, `fecha_evaluacion`) VALUES
(3, 1, 3, 5, 'Muy buena atención', '2025-08-03 16:59:17'),
(4, 2, 3, 5, 'Excelente atención', '2025-08-03 18:53:12'),
(5, 4, 3, 4, 'Buen servicio', '2025-08-03 18:53:23'),
(6, 5, 3, 3, 'Buen servicio', '2025-08-03 18:53:33'),
(7, 7, 3, 5, 'Excelente servicio', '2025-08-03 18:53:45'),
(8, 3, 4, 5, 'Excelente', '2025-08-03 22:24:16'),
(9, 11, 4, 5, '', '2025-08-04 21:44:00'),
(10, 12, 3, 5, 'Muy buen servicio', '2025-08-06 21:38:29'),
(11, 17, 3, 5, '', '2025-08-06 21:59:33'),
(12, 14, 3, 5, '', '2025-08-06 21:59:41'),
(13, 19, 4, 5, 'Buena atencion', '2025-08-11 21:17:12'),
(14, 30, 3, 5, '', '2025-09-07 18:50:19'),
(15, 32, 3, 5, '', '2025-09-07 18:50:30'),
(16, 33, 3, 5, '', '2025-09-07 18:50:38'),
(17, 34, 3, 5, '', '2025-09-07 18:50:45'),
(18, 26, 4, 5, 'Muy buena atención', '2025-09-13 18:29:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes_podologia`
--

CREATE TABLE `imagenes_podologia` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `podologo_id` int(11) DEFAULT NULL,
  `reserva_id` int(11) DEFAULT NULL,
  `ruta_imagen` varchar(255) NOT NULL,
  `comentario` text DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `archivo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `imagenes_podologia`
--

INSERT INTO `imagenes_podologia` (`id`, `paciente_id`, `podologo_id`, `reserva_id`, `ruta_imagen`, `comentario`, `fecha_subida`, `archivo`) VALUES
(1, 4, 2, 43, '1758262199_images.jpg', '', '2025-09-19 06:09:59', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informes_podologia`
--

CREATE TABLE `informes_podologia` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `podologo_id` int(11) DEFAULT NULL,
  `reserva_id` int(11) DEFAULT NULL,
  `ruta_pdf` varchar(255) NOT NULL,
  `fecha_generado` timestamp NOT NULL DEFAULT current_timestamp(),
  `archivo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `informes_podologia`
--

INSERT INTO `informes_podologia` (`id`, `paciente_id`, `podologo_id`, `reserva_id`, `ruta_pdf`, `fecha_generado`, `archivo`) VALUES
(1, 4, 2, 43, '1758262241_CERTIFICADO DE ATENCIÓN.pdf', '2025-09-19 06:10:41', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `cantidad_actual` int(11) NOT NULL DEFAULT 0,
  `unidad_medida` varchar(20) DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `ultima_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `nombre`, `descripcion`, `marca`, `cantidad_actual`, `unidad_medida`, `precio_unitario`, `fecha_ingreso`, `fecha_vencimiento`, `ultima_actualizacion`) VALUES
(1, 'Gasa', 'Gasa Quirúrgica', '3M', 60, 'unidad', 50.00, '2025-08-05', '2026-08-05', '2025-09-19 06:11:44'),
(2, 'Lija fina', 'Lija para Dremel', '3M', 130, 'unidad', 40.00, '2025-08-07', '2026-08-07', '2025-09-19 06:11:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `logs_accesos`
--

CREATE TABLE `logs_accesos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `fecha_ingreso` datetime NOT NULL DEFAULT current_timestamp(),
  `ip` varchar(50) DEFAULT NULL,
  `navegador` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `logs_accesos`
--

INSERT INTO `logs_accesos` (`id`, `usuario_id`, `fecha_ingreso`, `ip`, `navegador`) VALUES
(1, 2, '2025-08-22 15:06:59', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(2, 3, '2025-08-22 15:07:09', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(3, 1, '2025-08-22 15:07:20', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(4, 3, '2025-08-22 15:08:15', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(5, 1, '2025-08-26 09:28:10', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(6, 2, '2025-08-26 09:29:05', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(7, 3, '2025-08-26 09:32:25', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(8, 4, '2025-08-26 09:34:41', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(9, 1, '2025-08-30 14:58:46', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(10, 1, '2025-08-30 14:58:47', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(11, 2, '2025-08-30 14:59:18', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(12, 3, '2025-08-30 15:01:22', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(13, 2, '2025-08-30 15:02:26', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(14, 4, '2025-08-30 15:03:45', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(15, 2, '2025-08-30 15:04:23', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(16, 2, '2025-08-30 15:06:17', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(17, 4, '2025-08-30 15:07:00', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(18, 2, '2025-08-30 15:13:40', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(19, 2, '2025-08-30 16:02:05', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(20, 3, '2025-09-03 08:38:17', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(21, 2, '2025-09-03 08:40:23', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(22, 2, '2025-09-07 14:49:46', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(23, 2, '2025-09-07 18:24:48', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(24, 4, '2025-09-07 18:33:47', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(25, 2, '2025-09-07 18:34:28', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(26, 3, '2025-09-07 18:36:00', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(27, 3, '2025-09-07 19:47:50', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(28, 3, '2025-09-07 19:52:03', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(29, 2, '2025-09-07 19:54:21', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(30, 4, '2025-09-07 19:55:11', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(31, 4, '2025-09-07 20:15:06', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(32, 4, '2025-09-07 20:16:20', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(33, 2, '2025-09-07 20:23:14', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(34, 3, '2025-09-07 20:28:22', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(35, 1, '2025-09-07 20:32:22', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(36, 2, '2025-09-07 20:33:41', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(37, 3, '2025-09-07 20:44:36', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(38, 2, '2025-09-07 20:45:04', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(39, 4, '2025-09-07 20:48:16', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(40, 3, '2025-09-07 20:48:42', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(41, 2, '2025-09-07 20:49:23', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(42, 4, '2025-09-07 20:59:13', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(43, 2, '2025-09-07 21:03:35', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(44, 3, '2025-09-07 21:15:57', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(45, 2, '2025-09-07 21:17:02', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(46, 4, '2025-09-07 21:23:22', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(47, 1, '2025-09-07 21:23:58', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(48, 1, '2025-09-07 23:12:59', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(49, 2, '2025-09-07 23:13:52', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(50, 2, '2025-09-12 11:36:31', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36'),
(51, 4, '2025-09-13 17:55:02', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(52, 2, '2025-09-13 17:58:20', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(53, 4, '2025-09-13 18:03:31', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(54, 2, '2025-09-13 18:16:41', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(55, 3, '2025-09-13 18:22:40', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(56, 2, '2025-09-13 18:23:06', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(57, 4, '2025-09-13 18:26:28', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(58, 2, '2025-09-13 18:26:49', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(59, 4, '2025-09-13 18:28:31', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(60, 2, '2025-09-13 18:30:29', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(61, 2, '2025-09-14 11:47:57', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(62, 3, '2025-09-14 11:48:22', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(63, 3, '2025-09-14 13:45:11', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(64, 2, '2025-09-14 13:46:02', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(65, 3, '2025-09-15 12:21:22', '200.10.184.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(66, 1, '2025-09-19 03:00:51', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(67, 2, '2025-09-19 03:01:50', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(68, 4, '2025-09-19 03:04:17', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(69, 2, '2025-09-19 03:06:59', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(70, 4, '2025-09-19 03:08:21', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(71, 2, '2025-09-19 03:09:05', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(72, 4, '2025-09-19 03:13:10', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36'),
(73, 2, '2025-09-19 03:14:06', '190.163.70.4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `reserva_id` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` enum('efectivo','transferencia','webpay','otro') NOT NULL,
  `estado_pago` enum('pendiente','pagado','anulado') DEFAULT 'pendiente',
  `fecha_pago` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `reserva_id`, `monto`, `metodo_pago`, `estado_pago`, `fecha_pago`) VALUES
(1, 1, 25000.00, 'efectivo', 'pagado', '2025-08-03 17:32:45'),
(2, 4, 20000.00, 'transferencia', 'pagado', '2025-08-03 17:33:16'),
(3, 5, 25000.00, 'efectivo', 'pagado', '2025-08-03 18:47:06'),
(4, 6, 20000.00, 'efectivo', 'pagado', '2025-08-04 21:36:02'),
(5, 3, 20000.00, 'transferencia', 'pagado', '2025-08-04 22:53:04'),
(6, 8, 25000.00, 'efectivo', 'pagado', '2025-08-04 22:55:02'),
(7, 9, 20000.00, 'efectivo', 'pagado', '2025-08-04 22:55:14'),
(8, 11, 15000.00, 'efectivo', 'pagado', '2025-08-04 23:32:09'),
(9, 7, 30000.00, 'efectivo', 'pagado', '2025-08-06 21:58:40'),
(10, 12, 25000.00, 'efectivo', 'pagado', '2025-08-06 21:58:50'),
(11, 2, 15000.00, 'efectivo', 'pagado', '2025-08-06 21:58:53'),
(12, 16, 20000.00, 'efectivo', 'pagado', '2025-08-06 22:06:14'),
(13, 14, 25000.00, 'efectivo', 'pagado', '2025-08-06 22:10:35'),
(14, 17, 30000.00, 'transferencia', 'pagado', '2025-08-06 22:19:41'),
(15, 10, 20000.00, 'efectivo', 'pagado', '2025-08-11 21:17:39'),
(16, 21, 20000.00, 'transferencia', 'pagado', '2025-08-11 21:41:39'),
(17, 20, 30000.00, 'webpay', 'pagado', '2025-08-11 21:42:53'),
(18, 19, 25000.00, 'transferencia', 'pagado', '2025-08-11 21:42:57'),
(19, 18, 30000.00, 'webpay', 'pagado', '2025-08-11 21:42:59'),
(20, 24, 25000.00, 'efectivo', 'pagado', '2025-08-11 23:34:54'),
(21, 13, 20000.00, 'transferencia', 'pagado', '2025-08-11 23:35:42'),
(22, 15, 25000.00, 'efectivo', 'pagado', '2025-08-11 23:35:52'),
(23, 23, 25000.00, 'transferencia', 'pagado', '2025-08-11 23:36:05'),
(24, 22, 15000.00, 'efectivo', 'pagado', '2025-08-11 23:37:56'),
(25, 25, 22000.00, 'efectivo', 'pagado', '2025-08-12 20:52:29'),
(26, 27, 15000.00, 'efectivo', 'pagado', '2025-08-19 14:49:21'),
(27, 28, 20000.00, 'webpay', 'pagado', '2025-08-30 15:01:44'),
(28, 30, 15000.00, 'webpay', 'pagado', '2025-08-30 15:01:59'),
(29, 31, 25000.00, 'transferencia', 'pagado', '2025-08-30 15:04:01'),
(30, 26, 35000.00, 'webpay', 'pagado', '2025-08-30 15:11:27'),
(31, 32, 25000.00, 'efectivo', 'pagado', '2025-09-07 18:36:20'),
(32, 33, 15000.00, 'transferencia', 'pagado', '2025-09-07 18:50:59'),
(33, 36, 15000.00, 'webpay', 'pagado', '2025-09-07 20:00:38'),
(34, 29, 20000.00, 'efectivo', 'pagado', '2025-09-13 18:12:33'),
(35, 38, 20000.00, 'efectivo', 'pagado', '2025-09-19 03:06:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_usados`
--

CREATE TABLE `productos_usados` (
  `id` int(11) NOT NULL,
  `reserva_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad_usada` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos_usados`
--

INSERT INTO `productos_usados` (`id`, `reserva_id`, `producto_id`, `cantidad_usada`) VALUES
(1, 19, 1, 3),
(2, 19, 2, 1),
(3, 19, 1, 3),
(4, 19, 2, 1),
(5, 20, 1, 2),
(6, 20, 2, 2),
(7, 21, 1, 3),
(8, 21, 2, 1),
(9, 22, 1, 5),
(10, 22, 2, 1),
(11, 25, 1, 2),
(12, 25, 2, 1),
(13, 27, 1, 2),
(14, 27, 2, 1),
(15, 28, 1, 2),
(16, 28, 2, 1),
(17, 31, 1, 2),
(18, 31, 2, 1),
(19, 26, 1, 3),
(20, 26, 2, 1),
(21, 32, 1, 1),
(22, 32, 2, 1),
(23, 34, 1, 1),
(24, 34, 2, 1),
(25, 37, 1, 1),
(26, 37, 2, 1),
(27, 38, 1, 2),
(28, 38, 2, 1),
(29, 42, 1, 5),
(30, 42, 2, 1),
(31, 43, 1, 3),
(32, 43, 2, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recomendaciones_postatencion`
--

CREATE TABLE `recomendaciones_postatencion` (
  `id` int(11) NOT NULL,
  `reserva_id` int(11) NOT NULL,
  `recomendacion` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recomendaciones_postatencion`
--

INSERT INTO `recomendaciones_postatencion` (`id`, `reserva_id`, `recomendacion`, `fecha`) VALUES
(1, 8, 'Usar calzado cómodo y adecuado.', '2025-08-03 23:40:53'),
(2, 8, 'Evitar caminar descalzo.', '2025-08-03 23:40:53'),
(3, 8, 'Aplicar crema hidratante dos veces al día.', '2025-08-03 23:40:53'),
(4, 9, 'Usar calzado cómodo y adecuado.', '2025-08-05 01:38:21'),
(5, 9, 'Mantener el área limpia y seca.', '2025-08-05 01:38:21'),
(6, 9, 'Control de seguimiento en 15 días.', '2025-08-05 01:38:21'),
(7, 9, 'Tratamiento topico', '2025-08-05 01:38:21'),
(8, 11, 'Usar calzado cómodo y adecuado.', '2025-08-05 01:40:25'),
(9, 11, 'Mantener el área limpia y seca.', '2025-08-05 01:40:25'),
(10, 11, 'Evitar caminar descalzo.', '2025-08-05 01:40:25'),
(11, 11, 'Control de seguimiento en 15 días.', '2025-08-05 01:40:25'),
(12, 12, 'Usar calzado cómodo y adecuado.', '2025-08-06 00:59:49'),
(13, 12, 'Evitar caminar descalzo.', '2025-08-06 00:59:49'),
(14, 12, 'Aplicar crema hidratante dos veces al día.', '2025-08-06 00:59:49'),
(15, 13, 'Usar calzado cómodo y adecuado.', '2025-08-06 01:49:15'),
(16, 13, 'Evitar caminar descalzo.', '2025-08-06 01:49:15'),
(17, 13, 'Aplicar crema hidratante dos veces al día.', '2025-08-06 01:49:15'),
(18, 10, 'Usar calzado cómodo y adecuado.', '2025-08-06 01:59:12'),
(19, 10, 'Mantener el área limpia y seca.', '2025-08-06 01:59:12'),
(20, 10, 'Evitar caminar descalzo.', '2025-08-06 01:59:12'),
(21, 10, 'Control de seguimiento en 15 días.', '2025-08-06 01:59:12'),
(22, 10, 'Aplicar crema hidratante dos veces al día.', '2025-08-06 01:59:12'),
(23, 15, 'Usar calzado cómodo y adecuado.', '2025-08-06 23:39:49'),
(24, 15, 'Mantener el área limpia y seca.', '2025-08-06 23:39:49'),
(25, 15, 'Evitar caminar descalzo.', '2025-08-06 23:39:49'),
(26, 15, 'Control de seguimiento en 15 días.', '2025-08-06 23:39:49'),
(27, 15, 'Aplicar crema hidratante dos veces al día.', '2025-08-06 23:39:49'),
(28, 15, 'Nueva consulta en 15 dias', '2025-08-06 23:39:49'),
(29, 14, 'Usar calzado cómodo y adecuado.', '2025-08-07 01:57:42'),
(30, 16, 'Evitar caminar descalzo.', '2025-08-07 01:57:53'),
(31, 17, 'Aplicar crema hidratante dos veces al día.', '2025-08-07 01:58:08'),
(32, 18, 'Usar calzado cómodo y adecuado.', '2025-08-10 18:52:44'),
(33, 18, 'Control de seguimiento en 15 días.', '2025-08-10 18:52:44'),
(34, 19, 'Usar calzado cómodo y adecuado.', '2025-08-10 19:40:34'),
(35, 19, 'Evitar caminar descalzo.', '2025-08-10 19:40:34'),
(36, 19, 'Control de seguimiento en 15 días.', '2025-08-10 19:40:34'),
(37, 19, 'Cuidado diario', '2025-08-10 19:40:34'),
(38, 19, 'Usar calzado cómodo y adecuado.', '2025-08-10 19:49:46'),
(39, 19, 'Evitar caminar descalzo.', '2025-08-10 19:49:46'),
(40, 19, 'Control de seguimiento en 15 días.', '2025-08-10 19:49:46'),
(41, 19, 'Cuidado diario', '2025-08-10 19:49:46'),
(42, 19, 'Usar calzado cómodo y adecuado.', '2025-08-10 19:53:19'),
(43, 19, 'Evitar caminar descalzo.', '2025-08-10 19:53:19'),
(44, 19, 'Control de seguimiento en 15 días.', '2025-08-10 19:53:19'),
(45, 19, 'Cuidado diario', '2025-08-10 19:53:19'),
(46, 20, 'Usar calzado cómodo y adecuado.', '2025-08-10 20:28:10'),
(47, 20, 'Mantener el área limpia y seca.', '2025-08-10 20:28:10'),
(48, 20, 'Evitar caminar descalzo.', '2025-08-10 20:28:10'),
(49, 20, 'Control de seguimiento en 15 días.', '2025-08-10 20:28:10'),
(50, 20, 'Aplicar crema hidratante dos veces al día.', '2025-08-10 20:28:10'),
(51, 20, 'Cuidado especial', '2025-08-10 20:28:10'),
(52, 21, 'Evitar caminar descalzo.', '2025-08-12 01:16:10'),
(53, 21, 'Aplicar crema hidratante dos veces al día.', '2025-08-12 01:16:10'),
(54, 21, 'Control cada 15 dias por dos mese', '2025-08-12 01:16:10'),
(55, 22, 'Usar calzado cómodo y adecuado.', '2025-08-12 02:52:06'),
(56, 22, 'Evitar caminar descalzo.', '2025-08-12 02:52:06'),
(57, 22, 'Aplicar crema hidratante dos veces al día.', '2025-08-12 02:52:06'),
(58, 25, 'Usar calzado cómodo y adecuado.', '2025-08-13 00:51:20'),
(59, 25, 'Mantener el área limpia y seca.', '2025-08-13 00:51:20'),
(60, 25, 'Evitar caminar descalzo.', '2025-08-13 00:51:20'),
(61, 25, 'Control de seguimiento en 15 días.', '2025-08-13 00:51:20'),
(62, 25, 'Aplicar crema hidratante dos veces al día.', '2025-08-13 00:51:20'),
(63, 27, 'Usar calzado cómodo y adecuado.', '2025-08-19 16:48:04'),
(64, 28, 'Evitar caminar descalzo.', '2025-08-19 16:48:25'),
(65, 28, 'Control de seguimiento en 15 días.', '2025-08-19 16:48:25'),
(66, 31, 'Usar calzado cómodo y adecuado.', '2025-08-30 19:00:39'),
(67, 31, 'Evitar caminar descalzo.', '2025-08-30 19:00:39'),
(68, 26, 'Usar calzado cómodo y adecuado.', '2025-08-30 19:06:39'),
(69, 26, 'Mantener el área limpia y seca.', '2025-08-30 19:06:39'),
(70, 26, 'Evitar caminar descalzo.', '2025-08-30 19:06:39'),
(71, 26, 'Control de seguimiento en 15 días.', '2025-08-30 19:06:39'),
(72, 26, 'Aplicar crema hidratante dos veces al día.', '2025-08-30 19:06:39'),
(73, 32, 'Mantener el área limpia y seca.', '2025-09-07 17:50:18'),
(74, 32, 'Control de seguimiento en 15 días.', '2025-09-07 17:50:18'),
(75, 32, 'Aplicar crema hidratante dos veces al día.', '2025-09-07 17:50:18'),
(76, 32, 'Reposo', '2025-09-07 17:50:18'),
(77, 34, 'Usar calzado cómodo y adecuado.', '2025-09-07 17:57:21'),
(78, 34, 'Mantener el área limpia y seca.', '2025-09-07 17:57:21'),
(79, 34, 'Evitar caminar descalzo.', '2025-09-07 17:57:21'),
(80, 34, 'Control de seguimiento en 15 días.', '2025-09-07 17:57:21'),
(81, 34, 'Aplicar crema hidratante dos veces al día.', '2025-09-07 17:57:21'),
(82, 34, 'Reposo durante 5 dias', '2025-09-07 17:57:21'),
(83, 33, 'Mantener el área limpia y seca.', '2025-09-07 17:58:41'),
(84, 35, 'Mantener el área limpia y seca.', '2025-09-07 18:00:14'),
(85, 36, 'Aplicar crema hidratante dos veces al día.', '2025-09-07 18:00:22'),
(86, 37, 'Mantener el área limpia y seca.', '2025-09-07 21:25:12'),
(87, 37, 'Evitar caminar descalzo.', '2025-09-07 21:25:12'),
(88, 37, 'Control de seguimiento en 15 días.', '2025-09-07 21:25:12'),
(89, 37, 'Aplicar crema hidratante dos veces al día.', '2025-09-07 21:25:12'),
(90, 37, 'Solo descanso.', '2025-09-07 21:25:12'),
(91, 38, 'Usar calzado cómodo y adecuado.', '2025-09-07 21:32:01'),
(92, 38, 'Mantener el área limpia y seca.', '2025-09-07 21:32:01'),
(93, 38, 'Evitar caminar descalzo.', '2025-09-07 21:32:01'),
(94, 38, 'Control de seguimiento en 15 días.', '2025-09-07 21:32:01'),
(95, 38, 'Aplicar crema hidratante dos veces al día.', '2025-09-07 21:32:01'),
(96, 38, 'Solo usar pomada especial', '2025-09-07 21:32:01'),
(97, 40, 'Mantener el área limpia y seca.', '2025-09-13 21:19:21'),
(98, 40, 'Control de seguimiento en 15 días.', '2025-09-13 21:19:21'),
(99, 42, 'Usar calzado cómodo y adecuado.', '2025-09-13 21:24:19'),
(100, 42, 'Mantener el área limpia y seca.', '2025-09-13 21:24:19'),
(101, 42, 'Evitar caminar descalzo.', '2025-09-13 21:24:19'),
(102, 42, 'Control de seguimiento en 15 días.', '2025-09-13 21:24:19'),
(103, 42, 'Aplicar crema hidratante dos veces al día.', '2025-09-13 21:24:19'),
(104, 43, 'Usar calzado cómodo y adecuado.', '2025-09-19 06:11:44'),
(105, 43, 'Mantener el área limpia y seca.', '2025-09-19 06:11:44'),
(106, 43, 'Evitar caminar descalzo.', '2025-09-19 06:11:44'),
(107, 43, 'Control de seguimiento en 15 días.', '2025-09-19 06:11:44'),
(108, 43, 'Aplicar crema hidratante dos veces al día.', '2025-09-19 06:11:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `disponibilidad_id` int(11) NOT NULL,
  `tratamiento` varchar(255) DEFAULT NULL,
  `mensaje_podologo` text DEFAULT NULL,
  `fecha_reserva` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(50) DEFAULT 'pendiente',
  `fecha_realizada` datetime DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `id_podologo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `paciente_id`, `disponibilidad_id`, `tratamiento`, `mensaje_podologo`, `fecha_reserva`, `estado`, `fecha_realizada`, `observaciones`, `id_podologo`) VALUES
(1, 3, 1, 'Consulta Mensual', NULL, '2025-08-03 02:52:15', 'realizada', NULL, NULL, NULL),
(2, 3, 2, 'Consulta Mensual', NULL, '2025-08-03 03:51:59', 'realizada', '2025-08-03 18:51:40', NULL, NULL),
(3, 4, 3, 'Consulta Mensual', NULL, '2025-08-03 03:54:27', 'realizada', '2025-08-03 14:20:51', NULL, NULL),
(4, 3, 4, 'Consulta de Urgencia', NULL, '2025-08-03 18:06:30', 'realizada', '2025-08-03 14:19:34', NULL, NULL),
(5, 3, 5, 'Urgente', NULL, '2025-08-03 18:12:28', 'realizada', '2025-08-03 18:34:24', NULL, NULL),
(6, 4, 6, 'Urgencia', NULL, '2025-08-03 18:14:30', 'realizada', '2025-08-03 18:51:20', NULL, NULL),
(7, 3, 7, 'consulta', NULL, '2025-08-03 22:48:29', 'realizada', '2025-08-03 18:51:29', NULL, NULL),
(8, 4, 8, 'consulta', NULL, '2025-08-03 23:38:30', 'realizada', NULL, NULL, NULL),
(9, 4, 9, 'Consulta de Urgencia', NULL, '2025-08-04 01:36:16', 'realizada', NULL, NULL, NULL),
(10, 4, 10, 'Consulta de Urgencia', NULL, '2025-08-04 02:34:51', 'realizada', NULL, NULL, NULL),
(11, 4, 11, 'Consulta de Urgencia', NULL, '2025-08-05 01:13:40', 'realizada', NULL, NULL, NULL),
(12, 3, 12, 'Consulta de Urgencia', NULL, '2025-08-05 01:26:12', 'realizada', NULL, NULL, NULL),
(13, 4, 13, 'Consulta de Urgencia', NULL, '2025-08-05 01:36:39', 'realizada', NULL, NULL, NULL),
(14, 3, 17, 'Consulta de Urgencia', NULL, '2025-08-06 02:05:18', 'realizada', NULL, NULL, NULL),
(15, 4, 15, 'Consulta Mensual', NULL, '2025-08-06 02:06:05', 'realizada', NULL, NULL, NULL),
(16, 3, 14, 'Consulta de Urgencia', NULL, '2025-08-07 01:31:29', 'realizada', NULL, NULL, NULL),
(17, 3, 16, 'Consulta de Urgencia', NULL, '2025-08-07 01:37:44', 'realizada', NULL, NULL, NULL),
(18, 3, 18, 'Consulta Mensual', NULL, '2025-08-07 02:01:32', 'realizada', NULL, NULL, NULL),
(19, 4, 20, 'Consulta de Urgencia', NULL, '2025-08-10 19:39:40', 'realizada', NULL, NULL, NULL),
(20, 4, 21, 'consulta', NULL, '2025-08-10 20:26:54', 'realizada', NULL, NULL, NULL),
(21, 3, 22, 'Consulta Mensual', NULL, '2025-08-10 20:30:15', 'realizada', NULL, NULL, NULL),
(22, 3, 23, 'Consulta de Urgencia', NULL, '2025-08-11 00:23:42', 'realizada', NULL, NULL, NULL),
(23, 4, 24, 'Consulta Mensual', NULL, '2025-08-11 00:25:47', 'realizada', NULL, NULL, NULL),
(24, 4, 25, 'Consulta Mensual', NULL, '2025-08-11 00:28:19', 'realizada', NULL, NULL, NULL),
(25, 3, 26, 'Consulta Mensual', NULL, '2025-08-11 01:25:55', 'realizada', NULL, NULL, NULL),
(26, 4, 27, 'Consulta de Urgencia', NULL, '2025-08-12 01:17:58', 'realizada', NULL, NULL, NULL),
(27, 3, 28, 'consulta', NULL, '2025-08-12 20:55:35', 'realizada', NULL, NULL, NULL),
(28, 3, 29, 'Consulta Mensual', NULL, '2025-08-12 21:55:35', 'realizada', NULL, NULL, NULL),
(29, 4, 30, 'Consulta de Urgencia', NULL, '2025-08-12 21:58:59', 'realizada', NULL, NULL, NULL),
(30, 3, 31, 'Consulta de Urgencia', NULL, '2025-08-12 22:02:02', 'realizada', NULL, NULL, NULL),
(31, 4, 32, 'Consulta de Urgencia', NULL, '2025-08-12 22:04:10', 'realizada', NULL, NULL, NULL),
(32, 3, 33, 'Consulta Mensual', NULL, '2025-08-12 22:07:10', 'realizada', NULL, NULL, NULL),
(33, 3, 35, 'Consulta Mensual', NULL, '2025-08-12 22:07:48', 'realizada', NULL, NULL, NULL),
(34, 3, 34, 'Consulta de Urgencia', NULL, '2025-08-12 22:09:52', 'realizada', NULL, NULL, NULL),
(35, 3, 36, 'Consulta de Urgencia', NULL, '2025-08-12 22:22:15', 'realizada', NULL, NULL, NULL),
(36, 4, 38, 'Consulta Mensual', NULL, '2025-08-12 23:14:24', 'realizada', NULL, NULL, NULL),
(37, 3, 39, 'Consulta de Urgencia', NULL, '2025-08-12 23:28:34', 'realizada', NULL, NULL, NULL),
(38, 4, 40, 'Consulta Mensual', NULL, '2025-08-12 23:56:14', 'realizada', '2025-09-07 18:32:01', NULL, NULL),
(39, 4, 41, 'Consulta de Urgencia', NULL, '2025-09-07 23:19:13', 'cancelada', NULL, NULL, NULL),
(40, 3, 41, 'Consulta de Urgencia', NULL, '2025-09-07 23:44:47', 'realizada', '2025-09-13 18:19:21', NULL, NULL),
(41, 4, 44, 'Consulta de Urgencia', NULL, '2025-09-13 21:06:39', 'cancelada', NULL, NULL, NULL),
(42, 3, 44, 'Consulta Mensual', NULL, '2025-09-13 21:22:46', 'realizada', '2025-09-13 18:24:19', NULL, NULL),
(43, 4, 45, 'Consulta Mensual', NULL, '2025-09-13 21:26:34', 'realizada', '2025-09-19 03:11:44', NULL, NULL),
(44, 4, 46, 'Consulta de Urgencia', NULL, '2025-09-19 06:13:23', 'pendiente', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `rut` varchar(12) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `tipo_usuario` enum('paciente','podologo','admin') NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `rut`, `nombre`, `apellido`, `direccion`, `telefono`, `email`, `password`, `tipo_usuario`, `fecha_registro`) VALUES
(1, '12345678-9', 'Admin', 'Principal', 'Flor del Cobre 5345, Villa La Florida', '123456789', 'admin@podologia.com', '$2y$10$nmRAxxiw.oK/f90PJ9aqX.AyCCVUWgAyyF5PDOsc3k85DSMy9W19y', 'admin', '2025-08-03 02:17:28'),
(2, '9.898.285-K', 'Marisol', 'Valladares Zunino', 'Flor del Cobre 5345, Villa La Florida', '942413395', 'marisol.valladares.podologa@gmail.com', '$2y$10$9MS.qiO7mP7G7iNOFAHc1uG4EwX8rInmPtvSzZ4zJAu1/m/WXRRGe', 'podologo', '2025-08-03 02:21:09'),
(3, '9.451.502-5', 'Héctor ', 'Martinez Juica', 'Flor del Cobre 5345, Villa La Florida', '974958250', 'himartinezj@gmail.com', '$2y$10$fVzyXhoe7kyahYlmaXoXWutQWuGMHWoM2AlswO63H.OR8ZVg1ITVy', 'paciente', '2025-08-03 02:21:43'),
(4, '22.855.359-K', 'Gonzalo', 'Martinez Valladares', 'Flor del Cobre 5345, Villa La Florida', '949647444', 'gonzalo.alfonso.martinez.v@gmail.com', '$2y$10$oTSnlwtaXOzVQd1j9ptPf.Rm8a0rj0FUvrjrnKkdKr8DgvhO7i9sm', 'paciente', '2025-08-03 03:54:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `disponibilidades`
--
ALTER TABLE `disponibilidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `podologo_id` (`podologo_id`);

--
-- Indices de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reserva_id` (`reserva_id`),
  ADD KEY `paciente_id` (`paciente_id`);

--
-- Indices de la tabla `imagenes_podologia`
--
ALTER TABLE `imagenes_podologia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `podologo_id` (`podologo_id`);

--
-- Indices de la tabla `informes_podologia`
--
ALTER TABLE `informes_podologia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `podologo_id` (`podologo_id`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `logs_accesos`
--
ALTER TABLE `logs_accesos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reserva_id` (`reserva_id`);

--
-- Indices de la tabla `productos_usados`
--
ALTER TABLE `productos_usados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reserva_id` (`reserva_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `recomendaciones_postatencion`
--
ALTER TABLE `recomendaciones_postatencion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reserva_id` (`reserva_id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `disponibilidad_id` (`disponibilidad_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rut` (`rut`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `disponibilidades`
--
ALTER TABLE `disponibilidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `imagenes_podologia`
--
ALTER TABLE `imagenes_podologia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `informes_podologia`
--
ALTER TABLE `informes_podologia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `logs_accesos`
--
ALTER TABLE `logs_accesos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `productos_usados`
--
ALTER TABLE `productos_usados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `recomendaciones_postatencion`
--
ALTER TABLE `recomendaciones_postatencion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `disponibilidades`
--
ALTER TABLE `disponibilidades`
  ADD CONSTRAINT `disponibilidades_ibfk_1` FOREIGN KEY (`podologo_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD CONSTRAINT `evaluaciones_ibfk_1` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluaciones_ibfk_2` FOREIGN KEY (`paciente_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `imagenes_podologia`
--
ALTER TABLE `imagenes_podologia`
  ADD CONSTRAINT `imagenes_podologia_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `imagenes_podologia_ibfk_2` FOREIGN KEY (`podologo_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `informes_podologia`
--
ALTER TABLE `informes_podologia`
  ADD CONSTRAINT `informes_podologia_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `informes_podologia_ibfk_2` FOREIGN KEY (`podologo_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `logs_accesos`
--
ALTER TABLE `logs_accesos`
  ADD CONSTRAINT `logs_accesos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_ibfk_1` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos_usados`
--
ALTER TABLE `productos_usados`
  ADD CONSTRAINT `productos_usados_ibfk_1` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`),
  ADD CONSTRAINT `productos_usados_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `inventario` (`id`);

--
-- Filtros para la tabla `recomendaciones_postatencion`
--
ALTER TABLE `recomendaciones_postatencion`
  ADD CONSTRAINT `recomendaciones_postatencion_ibfk_1` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`disponibilidad_id`) REFERENCES `disponibilidades` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
