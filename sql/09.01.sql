-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Servidor: db5001360852.hosting-data.io
-- Tiempo de generación: 09-01-2021 a las 09:44:59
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
-- Estructura de tabla para la tabla `contratoPropietario`
--

CREATE TABLE `contratoPropietario` (
  `id` int(255) NOT NULL,
  `vigente` tinyint(1) NOT NULL,
  `frenov` date NOT NULL,
  `vivienda_id` int(6) NOT NULL,
  `propietario_id` int(6) NOT NULL,
  `finicio` date NOT NULL,
  `ffin` date NOT NULL,
  `periodo` varchar(255) NOT NULL,
  `importe` varchar(255) NOT NULL,
  `clausulaInc` text NOT NULL,
  `clausulaExc` text NOT NULL,
  `plantilla` varchar(255) NOT NULL,
  `autofactura` tinyint(1) NOT NULL,
  `firma` tinyint(1) NOT NULL,
  `firma_id` varchar(255) NOT NULL,
  `documento` varchar(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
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
  `activo` tinyint(1) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `tercero`
--

INSERT INTO `tercero` (`id`, `nombre`, `apellido1`, `apellido2`, `direccion`, `email`, `iban`, `formaPago`, `nif`, `telefono`, `creador_id`, `rol_id`, `activo`, `cts`) VALUES
(2, 'Maria', 'Sanchez', 'Lopez', '', 'maria@morriña.com', '', '', '', '622782891', 0, 0, 0, '0000-00-00 00:00:00.000000'),
(4, 'David', 'Guerrero', '', '', 'david@morriña.com', '', '', '28811323M', '650926309', 1, 1, 0, '0000-00-00 00:00:00.000000'),
(32, 'Benito', '', '', '', 'beni4041@gmail.com', '', 'efectivo', '28778763J', '954942339', 1, 1, 0, '2020-12-28 06:36:34.018925'),
(33, 'Benito', 'Propietario', '', 'Lopez azme 1', 'info@voluta.es', '', 'efectivo', 'B90073560', '955217958', 1, 2, 0, '2020-12-28 06:52:57.901185'),
(34, 'Bosco', 'Amaro', '', '', 'boscoamaro@voluta.es', '', 'efectivo', '28778763J', '604999999', 15, 1, 0, '2020-12-28 07:09:02.513351'),
(35, 'maria', 'diaz', 'garron', 'Barriada Federico Garcia Lorca Blq 5, 2ºC', 'mdgarron@gmail.com', '', 'efectivo', '30254529f', '687212752', 1, 2, 0, '2020-12-29 09:47:53.662732'),
(36, 'David', 'Guerrero ', 'Piñero', 'Ctra. de Carmona, 59, Sevilla, España', 'david@puertasevillainmobiliaria.es', 'BANKIA- ES41 2038 5849 5860 0066 2182', 'efectivo', '28795221A', '655940259', 1, 2, 0, '2020-12-29 10:06:55.052434'),
(38, 'Rocío Sánchez García', '', '', 'maria barbara tirado rubio 9, 41807, espartinas', 'manuel@grupomip.com', 'ES0720385849576000679236', 'domiciliacion', '77802142L', '654340382', 15, 2, 1, '2020-12-30 15:05:34.532113'),
(39, 'FRANCISCO MANUEL', '', '', 'Avda Ramon Carande,6 7oA, , Sevilla', 'francisco.guerrero@heineken.es', 'ES7201820405640201617743', 'domiciliacion', '44026724D', '600996109', 15, 2, 1, '2020-12-30 15:05:34.582334'),
(40, 'ESPERANZA HERNÁNDEZ MERINO', '', '', 'Avda Ramon Carande,6 7oA, , Sevilla', 'espehdez73@gmail.com', 'ES4620385849526000990925', 'domiciliacion', '44351296M', '600998548', 15, 2, 1, '2020-12-30 15:05:34.636566'),
(41, 'DAVID GUERRERO PIÑERO', '', '', 'carretera carmona 59, , Sevilla', 'david@puertasevillainmobiliaria.es', 'ES4120385849586000662182', 'domiciliacion', '28795221A', '655940259', 15, 2, 1, '2020-12-30 15:05:34.653949'),
(42, 'MORRIÑA REAL ESTATE', '', '', 'carretera carmona 59, 41018, Sevilla', 'morrinarealestate@gmail.com', 'ES3900495327772816338050', 'domiciliacion', 'B90482696', '655940259', 15, 2, 1, '2020-12-30 15:05:34.674837'),
(43, 'MANUEL FERNANDEZ CARRASCO (LOLO)', '', '', 'C/ CLNA. Caulina,48, , jerez de la frontera', 'FRUTERIAMERCA80@HOTMAIL.COM', 'ES8701822108200208571635', 'domiciliacion', '31718096S', '647092441', 15, 2, 1, '2020-12-30 15:05:34.688198'),
(44, 'CENTRO DENTAL ARCOS DE LA FRONTERA', '', '', 'C/ Muñoz Vazquez,18, 11630, Arcos de la frontera', 'salvagurrea@hotmail.com', 'ES4501824135420208587236', 'domiciliacion', 'B11922150', '629236235', 15, 2, 1, '2020-12-30 15:05:34.708271'),
(45, 'BELÉN REYES PIÑEIRO', '', '', 'avenida de berdon 26, 36600, villa garcia de arousa Pontevedra', 'jose.maria@pazodagolpelleira.com', 'ES5320385849536000995503', 'domiciliacion', '35483311S', '639023787', 15, 2, 1, '2020-12-30 15:05:34.750273'),
(46, 'CARMEN DOCOBO PÉREZ', '', '', 'carretera carmona 59, , Sevilla', 'cdocobo@gmail.com', 'ES4120385849586000662182', 'domiciliacion', '44812035P', '655881129', 15, 2, 1, '2020-12-30 15:05:34.802837'),
(47, 'JOSÉ MARÍA REMIREZ DE ESPARZA LINDNER (CHEMA)', '', '', 'avenida de berdon 26, , Sevilla', 'jose.maria@pazodagolpelleira.com', 'ES1221001785410200298492', 'domiciliacion', '44081557X', '619007907', 15, 2, 1, '2020-12-30 15:05:34.832847'),
(48, 'FERNANDO DOCOBO PÉREZ', '', '', 'C/ Inmaculada de lleida 26, 41940, tomares', 'fdocobop@yahoo.es', 'ES8202370337309169027398', 'domiciliacion', '44812036D', '655407371', 15, 2, 1, '2020-12-30 15:05:34.873032'),
(49, 'JAVIER ANTONIO GUERRERO CHAUVIN', '', '', 'C/ Fernando villalón 1 5b, , Sevilla', 'chauvin1421@gmail.com', 'ES9021003948150200005718', 'domiciliacion', '52264098W', '615489596', 15, 2, 1, '2020-12-30 15:05:34.914419'),
(50, 'Benito Barrios 2', 'Barrios', '', 'Casa de Campo, Madrid, España', 'prueba@email.com', '', 'efectivo', '28811322G', '699999999', 15, 2, 0, '2021-01-09 07:57:17.850369');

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
  `activo` tinyint(1) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `email`, `pass`, `tercero_id`, `creador_id`, `rol_id`, `activo`, `cts`) VALUES
(1, 'maria@morriña.com', '$2y$15$s5W0mTEPD1nI5Q5PAE5p/.O3l99jTwFHhheTEqDMRTsoK/DhvWyeO', 0, 0, 1, 0, '2020-12-22 04:42:50.000000'),
(15, 'beni4041@gmail.com', '$2y$15$s5W0mTEPD1nI5Q5PAE5p/.O3l99jTwFHhheTEqDMRTsoK/DhvWyeO', 32, 1, 1, 0, '2020-12-28 06:36:34.048734'),
(16, 'info@voluta.es', '$2y$15$InORdJ76KR8D/k6.EphHCO4/XWrKMt2IOtAv06xy1jDH6KWYwwBAG', 33, 1, 2, 0, '2020-12-28 06:52:57.919867'),
(17, 'boscoamaro@voluta.es', '$2y$15$Ixvf6HMTGeZhc7ERes6qvOhJ8aQPdZnCXbU6MIgGO1dXhhTBTOLkW', 34, 15, 1, 0, '2020-12-28 07:09:02.536128'),
(18, 'mdgarron@gmail.com', '$2y$15$JBcq00d6yVrkucfOH4xfDeyyYXuqqCdc1ZEMv7iwBnYwmJsXTVRV.', 35, 1, 2, 0, '2020-12-29 09:47:53.669185'),
(19, 'david@puertasevillainmobiliaria.es', 'PROV', 36, 1, 2, 0, '2020-12-29 10:06:55.057045'),
(20, 'prueba@email.com', 'PROV', 50, 15, 2, 0, '2021-01-09 07:57:17.855069');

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
  `suministro` varchar(255) NOT NULL,
  `creador_id` int(255) NOT NULL,
  `cts` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `vivienda`
--

INSERT INTO `vivienda` (`id`, `direccion`, `propietario_id`, `superficie`, `bagno`, `dormitorio`, `suministro`, `creador_id`, `cts`) VALUES
(1, 'Virgen de Setefilla 47', 35, '75', '1', '3', 'propietario', 1, '0000-00-00 00:00:00.000000'),
(2, 'Calle López Azme, Sevilla, España', 33, '75', '1', '2', 'propietario', 1, '2020-12-29 06:55:12.620154'),
(3, 'Plaza de España 5, Sevilla', 35, '75', '1', '2', 'propietario', 15, '2020-12-29 09:54:15.078843'),
(4, 'C/ JILGUERO Nº 24 - BAJO A', 38, '70', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.015480'),
(5, 'C/ MIRLO Nº 3 - BAJO DRCH', 39, '42', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.051431'),
(6, 'C/ GAVIOTA Nº 21 - 1º IZQ', 39, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.056162'),
(7, 'C/ GOLONDRINA Nº 1 - 2º IZQ', 45, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.067110'),
(8, 'C/ GAVILÁN Nº5 1º DERECHA', 40, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.070563'),
(9, 'C/ ALONDRA Nº51 1º', 40, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.074336'),
(10, 'C/ RETICULO 8 BAJO', 48, '56', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.076412'),
(11, 'C/ CANDELAS 16 - 2º', 39, '54', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.079306'),
(12, 'C/ CANDELÓN 6 bajo', 45, '50', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.098421'),
(13, 'C/ CRATER 6 2DRCH.', 39, '56', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.107446'),
(14, 'C/ ABEDUL 8 BAJO IZQ.', 39, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.114995'),
(15, 'C/ VASCO DE GAMA 49 1º', 38, '40', '1', '1', 'propietario', 15, '2020-12-30 15:15:30.117930'),
(16, 'C/ VASCO DE GAMA 49 BAJO', 38, '40', '1', '1', 'propietario', 15, '2020-12-30 15:15:30.120027'),
(17, 'C/ CANDELARIO 3 1º', 44, '52', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.123587'),
(18, 'C/ GOLONDRINA Nº 1 1º D', 40, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.126289'),
(19, 'C/ GAVIOTA 15 1DRCH.', 40, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.128197'),
(20, 'C/ PERDIZ 3 BAJO', 44, '42', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.156853'),
(21, 'C/ GAVILAN 11 3ºDRCH.', 44, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.161337'),
(22, 'C/ CRATER 4 3DRCH.', 44, '56', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.165017'),
(23, 'C/ CANDELABRO 8 3ºIZQ.', 44, '54', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.194815'),
(24, 'C/ CANDELARIO 7 1º CENTRO', 47, '54', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.212976'),
(25, 'C/ ENCINA 2 2ºDRCH.', 47, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.231563'),
(26, 'C/ NAVIO ARGOS 7 bajo izq.', 49, '54', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.234602'),
(27, 'C/ GAVIOTA 19 1D', 43, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.264853'),
(28, 'C/ JILGUERO 28 1 IZQ.', 43, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.268858'),
(29, 'C/ Maria Barbra Tirado Rubio,7 Espartinas', 41, '', '1', '', 'propietario', 15, '2020-12-30 15:15:30.271889'),
(30, 'C/ Vencejo,3 Bajo', 41, '42', '1', '1', 'propietario', 15, '2020-12-30 15:15:30.303400'),
(31, 'C/ Codorniz,12 2º Izq', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.323266'),
(32, 'C/Gavilan,3 1ªD', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.326064'),
(33, 'C/ Virgen de la candelaria, 20 Bajo DRCH.', 41, '50', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.328349'),
(34, 'C/Almendro,3 Bajo D', 41, '40', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.331570'),
(35, 'C/Crater,1 1ºIzq', 41, '56', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.334296'),
(36, 'C/Cedro,7 2ºIqz', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.337148'),
(37, 'C/Pino,10 Bajo D', 41, '42', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.374793'),
(38, 'C/ Pino,10 Bajo I', 46, '42', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.386730'),
(39, 'C/ Pino,2,3 Izq.', 41, '48', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.435692'),
(40, 'C/ carlos Martel 47 bajo', 46, '45', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.439096'),
(41, 'C/ carlos Martel, 47 1º', 46, '45', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.474801'),
(42, 'C/ carlos Martel, 47 2º', 46, '45', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.488773'),
(43, 'C/ Cedro,10 2ºIzq', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.492199'),
(44, 'C/ Jilgero 20 2 Izq', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.527030'),
(45, 'C/ COSTA Y LLOBERA 20B BAJO', 41, '70', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.544004'),
(46, 'C/ COSTA Y LLOBERA 20B 1º A', 41, '70', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.546903'),
(47, 'C/ COSTA Y LLOBERA 20B 1º B', 41, '70', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.564103'),
(48, 'C/ Sauce,3 3º', 41, '48', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.567653'),
(49, 'C/ Cedro, 5 1ºizq.', 41, '48', '1', '2', 'propietario', 15, '2020-12-30 15:15:30.570935'),
(50, 'C/ PEGASO 9 BAJO', 42, '54', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.573923'),
(51, 'C/ ABEDUL 9 2ºIZQ.', 42, '48', '1', '3', 'propietario', 15, '2020-12-30 15:15:30.575711'),
(52, 'C/ Enramadilla,1 Esc3 2ºD Sevilla + 1 Plaza garaje', 41, '180', '2', '4', 'propietario', 15, '2020-12-30 15:15:30.578889'),
(53, 'C/ Enramadilla,1 (1 Plaza garaje)', 41, '', '', '', 'propietario', 15, '2020-12-30 15:15:30.581810'),
(54, 'C/ perdiz 18 1 izq.', 42, '48', '', '', 'propietario', 15, '2020-12-30 15:15:30.583775'),
(55, 'Calle López Azme, 1, Sevilla, España', 41, '75', '1', '4', 'propietario', 15, '2020-12-30 15:39:52.555442');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `acceso`
--
ALTER TABLE `acceso`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `contratoPropietario`
--
ALTER TABLE `contratoPropietario`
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
-- AUTO_INCREMENT de la tabla `contratoPropietario`
--
ALTER TABLE `contratoPropietario`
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
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `vivienda`
--
ALTER TABLE `vivienda`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
