-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2024 at 01:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `appweb_caba2024_rrhh_bbdd`
--

-- --------------------------------------------------------

--
-- Table structure for table `area`
--

CREATE TABLE `area` (
  `IdArea` int(12) NOT NULL,
  `IdEmpleado` int(12) DEFAULT NULL,
  `NombreArea` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `responsableDeArea` varchar(255) DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deletedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `area`
--

INSERT INTO `area` (`IdArea`, `IdEmpleado`, `NombreArea`, `Descripcion`, `responsableDeArea`, `createdAt`, `updatedAt`, `deletedAt`) VALUES
(1, NULL, 'area test mod', 'area desc mod', 'Marcela mod', '2024-11-29 22:05:35', '2024-11-29 22:42:20', '2024-11-29 23:42:20'),
(7, NULL, 'limpieza', 'se encarag de barrer', NULL, '2024-11-23 20:06:39', '2024-11-26 22:09:40', '2024-11-26 23:09:40'),
(8, NULL, 'lipieza', 'barre', NULL, '2024-11-26 20:35:33', '2024-11-26 22:09:45', '2024-11-26 23:09:45'),
(9, NULL, 'limpiezaaa', 'limpiaria', NULL, '2024-11-26 21:05:23', '2024-11-26 21:05:23', NULL),
(10, NULL, 'restaurantte', 'cocina comida', NULL, '2024-11-26 21:28:46', '2024-11-26 21:28:46', NULL),
(11, NULL, 'panaderia', 'hace pan', 'carlos', '2024-11-26 21:42:11', '2024-11-26 21:42:11', NULL),
(12, NULL, 'gamer', 'juega jueguitos', 'kun', '2024-11-26 21:46:11', '2024-11-26 21:46:11', NULL),
(13, 1, 'test area no existe', 'test', '1', '2024-11-29 22:19:37', '2024-11-29 22:19:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `autenticacion`
--

CREATE TABLE `autenticacion` (
  `IdUsuario` int(11) NOT NULL,
  `Dni` varchar(8) NOT NULL,
  `clave_usuario` blob NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `autenticacion`
--

INSERT INTO `autenticacion` (`IdUsuario`, `Dni`, `clave_usuario`, `deleted_at`, `created_at`, `user_role`) VALUES
(1, '12345678', 0xe370b251499d5278ce0ac74abd18cafe, NULL, '2024-10-31 21:08:56', 'admin'),
(2, '87654321', 0xb6e22860b54d0d53e47be54253329afc, NULL, '2024-10-31 21:08:56', 'user'),
(3, '11223344', 0x3939316635353339333264373033323862613132633239663030653035373066, NULL, '2024-11-19 22:56:16', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `beneficio`
--

CREATE TABLE `beneficio` (
  `IdBeneficio` int(12) NOT NULL,
  `Beneficio` varchar(25) NOT NULL,
  `descripcion` text NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `beneficio`
--

INSERT INTO `beneficio` (`IdBeneficio`, `Beneficio`, `descripcion`, `deleted_at`) VALUES
(3, 'asdasd', 'asdasdasd', '2024-11-27 07:34:45'),
(4, 'asd', 'asd', NULL),
(5, 'dasdasdasd', 'asdasdasdasd', NULL),
(6, 'test 2', 'desc test 2', '2024-11-29 23:02:55');

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `IdCategoria` int(12) NOT NULL,
  `IdBeneficio` int(12) DEFAULT NULL,
  `NombreCategoria` varchar(20) NOT NULL,
  `descripcion_categoria` varchar(255) NOT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`IdCategoria`, `IdBeneficio`, `NombreCategoria`, `descripcion_categoria`, `deleted_at`) VALUES
(0, NULL, 'asdasdasd', 'asdasdsa', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `empleado`
--

CREATE TABLE `empleado` (
  `IdEmpleado` int(12) NOT NULL,
  `IdUsuario` int(12) NOT NULL,
  `IdVacacionesEmpleado` int(12) DEFAULT NULL,
  `IdArea` int(12) DEFAULT NULL,
  `IdCategoria` int(12) DEFAULT NULL,
  `Nombre` varchar(25) NOT NULL,
  `Apellido` varchar(25) NOT NULL,
  `Sueldo` double NOT NULL,
  `Puesto` varchar(25) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `Dni` int(11) NOT NULL,
  `email_empleado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `empleado`
--

INSERT INTO `empleado` (`IdEmpleado`, `IdUsuario`, `IdVacacionesEmpleado`, `IdArea`, `IdCategoria`, `Nombre`, `Apellido`, `Sueldo`, `Puesto`, `deleted_at`, `Dni`, `email_empleado`) VALUES
(1, 2, NULL, 7, 1, 'carlos', 'gomez', 0, 'the_pro88@hotmail.com', NULL, 12345678, 'carlos@ejemplo.com');

-- --------------------------------------------------------

--
-- Table structure for table `vacaciones`
--

CREATE TABLE `vacaciones` (
  `IdVacaciones` int(12) NOT NULL,
  `IdEmpleado` int(12) DEFAULT NULL,
  `EstadoVacaciones` varchar(25) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `descripcion` text NOT NULL,
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `motivo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `vacaciones`
--

INSERT INTO `vacaciones` (`IdVacaciones`, `IdEmpleado`, `EstadoVacaciones`, `deleted_at`, `descripcion`, `fecha_inicio`, `fecha_fin`, `motivo`) VALUES
(1, 2, 'aprobado', NULL, 'Caribe', '2025-04-01 00:00:00', '2025-04-30 00:00:00', 'De gira'),
(2, 3, 'cancelado', NULL, 'Caribe', '2025-05-01 00:00:00', '2025-06-30 00:00:00', 'De gira');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`IdArea`),
  ADD KEY `IdEmpleado` (`IdEmpleado`);

--
-- Indexes for table `autenticacion`
--
ALTER TABLE `autenticacion`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD UNIQUE KEY `Dni` (`Dni`);

--
-- Indexes for table `beneficio`
--
ALTER TABLE `beneficio`
  ADD PRIMARY KEY (`IdBeneficio`);

--
-- Indexes for table `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`IdEmpleado`);

--
-- Indexes for table `vacaciones`
--
ALTER TABLE `vacaciones`
  ADD PRIMARY KEY (`IdVacaciones`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `area`
--
ALTER TABLE `area`
  MODIFY `IdArea` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `beneficio`
--
ALTER TABLE `beneficio`
  MODIFY `IdBeneficio` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `empleado`
--
ALTER TABLE `empleado`
  MODIFY `IdEmpleado` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vacaciones`
--
ALTER TABLE `vacaciones`
  MODIFY `IdVacaciones` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
