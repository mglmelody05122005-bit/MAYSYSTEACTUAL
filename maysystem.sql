-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-04-2026 a las 20:30:52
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
-- Base de datos: `maysystem`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `grado` varchar(20) NOT NULL,
  `grupo` varchar(20) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`id`, `nombre`, `grado`, `grupo`, `fecha_nacimiento`, `telefono`) VALUES
(2, 'Mayte González López ', '6', '', '0000-00-00', ''),
(3, 'Ximena González López ', '4', '', '0000-00-00', ''),
(5, 'Andrés Calderón Sandoval ', '5', '', '0000-00-00', ''),
(6, 'Juan Carlos Montelongo luna ', '6', '', '0000-00-00', ''),
(7, 'Brian Moreno Moreno', '6', '', '0000-00-00', ''),
(8, 'Estrella Pérez Quirino', '3', '', '0000-00-00', ''),
(9, 'Estefania Luna Peralez', '6', '', '0000-00-00', ''),
(10, 'Roberto Martínez Lares ', '9', '', '0000-00-00', ''),
(12, 'cytlaly López Lira ', '1', '', '0000-00-00', ''),
(14, 'Lorena Pérez Pérez ', '3', '', '0000-00-00', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `materia` varchar(100) NOT NULL,
  `calificacion` int(11) NOT NULL,
  `carrera` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones`
--

INSERT INTO `calificaciones` (`id`, `nombre`, `materia`, `calificacion`, `carrera`) VALUES
(1, 'Mayte González López ', 'sistemas ', 10, ''),
(2, 'Brian Moreno Moreno', 'sistemas ', 10, ''),
(3, 'Brian Moreno Moreno', 'Español', 10, ''),
(4, 'Brian Moreno Moreno', 'Español', 10, ''),
(5, 'Juan Carlos Montelongo luna ', 'ESPAÑOL ', 5, ''),
(6, 'Lorena Pérez Pérez ', 'Español', 10, ''),
(7, 'Andrés Calderón Sandoval ', 'Redes', 70, 'Sistemas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `grado` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `nombre`, `grado`) VALUES
(1, 'Mayte González López ', 'sistemas '),
(2, 'Mayte González López ', 'sistemas '),
(3, 'Andrés Calderón Sandoval ', 'Electromecánica '),
(4, 'Ximena González López ', 'industrias '),
(5, 'Dany Piedra Piedra', 'Industrias'),
(6, 'Lorena Pérez Pérez ', 'sistemas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `carrera` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id`, `nombre`, `carrera`) VALUES
(1, 'Programación', 'Sistemas'),
(2, 'Base de datos', 'Sistemas'),
(3, 'Redes', 'Sistemas'),
(4, 'Finanzas', 'Contabilidad'),
(5, 'Auditoría', 'Contabilidad'),
(6, 'RH ', 'Administración'),
(7, 'Marketing', 'Administración'),
(8, 'Matemáticas', 'Industrias'),
(9, 'Álgebra', 'Industrias'),
(10, 'Cálculo', 'Industrias');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contraseña` varchar(50) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
