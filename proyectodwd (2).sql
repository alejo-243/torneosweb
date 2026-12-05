-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-12-2026 a las 04:46:20
-- Versión del servidor: 5.6.21
-- Versión de PHP: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `proyectodwd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE IF NOT EXISTS `equipos` (
`id_equipo` int(11) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `torneo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE IF NOT EXISTS `inscripciones` (
`id_inscripcion` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `fecha_inscripcion` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado_pago` varchar(20) NOT NULL DEFAULT 'pendiente',
  `mercado_pago_id` varchar(100) DEFAULT NULL,
  `fecha_pago` datetime DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id_inscripcion`, `usuario_id`, `torneo_id`, `fecha_inscripcion`, `estado_pago`, `mercado_pago_id`, `fecha_pago`) VALUES
(3, 7, 2, '2026-12-03 20:57:29', 'pendiente', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partidos`
--

CREATE TABLE IF NOT EXISTS `partidos` (
`id_partido` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `equipo_local` varchar(100) DEFAULT NULL,
  `equipo_visitante` varchar(100) DEFAULT NULL,
  `fecha_partido` date DEFAULT NULL,
  `hora_partido` time DEFAULT NULL,
  `resultado_local` int(11) DEFAULT '0',
  `resultado_visitante` int(11) DEFAULT '0'
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `partidos`
--

INSERT INTO `partidos` (`id_partido`, `torneo_id`, `equipo_local`, `equipo_visitante`, `fecha_partido`, `hora_partido`, `resultado_local`, `resultado_visitante`) VALUES
(1, 2, 'Juan', 'Leo', '2026-11-24', '18:03:00', 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `torneos`
--

CREATE TABLE IF NOT EXISTS `torneos` (
`id_torneo` int(11) NOT NULL,
  `nombre_torneo` varchar(100) NOT NULL,
  `deporte` varchar(50) NOT NULL,
  `descripcion` text,
  `ubicacion` varchar(100) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `costo_inscripcion` decimal(10,2) DEFAULT NULL,
  `cupo_maximo` int(11) DEFAULT NULL,
  `organizador_id` int(11) DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `torneos`
--

INSERT INTO `torneos` (`id_torneo`, `nombre_torneo`, `deporte`, `descripcion`, `ubicacion`, `fecha_inicio`, `fecha_fin`, `costo_inscripcion`, `cupo_maximo`, `organizador_id`) VALUES
(1, 'HAXBALL', 'HAXBALL', 'hax', 'LAS', '2026-12-11', '2026-12-11', '10.00', 2, 4),
(2, 'HAXBALL', 'HAXBALL', 'a', 'LAS', '2026-11-24', '2026-11-24', '3.00', 2, 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE IF NOT EXISTS `usuarios` (
`id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `gmail` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_registro` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `gmail`, `contrasena`, `fecha_registro`) VALUES
(1, 'caballedo', 'abc@gmail.com', '$2y$10$zYejQLAtjxvQgANlBQeaGOKchHJV5Ctz33ta2dUBzOcIyYlPxr4iK', '2026-10-13 19:32:35'),
(2, 'alejoju', 'hola@gmail.com', '$2y$10$tEoOz6hnp8Fv/0a.sZlcO.DLAsW/PS48nIwsCHtryEsqI2F9Qikom', '2026-10-13 20:40:59'),
(3, 'alejoja', 'holaquease@gmail.com', '$2y$10$TKgJ3NAVHNiIEwCdk/QF4OidD2AXUhBrsEpcAbVoF2Wa1ZX3YtAvu', '2026-11-17 18:04:35'),
(4, 'nacho', 'ignaciolovisa@gmail.com', '$2y$10$8lTTdxG4L98fCZ07QGF2X.dal4KJ4jA1waVPHhS5yydEW1LYfacPO', '2026-11-17 18:23:06'),
(5, 'Ignacio', 'jaja123@gmail.com', '$2y$10$Z1OBIkQsOHMoPFEx6E4VSe34McnVlhCr6SBAdPkEN3RzVa//BBLRa', '2026-11-17 20:26:57'),
(6, 'Juan', 'jajaja123@gmail.com', '$2y$10$nTTwnss/jkk6.ASNl8iseuB82dMLBc2RtBpFaMmPuk1Ak7hJZe676', '2026-11-17 20:27:51'),
(7, 'nacho', 'jajeji@gmail.com', '$2y$10$9.YdiXqTQZIOXtHeoH0U9Oz2WUHsuhGvaamuegTYP/1XkgHSXcF5e', '2026-12-03 18:11:17');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
 ADD PRIMARY KEY (`id_equipo`), ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
 ADD PRIMARY KEY (`id_inscripcion`), ADD KEY `usuario_id` (`usuario_id`), ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `partidos`
--
ALTER TABLE `partidos`
 ADD PRIMARY KEY (`id_partido`), ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `torneos`
--
ALTER TABLE `torneos`
 ADD PRIMARY KEY (`id_torneo`), ADD KEY `organizador_id` (`organizador_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
 ADD PRIMARY KEY (`id_usuario`), ADD UNIQUE KEY `gmail` (`gmail`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
MODIFY `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT de la tabla `partidos`
--
ALTER TABLE `partidos`
MODIFY `id_partido` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `torneos`
--
ALTER TABLE `torneos`
MODIFY `id_torneo` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `equipos`
--
ALTER TABLE `equipos`
ADD CONSTRAINT `equipos_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id_torneo`);

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`),
ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id_torneo`);

--
-- Filtros para la tabla `partidos`
--
ALTER TABLE `partidos`
ADD CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id_torneo`);

--
-- Filtros para la tabla `torneos`
--
ALTER TABLE `torneos`
ADD CONSTRAINT `torneos_ibfk_1` FOREIGN KEY (`organizador_id`) REFERENCES `usuarios` (`id_usuario`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
