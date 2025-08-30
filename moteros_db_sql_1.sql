-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-08-2025 a las 11:44:38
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
-- Base de datos: `moteros_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id_evento` int(11) NOT NULL,
  `nombre_evento` varchar(100) NOT NULL,
  `ubicacion` varchar(100) NOT NULL,
  `fecha_evento` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `estado` enum('pendiente','aprobado','rechazado','finalizado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id_evento`, `nombre_evento`, `ubicacion`, `fecha_evento`, `descripcion`, `id_usuario`, `estado`) VALUES
(1, 'Ruta Nacional', 'Bogotá - Medellín', '2024-11-15', 'Evento de larga distancia para moteros experimentados', 1, 'finalizado'),
(2, 'Encuentro de Motociclistas', 'Cartagena', '2024-12-01', 'Reunión para entusiastas de las motos en la costa', 2, 'pendiente'),
(3, 'Desafío Andino', 'Cali - Pasto', '2024-10-30', 'Reto de alta montaña', 3, 'pendiente'),
(4, 'Ruta del Sol', 'Bucaramanga - Santa Marta', '2025-01-20', 'Viaje a la costa norte', 4, 'pendiente'),
(5, 'Moto Aventura Llanos', 'Villavicencio', '2024-11-25', 'Aventuras en los Llanos Orientales', 5, 'pendiente'),
(6, 'Festival de Moteros', 'Medellín', '2025-03-12', 'Festival anual de motociclistas', 6, 'pendiente'),
(7, 'Gran Rodada', 'Barranquilla', '2025-02-15', 'Rodada urbana masiva', 7, 'pendiente'),
(8, 'Reto Off-Road', 'Manizales', '2024-12-05', 'Desafío en rutas de tierra', 8, 'pendiente'),
(9, 'Ruta Caribeña', 'Cartagena - Tolu', '2025-04-01', 'Viaje costero', 9, 'pendiente'),
(10, 'Encuentro Internacional', 'Bogotá', '2025-05-10', 'Evento internacional de moteros', 10, 'pendiente'),
(11, 'Ruta Calera', 'Bogotá - Calera', '2024-10-31', 'Ida y vuelta salida a la Calera (mirador y pueblo)', 11, 'pendiente'),
(12, 'RUTA MELGAR', 'BOGOTA - MELGAR', '2025-08-30', 'Salida a rodar y desayunar a melgar, punto de encuentro CC Mercurio 7:00 AM', 3, 'aprobado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `llamadas`
--

CREATE TABLE `llamadas` (
  `id_llamada` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `duracion` time DEFAULT NULL,
  `id_usuario_1` int(11) DEFAULT NULL,
  `id_usuario_2` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motos`
--

CREATE TABLE `motos` (
  `id_moto` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `anio` int(11) DEFAULT NULL,
  `placa` varchar(20) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `motos`
--

INSERT INTO `motos` (`id_moto`, `marca`, `modelo`, `anio`, `placa`, `id_usuario`, `estado`) VALUES
(29, 'TVS', 'Hunk 160 4v', 2026, 'QLD17C', 3, 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificacionesseguridad`
--

CREATE TABLE `notificacionesseguridad` (
  `id_notificacion` int(11) NOT NULL,
  `tipo_notificacion` varchar(100) NOT NULL,
  `contenido` text NOT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','verificada','atendida','descartada') DEFAULT 'pendiente',
  `id_ruta` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `notificacionesseguridad`
--

INSERT INTO `notificacionesseguridad` (`id_notificacion`, `tipo_notificacion`, `contenido`, `ubicacion`, `fecha`, `estado`, `id_ruta`, `id_usuario`) VALUES
(1, 'Alerta climatica', 'tormenta', NULL, '2024-10-25 01:47:40', 'pendiente', 4, 1),
(2, 'trafico', 'accidente de trafico', NULL, '2024-10-23 01:47:33', 'pendiente', 3, 5),
(3, 'Lluvia', 'Lluvia en carretera', NULL, '2024-11-01 07:04:10', 'pendiente', 11, 11),
(4, 'Lluvia', 'Lluvia en carretera', NULL, '2024-11-01 07:05:16', 'pendiente', 11, 11),
(5, 'Lluvia', 'Lluvia en carretera', NULL, '2024-11-01 07:12:30', 'pendiente', 10, 11),
(6, 'Lluvia', 'lloviendo', NULL, '2024-11-01 07:12:59', 'pendiente', 11, 11),
(7, 'Lluvia', 'asdd', NULL, '2024-11-01 07:13:29', 'pendiente', 10, 11),
(8, 'Lluvia', 'asdd', NULL, '2024-11-01 07:13:53', 'pendiente', 10, 11),
(9, 'Trancon', 'Complejidad de movilidad', 'cll 19 #10-20', '2025-08-28 15:40:46', 'verificada', NULL, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `participacion`
--

CREATE TABLE `participacion` (
  `id_usuario` int(11) NOT NULL,
  `id_evento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `participacion`
--

INSERT INTO `participacion` (`id_usuario`, `id_evento`) VALUES
(1, 2),
(2, 5),
(3, 2),
(3, 4),
(3, 5),
(3, 8),
(3, 10),
(4, 5),
(5, 4),
(5, 6),
(6, 3),
(7, 2),
(8, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rutas`
--

CREATE TABLE `rutas` (
  `id_ruta` int(11) NOT NULL,
  `nombre_ruta` varchar(100) NOT NULL,
  `dificultad` enum('baja','media','alta') NOT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `puntos_interes` text DEFAULT NULL,
  `id_evento` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `estado` enum('pendiente','aprobado','rechazado','finalizado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rutas`
--

INSERT INTO `rutas` (`id_ruta`, `nombre_ruta`, `dificultad`, `ubicacion`, `puntos_interes`, `id_evento`, `id_usuario`, `estado`) VALUES
(1, 'Ruta Montañosa', 'alta', 'Antioquia', 'Mirador de las Palmas', 1, 8, 'aprobado'),
(2, 'Ruta Costera', 'media', 'Cartagena - Barranquilla', 'Playa Blanca', 2, 6, 'pendiente'),
(3, 'Ruta Panorámica', 'baja', 'Cali - Pasto', 'Alto de la Línea', 3, 5, 'pendiente'),
(4, 'Ruta del Sol', 'media', 'Bucaramanga - Santa Marta', 'Cañón del Chicamocha', 6, 4, 'pendiente'),
(5, 'Ruta Llanera', 'baja', 'Villavicencio', 'Parque de los Ocarros', 1, 3, 'pendiente'),
(6, 'Ruta Urbana', 'baja', 'Medellín', 'Avenida Las Palmas', 8, 2, 'pendiente'),
(7, 'Ruta Caribeña', 'media', 'Barranquilla', 'Malecón del Río', 7, 6, 'pendiente'),
(8, 'Ruta Off-Road', 'alta', 'Manizales', 'Parque Nacional Los Nevados', 3, 4, 'pendiente'),
(9, 'Ruta Marina', 'media', 'Cartagena - Tolú', 'Islas del Rosario', 4, 5, 'pendiente'),
(10, 'Ruta Internacional', 'media', 'Bogotá', 'Monserrate', 2, 1, 'pendiente'),
(11, 'Caleta', 'baja', 'Bogotá - Calera', 'Mirador', 11, 11, 'pendiente'),
(12, 'Caleta', 'baja', 'Bogotá - Calera', 'Mirador', 11, 11, 'pendiente'),
(13, 'Calera', 'media', 'Bogotá - Calera', 'Mirador', 11, 11, 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `cedula` int(11) DEFAULT NULL,
  `rol` enum('usuario','admin') DEFAULT 'usuario',
  `estado` enum('pendiente','activo','suspendido') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `contraseña`, `cedula`, `rol`, `estado`) VALUES
(1, 'Daniel Gomez', 'Rmd1205@gmail.com', 'Daniel1026', 1001056563, 'usuario', 'activo'),
(2, 'Devin Rodriguez', 'DVR1236@hotmail.com', 'Dvras12345', 1047855644, 'usuario', 'activo'),
(3, 'Felipe Romero', 'FPL@gmail.com', 'Fplr', 1589648412, 'usuario', 'activo'),
(4, 'Edwin Garcia', 'EDGWR@rutdscr.com', 'returns13w', 8523697, 'usuario', 'activo'),
(5, 'Anderson Castro', 'Aadrscase@yughaw.com', 'djksfka1234', 800756884, 'usuario', 'activo'),
(6, 'Carlos Mendoza', 'carlosM@gmail.com', 'sdfghj47851', 13654654, 'usuario', 'activo'),
(7, 'Laura Suarez', 'LaurasS23212@gmail.com', 'mjunfnd894651', 563287554, 'usuario', 'activo'),
(8, 'Juan Lopez', 'Juan29348trjfk@gmail.com', 'ewijrgfn89465', 589647, 'usuario', 'activo'),
(9, 'Sofia Martinez', 'SofiMtz75@gmail.com', 'fdfnb543', 8546327, 'usuario', 'activo'),
(10, 'Andres Castro', 'AndresCst234@gmail.com', 'jftdrsea423', 8547134, 'usuario', 'activo'),
(11, 'Juan Gomez', 'JDGB1026@gmail.com', 'Ramder10262001$', 1345648, 'admin', 'activo'),
(12, 'Daniel', 'JuanGomez.JDGB@gmail.com', 'd1234', 1325465, 'usuario', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id_evento`),
  ADD KEY `fk_eventos_usuarios` (`id_usuario`);

--
-- Indices de la tabla `llamadas`
--
ALTER TABLE `llamadas`
  ADD PRIMARY KEY (`id_llamada`),
  ADD KEY `id_usuario_1` (`id_usuario_1`),
  ADD KEY `id_usuario_2` (`id_usuario_2`);

--
-- Indices de la tabla `motos`
--
ALTER TABLE `motos`
  ADD PRIMARY KEY (`id_moto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `notificacionesseguridad`
--
ALTER TABLE `notificacionesseguridad`
  ADD PRIMARY KEY (`id_notificacion`);

--
-- Indices de la tabla `participacion`
--
ALTER TABLE `participacion`
  ADD PRIMARY KEY (`id_usuario`,`id_evento`),
  ADD KEY `id_evento` (`id_evento`);

--
-- Indices de la tabla `rutas`
--
ALTER TABLE `rutas`
  ADD PRIMARY KEY (`id_ruta`),
  ADD KEY `id_evento` (`id_evento`),
  ADD KEY `fk_rutas_usuarios` (`id_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id_evento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `llamadas`
--
ALTER TABLE `llamadas`
  MODIFY `id_llamada` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `motos`
--
ALTER TABLE `motos`
  MODIFY `id_moto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `notificacionesseguridad`
--
ALTER TABLE `notificacionesseguridad`
  MODIFY `id_notificacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `rutas`
--
ALTER TABLE `rutas`
  MODIFY `id_ruta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD CONSTRAINT `fk_eventos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `llamadas`
--
ALTER TABLE `llamadas`
  ADD CONSTRAINT `llamadas_ibfk_1` FOREIGN KEY (`id_usuario_1`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `llamadas_ibfk_2` FOREIGN KEY (`id_usuario_2`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `motos`
--
ALTER TABLE `motos`
  ADD CONSTRAINT `motos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `participacion`
--
ALTER TABLE `participacion`
  ADD CONSTRAINT `participacion_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `participacion_ibfk_2` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id_evento`);

--
-- Filtros para la tabla `rutas`
--
ALTER TABLE `rutas`
  ADD CONSTRAINT `fk_rutas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `rutas_ibfk_1` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id_evento`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
