-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-05-2025 a las 21:07:36
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `registro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiantes`
--

CREATE TABLE `estudiantes` (
  `Nombre` varchar(30) NOT NULL,
  `Apellidopaterno` varchar(30) NOT NULL,
  `Apellidomaterno` varchar(30) NOT NULL,
  `CI` int(20) NOT NULL,
  `Numerodecelular` int(8) NOT NULL,
  `Contraseña` int(30) NOT NULL,
  `fechadenacimiento` date NOT NULL,
  `direccion` varchar(30) NOT NULL,
  `RUDE` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_spanish2_ci;

--
-- Volcado de datos para la tabla `estudiantes`
--

INSERT INTO `estudiantes` (`Nombre`, `Apellidopaterno`, `Apellidomaterno`, `CI`, `Numerodecelular`, `Contraseña`, `fechadenacimiento`, `direccion`, `RUDE`) VALUES
('ngdehfd', 'ddfr', 'vfv f', 0, 0, 234, '0000-00-00', 'eyy3', 2),
('erddfd', 'sefws', 'dfsd', 1233, 34324535, 12, '2012-05-25', 'wlosiujdskl', 1233443),
('raul', 'romero', 'ugarte', 1234, 765848, 123, '0000-00-00', 'buenos aires  y aroma 1467', 2147483647),
('Carlos', 'Tapia', 'Crespo', 12345, 12345, 12345, '0000-00-00', '0', 123456),
('andres', 'hfcxjh', 'kjdwhoihnd', 1223556, 2346734, 12343, '0000-00-00', 'ed', 0),
('martha ', '', '', 12233432, 0, 0, '0000-00-00', '', 0),
('Martha', 'Quiroga ', 'Manzaneda', 13473194, 68584187, 123, '2025-05-14', 'dkoius', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`CI`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
