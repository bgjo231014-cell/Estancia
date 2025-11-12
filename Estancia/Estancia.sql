-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 12-11-2025 a las 23:59:20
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
-- Base de datos: `Estancia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `capacitacion`
--

CREATE TABLE `capacitacion` (
  `id_capacitacion` int(11) NOT NULL,
  `año` int(11) NOT NULL,
  `mes_1` varchar(50) DEFAULT NULL,
  `mes_2` varchar(50) DEFAULT NULL,
  `mes_3` varchar(50) DEFAULT NULL,
  `admvo1` int(11) DEFAULT 0,
  `admvo2` int(11) DEFAULT 0,
  `admvo3` int(11) DEFAULT 0,
  `PTC1` int(11) DEFAULT 0,
  `PTC2` int(11) DEFAULT 0,
  `PTC3` int(11) DEFAULT 0,
  `Honorarios1` int(11) DEFAULT 0,
  `Honorarios2` int(11) DEFAULT 0,
  `Honorarios3` int(11) DEFAULT 0,
  `PA1` int(11) DEFAULT 0,
  `PA2` int(11) DEFAULT 0,
  `PA3` int(11) DEFAULT 0,
  `Servicios1` int(11) DEFAULT 0,
  `Servicios2` int(11) DEFAULT 0,
  `Servicios3` int(11) DEFAULT 0,
  `Alumnos1` int(11) DEFAULT 0,
  `Alumnos2` int(11) DEFAULT 0,
  `Alumnos3` int(11) DEFAULT 0,
  `Visitantes1` int(11) DEFAULT 0,
  `Visitantes2` int(11) DEFAULT 0,
  `Visitantes3` int(11) DEFAULT 0,
  `personas_externas_capacitadas1` int(11) DEFAULT 0,
  `personas_externas_capacitadas2` int(11) DEFAULT 0,
  `personas_externas_capacitadas3` int(11) DEFAULT 0,
  `Cantidad_totalCapa1` float DEFAULT 0,
  `Cantidad_totalCapa2` float DEFAULT 0,
  `Cantidad_totalCapa3` float DEFAULT 0,
  `Total_empirico` float DEFAULT 0,
  `Calculo_total_verdadero1` float DEFAULT 0,
  `Calculo_total_verdadero2` float DEFAULT 0,
  `Calculo_total_verdadero3` float DEFAULT 0,
  `total_verdaderoFinal` float DEFAULT 0,
  `cantidad_hombres` int(11) DEFAULT 0,
  `cantidad_mujeres` int(11) DEFAULT 0,
  `porcentaje_hombres` float DEFAULT 0,
  `porcentaje_mujeres` float DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `combustibles`
--

CREATE TABLE `combustibles` (
  `id` int(11) NOT NULL,
  `mes` varchar(20) NOT NULL,
  `tipo_combustible` varchar(50) NOT NULL,
  `litros_combustible_mes` float NOT NULL,
  `litros_combustible_anio` float NOT NULL,
  `costos` float NOT NULL,
  `factores_emision` float NOT NULL,
  `co2_generado` float NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `combustibles`
--

INSERT INTO `combustibles` (`id`, `mes`, `tipo_combustible`, `litros_combustible_mes`, `litros_combustible_anio`, `costos`, `factores_emision`, `co2_generado`, `fecha_registro`) VALUES
(1, '2023-12', 'gas', 20, 24, 23, 23, 123, '2025-11-10 21:35:01'),
(2, '2024-12', 'gas lp', 32, 23, 33, 33, 33, '2025-11-10 21:44:36'),
(3, '2025-06', '8', 8, 8, 8, 8, 8, '2025-11-10 23:05:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comunidad`
--

