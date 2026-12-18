-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-11-2026 a las 13:14:50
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
-- Base de datos: `proyectodwd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id_equipo` int(11) NOT NULL,
  `nombre_equipo` varchar(100) NOT NULL,
  `torneo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id_inscripcion` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `fecha_inscripcion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id_inscripcion`, `usuario_id`, `torneo_id`, `fecha_inscripcion`) VALUES
(3, 4, 3, '2026-11-17 20:51:10'),
(4, 5, 3, '2026-11-17 20:52:18'),
(5, 3, 3, '2026-11-18 23:34:09'),
(6, 6, 3, '2026-11-19 00:26:55'),
(11, 7, 7, '2026-11-19 10:09:28'),
(12, 6, 7, '2026-11-19 10:12:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partidos`
--

CREATE TABLE `partidos` (
  `id_partido` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `equipo_local` varchar(100) DEFAULT NULL,
  `equipo_visitante` varchar(100) DEFAULT NULL,
  `fecha_partido` date DEFAULT NULL,
  `hora_partido` time DEFAULT NULL,
  `resultado_local` int(11) DEFAULT 0,
  `resultado_visitante` int(11) DEFAULT 0,
  `estado` varchar(50) DEFAULT 'pendiente',
  `link_sala` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `partidos`
--

INSERT INTO `partidos` (`id_partido`, `torneo_id`, `equipo_local`, `equipo_visitante`, `fecha_partido`, `hora_partido`, `resultado_local`, `resultado_visitante`, `estado`, `link_sala`) VALUES
(6, 7, 'Jugador1', 'Jugador2', '2026-11-19', '10:08:00', 2, 0, 'finalizado', 'https://www.haxball.com/play?c=xuEAkBuGMqQ'),
(7, 7, 'jugador1', 'jugador2', '2026-11-19', '04:00:00', 0, 0, 'pendiente', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `torneos`
--

CREATE TABLE `torneos` (
  `id_torneo` int(11) NOT NULL,
  `nombre_torneo` varchar(100) NOT NULL,
  `deporte` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `costo_inscripcion` decimal(10,2) DEFAULT NULL,
  `cupo_maximo` int(11) DEFAULT NULL,
  `organizador_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `torneos`
--

INSERT INTO `torneos` (`id_torneo`, `nombre_torneo`, `deporte`, `descripcion`, `ubicacion`, `fecha_inicio`, `fecha_fin`, `costo_inscripcion`, `cupo_maximo`, `organizador_id`) VALUES
(3, 'haxball', 'haxball', 'haxball', 'la clase', '2026-11-17', '2026-11-17', 2.00, 5, 5),
(7, 'Prueba', 'Haxball', 'Gana o perde', 'Haxball', '2026-11-19', '2026-11-19', 5.00, 2, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `gmail` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `gmail`, `contrasena`, `fecha_registro`) VALUES
(1, 'caballedo', 'abc@gmail.com', '$2y$10$zYejQLAtjxvQgANlBQeaGOKchHJV5Ctz33ta2dUBzOcIyYlPxr4iK', '2026-10-13 19:32:35'),
(2, 'alejoju', 'hola@gmail.com', '$2y$10$tEoOz6hnp8Fv/0a.sZlcO.DLAsW/PS48nIwsCHtryEsqI2F9Qikom', '2026-10-13 20:40:59'),
(3, 'alejoja', 'holaquease@gmail.com', '$2y$10$TKgJ3NAVHNiIEwCdk/QF4OidD2AXUhBrsEpcAbVoF2Wa1ZX3YtAvu', '2026-11-17 18:04:35'),
(4, 'nachito', 'jeje321@gmail.com', '$2y$10$bSUv6pvCGfAjMCzfs5cH8e2B.mTrpytA3si7BowZcQP3NX3VZov6C', '2026-11-17 20:39:53'),
(5, 'baltatoken123', 'baltazarlopez403@gmai.com', '$2y$10$LAHw.UJF/6OAaNakpAqITeX0crf74VAZvT/oe9YYZWq66BYuoRQZm', '2026-11-17 20:49:05'),
(6, 'jugador2', 'jugador2@gmail.com', '$2y$10$CZypTICasoyIjs21tOetqOfKgIg1W65D0PUSi9rNK74KSf6NPPMle', '2026-11-19 00:26:36'),
(7, 'jugador1', 'jugador1@gmail.com', '$2y$10$nf.T7W5iO6V.LTlE88QgBudXdYIw.3i.Bx5McMx/Z4TQsY5K2z6ky', '2026-11-19 09:55:07');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id_equipo`),
  ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id_inscripcion`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `partidos`
--
ALTER TABLE `partidos`
  ADD PRIMARY KEY (`id_partido`),
  ADD KEY `torneo_id` (`torneo_id`);

--
-- Indices de la tabla `torneos`
--
ALTER TABLE `torneos`
  ADD PRIMARY KEY (`id_torneo`),
  ADD KEY `organizador_id` (`organizador_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `gmail` (`gmail`);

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
  MODIFY `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `partidos`
--
ALTER TABLE `partidos`
  MODIFY `id_partido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `torneos`
--
ALTER TABLE `torneos`
  MODIFY `id_torneo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
