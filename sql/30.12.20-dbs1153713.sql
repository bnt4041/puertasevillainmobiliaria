-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Servidor: db5001360852.hosting-data.io
-- Tiempo de generación: 30-12-2020 a las 05:17:31
-- Versión del servidor: 5.7.30-log
-- Versión de PHP: 7.0.33-0+deb9u10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dbs1153713`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `acceso`
--

CREATE TABLE `acceso` (
  `id` int(255) NOT NULL,
  `usuario_id` int(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id` int(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id`, `nombre`, `cts`) VALUES
(1, 'administrador', '0000-00-00 00:00:00.000000'),
(2, 'propietario', '0000-00-00 00:00:00.000000'),
(3, 'inquilino', '0000-00-00 00:00:00.000000');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tercero`
--

CREATE TABLE `tercero` (
  `id` int(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellido1` varchar(255) NOT NULL,
  `apellido2` varchar(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `iban` varchar(255) NOT NULL,
  `formaPago` varchar(255) NOT NULL,
  `nif` varchar(255) NOT NULL,
  `telefono` varchar(255) NOT NULL,
  `creador_id` int(255) NOT NULL,
  `rol_id` int(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `tercero`
--

INSERT INTO `tercero` (`id`, `nombre`, `apellido1`, `apellido2`, `direccion`, `email`, `iban`, `formaPago`, `nif`, `telefono`, `creador_id`, `rol_id`, `cts`) VALUES
(2, 'Maria', 'Sanchez', 'Lopez', '', 'maria@morriña.com', '', '', '', '622782891', 0, 0, '0000-00-00 00:00:00.000000'),
(4, 'David', 'Guerrero', '', '', 'david@morriña.com', '', '', '28811323M', '650926309', 1, 1, '0000-00-00 00:00:00.000000'),
(32, 'Benito', '', '', '', 'beni4041@gmail.com', '', 'efectivo', '28778763J', '954942339', 1, 1, '2020-12-28 06:36:34.018925'),
(33, 'Benito', 'Propietario', '', 'Lopez azme 1', 'info@voluta.es', '', 'efectivo', 'B90073560', '955217958', 1, 2, '2020-12-28 06:52:57.901185'),
(34, 'Bosco', 'Amaro', '', '', 'boscoamaro@voluta.es', '', 'efectivo', '28778763J', '604999999', 15, 1, '2020-12-28 07:09:02.513351'),
(35, 'maria', 'diaz', 'garron', 'Barriada Federico Garcia Lorca Blq 5, 2ºC', 'mdgarron@gmail.com', '', 'efectivo', '30254529f', '687212752', 1, 2, '2020-12-29 09:47:53.662732'),
(36, 'David', 'Guerrero ', 'Piñero', 'Ctra. de Carmona, 59, Sevilla, España', 'david@puertasevillainmobiliaria.es', 'BANKIA- ES41 2038 5849 5860 0066 2182', 'efectivo', '28795221A', '655940259', 1, 2, '2020-12-29 10:06:55.052434');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `tercero_id` int(255) NOT NULL,
  `creador_id` int(255) NOT NULL,
  `rol_id` int(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `email`, `pass`, `tercero_id`, `creador_id`, `rol_id`, `cts`) VALUES
(1, 'maria@morriña.com', '$2y$15$s5W0mTEPD1nI5Q5PAE5p/.O3l99jTwFHhheTEqDMRTsoK/DhvWyeO', 0, 0, 1, '2020-12-22 04:42:50.000000'),
(15, 'beni4041@gmail.com', '$2y$15$s5W0mTEPD1nI5Q5PAE5p/.O3l99jTwFHhheTEqDMRTsoK/DhvWyeO', 32, 1, 1, '2020-12-28 06:36:34.048734'),
(16, 'info@voluta.es', '$2y$15$InORdJ76KR8D/k6.EphHCO4/XWrKMt2IOtAv06xy1jDH6KWYwwBAG', 33, 1, 2, '2020-12-28 06:52:57.919867'),
(17, 'boscoamaro@voluta.es', '$2y$15$Ixvf6HMTGeZhc7ERes6qvOhJ8aQPdZnCXbU6MIgGO1dXhhTBTOLkW', 34, 15, 1, '2020-12-28 07:09:02.536128'),
(18, 'mdgarron@gmail.com', '$2y$15$JBcq00d6yVrkucfOH4xfDeyyYXuqqCdc1ZEMv7iwBnYwmJsXTVRV.', 35, 1, 2, '2020-12-29 09:47:53.669185'),
(19, 'david@puertasevillainmobiliaria.es', 'PROV', 36, 1, 2, '2020-12-29 10:06:55.057045');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vivienda`
--

CREATE TABLE `vivienda` (
  `id` int(255) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `propietario_id` int(255) NOT NULL,
  `superficie` varchar(255) NOT NULL,
  `bagno` varchar(255) NOT NULL,
  `dormitorio` varchar(255) NOT NULL,
  `suministro` varchar(6) NOT NULL,
  `creador_id` int(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `vivienda`
--

INSERT INTO `vivienda` (`id`, `direccion`, `propietario_id`, `superficie`, `bagno`, `dormitorio`, `suministro`, `creador_id`, `cts`) VALUES
(1, 'Virgen de Setefilla 47', 0, '75', '1', '3', 'propie', 1, '0000-00-00 00:00:00.000000'),
(2, 'Calle López Azme, Sevilla, España', 33, '75', '1', '2', 'propie', 1, '2020-12-29 06:55:12.620154'),
(3, 'Plaza de España 5, Sevilla', 35, '75', '1', '2', 'propie', 15, '2020-12-29 09:54:15.078843');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acceso`
--
ALTER TABLE `acceso`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tercero`
--
ALTER TABLE `tercero`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `vivienda`
--
ALTER TABLE `vivienda`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `acceso`
--
ALTER TABLE `acceso`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tercero`
--
ALTER TABLE `tercero`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `vivienda`
--
ALTER TABLE `vivienda`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
