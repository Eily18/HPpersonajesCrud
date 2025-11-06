-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-11-2025 a las 01:03:41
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
-- Base de datos: `harry_potter`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personajes`
--

CREATE TABLE `personajes` (
  `IDPersonaje` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Casa` varchar(50) NOT NULL,
  `Rol` varchar(50) NOT NULL,
  `Especie` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personajes`
--

INSERT INTO `personajes` (`IDPersonaje`, `Nombre`, `Casa`, `Rol`, `Especie`) VALUES
(1, 'Hermione Granger', 'Gryffindor', 'Estudiante', 'Bruja'),
(2, 'Dobby', 'Sin Casa', 'Elfo Domestico', 'Elfo'),
(3, 'Hagrid', 'Gryffindor', 'Guardian', 'Semi gigante'),
(16, 'Luna Lovegood', 'Ravenclaw', 'Estudiante', 'Bruja'),
(18, 'Harry Potter', 'Gryffindor', 'El Elegido', 'Mago'),
(20, 'Albus Dumbledore', 'Gryffindor', 'Director', 'Mago');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `personajes`
--
ALTER TABLE `personajes`
  ADD PRIMARY KEY (`IDPersonaje`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `personajes`
--
ALTER TABLE `personajes`
  MODIFY `IDPersonaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