CREATE TABLE `comunidad` (
  `id_comunidad` int(11) NOT NULL,
  `año` int(11) NOT NULL,
  `mes_1` varchar(100) DEFAULT NULL,
  `mes_2` varchar(100) DEFAULT NULL,
  `mes_3` varchar(100) DEFAULT NULL,
  `admvo_1` float DEFAULT NULL,
  `admvo_2` float DEFAULT NULL,
  `admvo_3` float DEFAULT NULL,
  `ptc_1` float DEFAULT NULL,
  `ptc_2` float DEFAULT NULL,
  `ptc_3` float DEFAULT NULL,
  `honorarios_1` float DEFAULT NULL,
  `honorarios_2` float DEFAULT NULL,
  `honorarios_3` float DEFAULT NULL,
  `pa_1` float DEFAULT NULL,
  `pa_2` float DEFAULT NULL,
  `pa_3` float DEFAULT NULL,
  `jardin_1` float DEFAULT NULL,
  `jardin_2` float DEFAULT NULL,
  `jardin_3` float DEFAULT NULL,
  `limpieza_1` float DEFAULT NULL,
  `limpieza_2` float DEFAULT NULL,
  `limpieza_3` float DEFAULT NULL,
  `mantto_1` float DEFAULT NULL,
  `mantto_2` float DEFAULT NULL,
  `mantto_3` float DEFAULT NULL,
  `vigilancia_1` float DEFAULT NULL,
  `vigilancia_2` float DEFAULT NULL,
  `vigilancia_3` float DEFAULT NULL,
  `licenciatura_1` float DEFAULT NULL,
  `licenciatura_2` float DEFAULT NULL,
  `licenciatura_3` float DEFAULT NULL,
  `posgrado_1` float DEFAULT NULL,
  `posgrado_2` float DEFAULT NULL,
  `posgrado_3` float DEFAULT NULL,
  `total_personal_1` float DEFAULT NULL,
  `total_personal_2` float DEFAULT NULL,
  `total_personal_3` float DEFAULT NULL,
  `promedio` float DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comunidad`
--

INSERT INTO `comunidad` (`id_comunidad`, `año`, `mes_1`, `mes_2`, `mes_3`, `admvo_1`, `admvo_2`, `admvo_3`, `ptc_1`, `ptc_2`, `ptc_3`, `honorarios_1`, `honorarios_2`, `honorarios_3`, `pa_1`, `pa_2`, `pa_3`, `jardin_1`, `jardin_2`, `jardin_3`, `limpieza_1`, `limpieza_2`, `limpieza_3`, `mantto_1`, `mantto_2`, `mantto_3`, `vigilancia_1`, `vigilancia_2`, `vigilancia_3`, `licenciatura_1`, `licenciatura_2`, `licenciatura_3`, `posgrado_1`, `posgrado_2`, `posgrado_3`, `total_personal_1`, `total_personal_2`, `total_personal_3`, `promedio`, `fecha_creacion`) VALUES
(1, 2024, 'mayo', 'mayo', 'mayo', 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 12, 0, 0, NULL, NULL, '2025-11-07 23:12:30'),
(2, 2023, 'mayo', 'mayo', 'mayo', 2, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, NULL, NULL, NULL, NULL, '2025-11-07 23:14:55'),
(6, 2023, 'mayo', 'febrero', 'junio', 1, 1, 12, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 10, 10, 21, 13.6667, '2025-11-08 01:49:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consumo_agua`
--

CREATE TABLE `consumo_agua` (
  `id` int(11) NOT NULL,
  `mes` date NOT NULL,
  `metros_cubicos` float DEFAULT NULL,
  `costo` float DEFAULT NULL,
  `cuatrimestral` float DEFAULT NULL,
  `percapita` float DEFAULT NULL,
  `consumo_agua_riego` float DEFAULT NULL,
  `total_metros_cubicos` float DEFAULT NULL,
  `total_costo` float DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consumo_agua`
--

INSERT INTO `consumo_agua` (`id`, `mes`, `metros_cubicos`, `costo`, `cuatrimestral`, `percapita`, `consumo_agua_riego`, `total_metros_cubicos`, `total_costo`, `fecha_creacion`) VALUES
(43, '2020-12-12', 1, 1, NULL, 1, 0, NULL, NULL, '2025-11-10 09:04:07'),
(48, '2021-12-12', 2, 2, NULL, 1, 0, NULL, NULL, '2025-11-10 09:43:17'),
(49, '2022-12-12', 5, 5, NULL, 5, 2, NULL, NULL, '2025-11-10 09:43:57'),
(50, '2023-12-12', 3, 3, 11, 3, 0, NULL, NULL, '2025-11-10 09:45:22'),
(51, '2024-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:08:45'),
(52, '2025-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:09:09'),
(53, '2026-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:09:23'),
(54, '2027-12-12', 0, 0, 0, 0, 0, NULL, NULL, '2025-11-10 10:09:36'),
(55, '2028-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:09:55'),
(56, '2029-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:10:37'),
(58, '2030-12-12', 0, 0, NULL, 0, 0, NULL, NULL, '2025-11-10 10:12:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `electricidad`
--

CREATE TABLE `electricidad` (
  `id_elec` int(11) NOT NULL,
  `mes_elec` date DEFAULT NULL,
  `cons_kw_mes_elec` decimal(10,2) DEFAULT NULL,
  `costo_elec` decimal(10,2) DEFAULT NULL,
  `cons_percap_elec` decimal(10,2) DEFAULT NULL,
  `ener_sud1_elec` decimal(10,2) DEFAULT NULL,
  `ener_sl172_elec` decimal(10,2) DEFAULT NULL,
  `ener_scid_elec` decimal(10,2) DEFAULT NULL,
  `created_elec` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `electricidad`
--

INSERT INTO `electricidad` (`id_elec`, `mes_elec`, `cons_kw_mes_elec`, `costo_elec`, `cons_percap_elec`, `ener_sud1_elec`, `ener_sl172_elec`, `ener_scid_elec`, `created_elec`) VALUES
(2, '2222-12-12', 1200.00, 23.00, 222.00, 222.00, 222.00, 90.00, '2025-11-06 05:25:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programacioncapacitacion`
--

CREATE TABLE `programacioncapacitacion` (
  `id_programacion` int(11) NOT NULL,
  `año` int(11) NOT NULL,
  `fecha_capacitacion` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `lugar` varchar(255) NOT NULL,
  `tema` varchar(500) NOT NULL,
  `estado` enum('programada','realizada','cancelada') DEFAULT 'programada',
  `observaciones` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_agua`
--

CREATE TABLE `registro_agua` (
  `id` int(11) NOT NULL,
  `periodo_mensual` date NOT NULL,
  `metros_cubicos_descargados` float DEFAULT NULL,
  `dbo_mg_l` float DEFAULT NULL,
  `sst_mg_l` float DEFAULT NULL,
  `nt_mg_l` float DEFAULT NULL,
  `percapita` float DEFAULT NULL,
  `total_cuatri` float DEFAULT NULL,
  `total_metros_cubicos_descargados` float DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `registro_agua`
--

INSERT INTO `registro_agua` (`id`, `periodo_mensual`, `metros_cubicos_descargados`, `dbo_mg_l`, `sst_mg_l`, `nt_mg_l`, `percapita`, `total_cuatri`, `total_metros_cubicos_descargados`, `fecha_creacion`) VALUES
(41, '2020-12-12', 11, 11, 200, 11, 11, NULL, NULL, '2025-11-10 09:04:07'),
(43, '2021-12-12', 2, 2, 2, 2, 2, NULL, NULL, '2025-11-10 09:43:17'),
(44, '2022-12-12', 3, 3, 3, 3, 3, 20, NULL, '2025-11-10 09:43:57'),
(45, '2023-12-12', 4, 4, 4, 4, 4, 20, NULL, '2025-11-10 09:45:22'),
(46, '2024-12-12', 12, 12, 12, 12, 12, NULL, NULL, '2025-11-10 10:08:45'),
(47, '2025-12-12', 12, 12, 12, 12, 12, NULL, NULL, '2025-11-10 10:09:09'),
(48, '2026-12-12', 1, 1, 1, 1, 1, 29, NULL, '2025-11-10 10:09:23'),
(49, '2027-12-12', 5, 5, 5, 5, 5, 30, NULL, '2025-11-10 10:09:36'),
(50, '2028-12-12', 12, 12, 12, 12, 12, NULL, NULL, '2025-11-10 10:09:55'),
(51, '2029-12-12', 2, 2, 2, 2, 2, NULL, NULL, '2025-11-10 10:10:37'),
(53, '2030-12-12', 4, 4, 4, 4, 4, NULL, NULL, '2025-11-10 10:12:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Rol`
--

CREATE TABLE `Rol` (
  `idRol` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Rol`
--

INSERT INTO `Rol` (`idRol`, `Nombre`, `Descripcion`) VALUES
(1, 'Administrador', 'Acceso total al sistema, incluida la gestión de usuarios y reportes.'),
(2, 'Personal', 'Acceso a la gestión de registros y generación/descarga de reportes.'),
(3, 'Invitado', 'Solo puede visualizar y descargar reportes generados dentro del sitio.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rsu`
--

CREATE TABLE `rsu` (
  `id` int(11) NOT NULL,
  `mes` date NOT NULL,
  `papel_kg` float DEFAULT 0,
  `periodico_kg` float DEFAULT 0,
  `toalla_manos_kg` float DEFAULT 0,
  `carton_kg` float DEFAULT 0,
  `pet_kg` float DEFAULT 0,
  `otros_plasticos_kg` float DEFAULT 0,
  `vidrio_kg` float DEFAULT 0,
  `aluminio_kg` float DEFAULT 0,
  `hojalata_kg` float DEFAULT 0,
  `fierro_kg` float DEFAULT 0,
  `total_registro` float DEFAULT 0,
  `total_cuatrimestre` float DEFAULT 0,
  `kg_co2_persona_cuatrimestre` float DEFAULT 0,
  `tn_cuatrimestre` float DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rsu`
--

INSERT INTO `rsu` (`id`, `mes`, `papel_kg`, `periodico_kg`, `toalla_manos_kg`, `carton_kg`, `pet_kg`, `otros_plasticos_kg`, `vidrio_kg`, `aluminio_kg`, `hojalata_kg`, `fierro_kg`, `total_registro`, `total_cuatrimestre`, `kg_co2_persona_cuatrimestre`, `tn_cuatrimestre`, `fecha_creacion`) VALUES
(6, '0000-00-00', 2, 1, 1, 1, 1, 1, 1, 1, 1, 1, 11, 0, 0, 0, '2025-11-11 21:20:53'),
(8, '2023-12-12', 6, 6, 6, 6, 6, 6, 6, 6, 6, 6, 60, 0, 0, 0, '2025-11-11 22:10:47'),
(9, '2024-12-12', 8, 8, 8, 8, 8, 8, 8, 8, 8, 8, 80, 0, 0, 0, '2025-11-11 22:12:28'),
(10, '2025-12-12', 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 40, 0, 0, 0, '2025-11-11 22:19:20'),
(11, '2026-02-12', 23, 23, 23, 33, 33, 33, 33, 33, 3, 3, 240, 40, 16, 0.04, '2025-11-11 22:20:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Usuario`
--

CREATE TABLE `Usuario` (
  `idUsuario` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `ApellidoPaterno` varchar(50) NOT NULL,
  `ApellidoMaterno` varchar(50) DEFAULT NULL,
  `Telefono` varchar(15) DEFAULT NULL,
  `Correo` varchar(100) NOT NULL,
  `Pass` varchar(255) NOT NULL,
  `Cargo` varchar(100) DEFAULT NULL,
  `FechaRegistro` datetime DEFAULT current_timestamp(),
  `CreadoPor` int(11) DEFAULT NULL,
  `Estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `idRol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Usuario`
--

INSERT INTO `Usuario` (`idUsuario`, `Nombre`, `ApellidoPaterno`, `ApellidoMaterno`, `Telefono`, `Correo`, `Pass`, `Cargo`, `FechaRegistro`, `CreadoPor`, `Estado`, `idRol`) VALUES
(1, 'Joel', 'Bailòn', 'Guzman', '7774584597', 'BGJO231014@UPEMOR.EDU.MX', 'BGJO231014', 'Administrador', '2025-11-11 15:34:29', NULL, 'Activo', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `capacitacion`
--
ALTER TABLE `capacitacion`
  ADD PRIMARY KEY (`id_capacitacion`);

--
-- Indices de la tabla `combustibles`
--
ALTER TABLE `combustibles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `comunidad`
--
ALTER TABLE `comunidad`
  ADD PRIMARY KEY (`id_comunidad`);

--
-- Indices de la tabla `consumo_agua`
--
ALTER TABLE `consumo_agua`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_consumo_registro` (`mes`);

--
-- Indices de la tabla `electricidad`
--
ALTER TABLE `electricidad`
  ADD PRIMARY KEY (`id_elec`);

--
-- Indices de la tabla `programacioncapacitacion`
--
ALTER TABLE `programacioncapacitacion`
  ADD PRIMARY KEY (`id_programacion`);

--
-- Indices de la tabla `registro_agua`
--
ALTER TABLE `registro_agua`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `periodo_mensual` (`periodo_mensual`);

--
-- Indices de la tabla `Rol`
--
ALTER TABLE `Rol`
  ADD PRIMARY KEY (`idRol`);

--
-- Indices de la tabla `rsu`
--
ALTER TABLE `rsu`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `Usuario`
--
ALTER TABLE `Usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `Correo` (`Correo`),
  ADD KEY `idRol` (`idRol`),
  ADD KEY `fk_usuario_CreadoPor` (`CreadoPor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `capacitacion`
--
ALTER TABLE `capacitacion`
  MODIFY `id_capacitacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `combustibles`
--
ALTER TABLE `combustibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `comunidad`
--
ALTER TABLE `comunidad`
  MODIFY `id_comunidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `consumo_agua`
--
ALTER TABLE `consumo_agua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT de la tabla `electricidad`
--
ALTER TABLE `electricidad`
  MODIFY `id_elec` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `programacioncapacitacion`
--
ALTER TABLE `programacioncapacitacion`
  MODIFY `id_programacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `registro_agua`
--
ALTER TABLE `registro_agua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT de la tabla `Rol`
--
ALTER TABLE `Rol`
  MODIFY `idRol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `rsu`
--
ALTER TABLE `rsu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `Usuario`
--
ALTER TABLE `Usuario`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `consumo_agua`
--
ALTER TABLE `consumo_agua`
  ADD CONSTRAINT `fk_consumo_registro` FOREIGN KEY (`mes`) REFERENCES `registro_agua` (`periodo_mensual`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `Usuario`
--
ALTER TABLE `Usuario`
  ADD CONSTRAINT `Usuario_ibfk_1` FOREIGN KEY (`idRol`) REFERENCES `Rol` (`idRol`),
  ADD CONSTRAINT `fk_usuario_CreadoPor` FOREIGN KEY (`CreadoPor`) REFERENCES `Usuario` (`idUsuario`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
