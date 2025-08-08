-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-08-2025 a las 00:12:51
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
-- Base de datos: `ejercicio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tip_user`
--

CREATE TABLE `tip_user` (
  `id_tip_user` int(11) NOT NULL,
  `tip_user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tip_user`
--

INSERT INTO `tip_user` (`id_tip_user`, `tip_user`) VALUES
(1, 'admin'),
(2, 'aprendiz'),
(3, 'funcionario'),
(4, 'Instructor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `doc` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `user` varchar(200) NOT NULL,
  `password` varchar(500) NOT NULL,
  `id_tip_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `user`
--

INSERT INTO `user` (`doc`, `nombre`, `user`, `password`, `id_tip_user`) VALUES
(123453664, 'karen', 'karenlola', '$2y$10$wj5WLaBiZ7AbiZT3wQDO4OF0i34sZxFNeQe276vk3wKef913B3leq', 2),
(123456778, 'Juanes', 'juanito', '$2y$10$N2qUg8aLuG19zE59PU.eDO3M6pQ.RoCsSy1nuKqUb98vQ7ZTkJE5G', 3),
(123456788, 'Julio', 'julicortazar', '$2y$10$fincjHGIiXU8TaPt4XJPeOvCNAaOdAGTzyDAyzImy7Tg1ToXMsdgO', 2),
(123456789, 'sebastian ', 'sebasdinger', '$2y$10$fLsHhu7RtW2wbZ6YRo0EGuwEY96qhRBv7PEQxr.KJJbesuDo1SOlm', 1),
(125362565, 'Joan', 'Joan277', 'Joan277', 2),
(213123123, 'skdnasdsa', 'nksdnkankasdn', '', 2),
(1056389201, 'julio', 'juliocorta', '$2y$10$wcf9lEFuUIaTBe8lUzAdUejcqJusxaRlpkgeO9tU2Q9IqA32GwYb.', 2),
(1060544233, 'diego ortiz', 'ortiz', '$2y$10$v4XuMA8zS7Q4p6lFeyhuVOff5oaXkFhhdHabvRwtZAEUiaoOBrtdK', 3),
(1070599001, 'Sebastian', 'sebas394', 'sebas0299', 2),
(1070599002, 'joan', 'florian', '$2y$10$/hvxNqValhlxPO7qNedqWuaEdHidOCJUw8Lm9J6f4/TH6sMPFgBEu', 4),
(1070599004, 'louis', 'louisbpm', 'sebas0299', 2),
(1090876234, 'Carlos', 'carlos03333', 'carlangas', 2),
(1234567891, 'juan', 'juanespinosa', '$2y$10$zLbpjn91bLe./i49M3XCC..N6S2P1N/ncf2455uoS1P.N50R630BK', 2),
(2103192093, 'sebastian', 'sebas', '123123120', 2),
(2147483647, 'kevin', 'kevin299', '$2y$10$HmpI1eU9Z3jS0l5ky8iWcuBsQbRUvMvrzybiaD1pFVAgNns6HIt0y', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  ADD PRIMARY KEY (`id_tip_user`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`doc`),
  ADD KEY `id_tip_user` (`id_tip_user`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tip_user`
--
ALTER TABLE `tip_user`
  MODIFY `id_tip_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_tip_user`) REFERENCES `tip_user` (`id_tip_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
