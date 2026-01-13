-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 24, 2024 at 05:01 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prodenya`
--

-- --------------------------------------------------------

--
-- Table structure for table `barrio`
--

CREATE TABLE `barrio` (
  `id` int NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `id_localidad` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barrio`
--

INSERT INTO `barrio` (`id`, `nombre`, `id_localidad`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Santa Teresita', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(2, 'Las Mellizas', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'Azopardo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(4, 'Yaguaron', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(5, 'San Jorge', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(6, 'Castelli', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(7, 'San Martin', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(8, 'Suizo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(9, 'Parque Norte', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(10, 'Parque Sarmiento', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(11, '25 de Mayo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(12, 'Santa Clara', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(13, 'Moreno', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(14, 'Bola de Oro', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(15, 'San Cayetano', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(16, 'Prado Espanol', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(17, 'Alto Verde', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(18, 'San Pablo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(19, 'La Loma', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(20, 'Guena', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(21, 'Asonia', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(22, 'Fraga', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(23, 'Martinez', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(24, 'Lares', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(25, 'Jose Ingenieros', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(26, '14 de Abril', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(27, 'Urquiza', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(28, 'Don Bosco', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(29, 'Obrero', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(30, 'Cavalli', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(31, 'Padre D amico', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(32, 'Quimica', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(33, 'Belgrano', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(34, 'San Isidro', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(35, 'Ponce de Leon', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(36, 'Saavedra', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(37, 'Los Fresnos', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(38, 'Alcoholera', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(39, 'Astul Urquiaga', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(40, 'Super Usina', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(41, 'Golf Club', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(42, 'Oeste', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(43, 'Lanza', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(44, 'Garetto', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(45, 'Evita', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(46, 'Santa Cecilia', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(47, 'Gines Garcia', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(48, 'ITEC', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(49, 'San Francisco', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(50, 'La Florida', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(51, 'Gral. Mosconi', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(52, 'Mitre', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(53, 'Irigoyen', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(54, 'Villa Maria', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(55, 'Los Vinedos', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(56, '12 de Marzo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(57, 'Don Americo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(58, 'Parque Cordova', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(59, 'Colombo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(60, 'Malvinas', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(61, 'Virgen del Rosario', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(62, 'Colombini', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(63, '21 de Septiembre', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(64, 'Las Vinas', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(65, 'Pezzi', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(66, 'Las Flores', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(67, 'Juan XXIII', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(68, 'Del Carmen', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(69, 'Primavera', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(70, 'Ponte', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(71, '17 de Octubre', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(72, 'Los Pinos', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(73, 'Savio', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(74, 'Santa Rosa', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(75, '9 de Julio', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(76, 'Virgen de Lujan', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(77, 'Tripoli', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(78, 'La California', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(79, 'Parque Avamba e', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(80, 'Avamba e', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(81, '7 de Septiembre', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(82, 'San Eduardo', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(83, 'Guemes', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(84, 'Plastiversal', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(85, 'SOMISA', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(86, 'Sironi', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(87, 'Ayres del Sur', 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cud`
--

CREATE TABLE `cud` (
  `id` int NOT NULL,
  `numero_cud` varchar(255) DEFAULT NULL,
  `provincia` varchar(20) DEFAULT NULL,
  `observaciones` text,
  `vigencia` date DEFAULT NULL,
  `vencimiento` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cud`
--

INSERT INTO `cud` (`id`, `numero_cud`, `provincia`, `observaciones`, `vigencia`, `vencimiento`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(52, '1', 'Buenos Aires', 'no', '2024-04-13', '2025-05-17', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(53, '2', 'Catamarca', 'no', '2024-04-13', '2025-05-17', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(54, '3', 'Chaco', 'no', '2024-04-13', '2025-05-17', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(55, '4', 'Chubut', 'sin', '2024-05-06', '2025-10-12', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(56, '5', 'Córdoba', 'sin', '2024-04-12', '2025-10-25', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(57, '6', 'Corrientes', 'sin', '2024-05-04', '2025-03-12', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(58, '7', 'Entre Ríos', 'sin', '2024-03-12', '2025-02-12', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(59, '8', 'Formosa', 'sin', '2024-03-12', '2025-07-16', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(60, '9', 'Jujuy', 'sin', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(61, '10', 'La Pampa', 'sin', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(62, '11', 'La Rioja', 'nose', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(63, '12', 'Mendoza', 'nose', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(64, '13', 'Misiones', 'nose', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(65, '14', 'Neuquén', 'nose', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(66, '15', 'Río Negro', 'nose', '2024-01-13', '2025-04-04', '2024-10-24 02:16:26', NULL, NULL, NULL, NULL),
(67, '16643788', 'Buenos Aires', 'nn', '2021-04-08', '2024-04-08', '2024-10-24 07:09:58', NULL, NULL, '2024-10-24 07:09:58', NULL),
(68, 'N arg-01-00016643788-20121309-20150708-NQN-249', 'Buenos Aires', 'NN', '2021-04-08', '2024-04-08', '2024-10-24 07:29:20', NULL, NULL, '2024-10-24 07:29:20', NULL),
(69, 'N arg-01-00016643788-20121309-20150708-NQN-223', 'Buenos Aires', 'NN', '2019-06-15', '2022-06-15', '2024-10-24 07:37:46', NULL, NULL, '2024-10-24 07:37:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `encargado`
--

CREATE TABLE `encargado` (
  `id` int NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `id_localidad` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `encargado`
--

INSERT INTO `encargado` (`id`, `nombre`, `apellido`, `dni`, `telefono`, `direccion`, `id_localidad`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES
(2, 'Lola', 'Perez', '41372891', '3364396741', 'Belgrano 1078', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(3, 'Juana', 'Lopez', '43526891', '3364295718', 'Guemes 147', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(4, 'Martin', 'Sur', '47852439', '3364789574', 'Chopin 150', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(5, 'Alex', 'Lopes', '39545762', '3364527892', 'Eva Perón 185', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(6, 'Luciana', 'Valles', '29897659', '3364016437', 'Belgrano 216', 5, '2024-10-24 05:35:18', '2024-10-24 05:35:18', NULL, NULL, NULL),
(7, 'Victoria', 'Giannelli', '29897657', '3364016438', 'Belgrano 213', 5, '2024-10-24 06:02:18', '2024-10-24 06:02:18', NULL, NULL, NULL),
(8, 'Italo', 'Botteri', '20459427', '336401643675', 'Urquiza 222', 5, '2024-10-24 06:04:44', '2024-10-24 06:04:44', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `legajo`
--

CREATE TABLE `legajo` (
  `id` int NOT NULL,
  `nombre` varchar(700) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `dni` varchar(15) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `motivo_ingreso` text NOT NULL,
  `id_referente_familiar` int DEFAULT NULL,
  `id_encargado` int NOT NULL,
  `id_localidad` int NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `direccion` varchar(70) NOT NULL,
  `id_barrio` int DEFAULT NULL,
  `id_cud` int DEFAULT NULL,
  `id_problematica` int NOT NULL,
  `id_sub` int DEFAULT NULL,
  `numero` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `legajo`
--

INSERT INTO `legajo` (`id`, `nombre`, `apellido`, `dni`, `fecha_ingreso`, `motivo_ingreso`, `id_referente_familiar`, `id_encargado`, `id_localidad`, `fecha_nacimiento`, `direccion`, `id_barrio`, `id_cud`, `id_problematica`, `id_sub`, `numero`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(53, 'BRAIAN', 'BRANDT', '56883967', '2024-08-14', 'MALTRATO - FISICO POR PARTE DE ADULTO/S RESPONSABLE', 25, 8, 5, '2018-03-21', 'CHOPIN Nº170', 2, NULL, 3, 12, '41705624', '2024-10-24 03:27:29', NULL, NULL, NULL, NULL),
(54, 'JUANA', 'ACOSTA', '48568775', '2008-03-21', 'Negligencia', 26, 7, 5, '2008-08-31', 'Belgrano 1061', 43, NULL, 4, 17, '41730324', '2024-10-24 03:33:22', NULL, NULL, NULL, NULL),
(55, 'TRINIDAD', 'ZANZO GOROSITO', '59165892', '2024-07-17', 'MALTRATO - FISICO POR PARTE DE ADULTO/S RESPONSABLE', 27, 8, 5, '2022-12-28', 'MORIDANI 1260', 72, NULL, 3, 12, '41863624', '2024-10-24 03:38:50', NULL, NULL, NULL, NULL),
(56, 'ALONDRA', 'ACOSTA', '54513179', '2024-07-23', 'FALTA DE ACCESO A SERVICIOS-EDUCACION', NULL, 6, 5, '2015-03-09', 'B Cavalli', 1, 68, 8, 35, '414304/24', '2024-10-24 04:30:03', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `localidad`
--

CREATE TABLE `localidad` (
  `id` int NOT NULL,
  `nombre` varchar(60) DEFAULT NULL,
  `codigo_postal` int NOT NULL,
  `id_provincia` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `localidad`
--

INSERT INTO `localidad` (`id`, `nombre`, `codigo_postal`, `id_provincia`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(2, 'La Plata', 1900, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'Mar del Plata', 7601, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(4, 'Bahía Blanca', 8000, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(5, 'San Nicolás de los Arroyos', 2900, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(6, 'Tandil', 7000, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(7, 'Olavarría', 7400, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(8, 'Junín', 6000, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(9, 'Pergamino', 2700, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(10, 'San Isidro', 1642, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(11, 'Luján', 6700, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(12, 'Zárate', 2800, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(13, 'Campana', 2804, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(14, 'General Pueyrredón', 7600, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(15, 'La Matanza', 1702, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(16, 'San Fernando', 1646, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(17, 'Tres de Febrero', 1651, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(18, 'San Miguel', 1663, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(19, 'Lomas de Zamora', 1832, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(20, 'Quilmes', 1879, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(21, 'Avellaneda', 1870, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(22, 'Berazategui', 1884, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(23, 'Ituzaingó', 1714, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(24, 'Morón', 1708, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(25, 'Florencio Varela', 1888, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(26, 'San Martín', 1650, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(27, 'Vicente López', 1638, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(28, 'San Fernando del Valle de Catamarca', 4700, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(29, 'Ramallo', 2915, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(30, 'Andalgalá', 4740, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(31, 'Belén', 4750, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(32, 'Tinogasta', 5340, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(33, 'Santa María', 4742, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(34, 'Fiambalá', 4733, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(35, 'La Merced', 4753, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(36, 'Aconquija', 4741, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(37, 'San José', 4701, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(38, 'Saujil', 5335, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(39, 'Pomán', 4724, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(40, 'Capayán', 4722, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(41, 'Valle Viejo', 4718, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(42, 'Ancasti', 4747, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(43, 'El Rodeo', 4730, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(44, 'Los Altos', 4709, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(45, 'Puerta de Corral Quemado', 4745, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(46, 'La Puerta', 4703, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(47, 'Resistencia', 3500, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(48, 'Barranqueras', 3503, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(49, 'Fontana', 3506, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(50, 'Presidencia Roque Sáenz Peña', 3700, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(51, 'Villa Ángela', 3541, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(52, 'Charata', 3730, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(53, 'Machagai', 3708, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(54, 'Las Breñas', 3722, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(55, 'Quitilipi', 3540, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(56, 'Tres Isletas', 3535, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(57, 'General Pinedo', 3703, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(58, 'La Leonesa', 3511, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(59, 'Puerto Tirol', 3519, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(60, 'Colonia Benítez', 3513, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(61, 'Puerto Vilelas', 3507, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(62, 'Margarita Belén', 3505, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(63, 'General San Martín', 3542, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(64, 'San Bernardo', 3706, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(65, 'Juan José Castelli', 3705, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(66, 'Coronel Du Graty', 3724, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(67, 'Comodoro Rivadavia', 9000, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(68, 'Puerto Madryn', 9120, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(69, 'Trelew', 9100, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(70, 'Rawson', 9103, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(71, 'Esquel', 9200, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(72, 'Gaiman', 9105, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(73, 'Trevelin', 9203, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(74, 'Dolavon', 9101, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(75, 'Rada Tilly', 9001, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(76, 'Sarmiento', 9005, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(77, 'Lago Puelo', 9211, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(78, 'Río Mayo', 9011, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(79, 'Río Senguer', 9017, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(80, 'Gobernador Costa', 9221, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(81, 'Paso de Indios', 9023, 4, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(82, 'Córdoba', 5000, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(83, 'Villa María', 5900, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(84, 'Río Cuarto', 5800, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(85, 'San Francisco', 2400, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(86, 'Jesús María', 5220, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(87, 'Villa Carlos Paz', 5152, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(88, 'La Falda', 5172, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(89, 'Cosquín', 5166, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(90, 'Alta Gracia', 5186, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(91, 'Bell Ville', 2550, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(92, 'Villa Allende', 5105, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(93, 'Rio Tercero', 5850, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(94, 'Villa Dolores', 5870, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(95, 'Río Ceballos', 5111, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(96, 'Arroyito', 2440, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(97, 'Mina Clavero', 5889, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(98, 'Villa General Belgrano', 5194, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(99, 'Marcos Juárez', 2580, 5, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(100, 'Corrientes', 3400, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(101, 'Goya', 3450, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(102, 'Mercedes', 3471, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(103, 'Ituzaingó', 3302, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(104, 'Santo Tomé', 3340, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(105, 'Curuzú Cuatiá', 3470, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(106, 'Bella Vista', 3452, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(107, 'Esquina', 3229, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(108, 'Empedrado', 3416, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(109, 'Monte Caseros', 3220, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(110, 'Saladas', 3451, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(111, 'Virasoro', 3342, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(112, 'San Lorenzo', 3425, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(113, 'La Cruz', 3226, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(114, 'Paso de los Libres', 3230, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(115, 'Alvear', 3424, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(116, 'San Luis del Palmar', 3407, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(117, 'Berón de Astrada', 3414, 6, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(118, 'Paraná', 3100, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(119, 'Concordia', 3200, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(120, 'Gualeguaychú', 2821, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(121, 'Gualeguay', 2820, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(122, 'Victoria', 3153, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(123, 'Villaguay', 3240, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(124, 'La Paz', 3190, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(125, 'Colón', 3280, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(126, 'Federal', 3181, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(127, 'Chajarí', 3228, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(128, 'Diamante', 3105, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(129, 'San José', 3283, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(130, 'Crespo', 3116, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(131, 'Ramírez', 3113, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(132, 'Rosario del Tala', 3170, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(133, 'San Justo', 3195, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(134, 'Pueblo Belgrano', 3180, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(135, 'Pueblo General Alvear', 3175, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(136, 'Salto', 3224, 7, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(137, 'Mendoza', 5500, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(138, 'San Rafael', 5600, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(139, 'Godoy Cruz', 5501, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(140, 'Luján de Cuyo', 5505, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(141, 'Guaymallén', 5519, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(142, 'Las Heras', 5502, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(143, 'Maipú', 5515, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(144, 'Junín', 5512, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(145, 'San Martín', 5560, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(146, 'Tupungato', 5565, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(147, 'Malargüe', 5613, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(148, 'Rivadavia', 5562, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(149, 'General Alvear', 5623, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(150, 'Villa Nueva', 5516, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(151, 'Las Compuertas', 5547, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(152, 'San Carlos', 5567, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(153, 'San José del Carril', 5537, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(154, 'Rincón del Indio', 5555, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(155, 'La Consulta', 5568, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(156, 'Parque General San Martín', 5518, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(157, 'El Carrizal', 5520, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(158, 'Tunuyán', 5561, 8, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(159, 'Santa Rosa', 6370, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(160, 'General Alvear', 6070, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(161, 'Toay', 6300, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(162, 'Catriló', 6109, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(163, 'General Pico', 6360, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(164, 'Intendente Alvear', 6343, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(165, 'Macachín', 6316, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(166, 'Realicó', 6150, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(167, 'Santo Tomás', 6332, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(168, 'Victorica', 6338, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(169, 'Rancul', 6307, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(170, 'Pico de Orizaba', 6113, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(171, 'Puelches', 6120, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(172, 'Ceballos', 6351, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(173, 'Chamaico', 6340, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(174, 'Lonquimay', 6176, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(175, 'Rucanelo', 6116, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(176, 'Bernasconi', 6100, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(177, 'Chamanal', 6152, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(178, 'Huantraico', 6095, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(179, 'Rivadavia', 6350, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(180, 'La Maruja', 6118, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(181, 'Puelches', 6349, 9, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(182, 'Carhué', 6465, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(183, 'Guaminí', 6461, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(184, 'Daireaux', 6460, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(185, 'Adolfo Alsina', 6462, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(186, 'Salliqueló', 6463, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(187, 'Pihué', 6466, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(188, 'Pehuajó', 6468, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(189, 'Trenque Lauquen', 6469, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(190, 'General Villegas', 6470, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(191, 'Intendente Alvear', 6471, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(192, 'Trevino', 6482, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(193, 'Banderaló', 6483, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(194, 'Guaminí', 6484, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(195, 'Dorrego', 6485, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(196, 'San Miguel del Monte', 6486, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(197, 'General La Madrid', 6487, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(198, 'Tornquist', 6488, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(199, 'Laprida', 6489, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(200, 'Las Flores', 6490, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(201, 'Azul', 6491, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(202, 'Tandil', 6492, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(203, 'Berazategui', 6493, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(204, 'Zárate', 6494, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(205, 'General Alvear', 6495, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(206, 'General La Madrid', 6496, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(207, 'Castelli', 6497, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(208, 'General Alvear', 6498, 10, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nivel`
--

CREATE TABLE `nivel` (
  `id` int NOT NULL,
  `nivel` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nivel`
--

INSERT INTO `nivel` (`id`, `nivel`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'inactivo', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(2, 'administrador ', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'usuario', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(4, 'programador', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `problematica`
--

CREATE TABLE `problematica` (
  `id` int NOT NULL,
  `nombre` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `problematica`
--

INSERT INTO `problematica` (`id`, `nombre`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Ausencia del adulto responsable', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(3, 'Maltrato', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(4, 'Negligencia', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(5, 'COVID 19', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(6, 'Abuso sexual', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(7, 'Explotacion', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(8, 'Falta de acceso a servicios', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(9, 'Discriminacion/Violencia institucional', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(10, 'Identidad', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(11, 'Responsabilidad penal juvenil', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(12, 'Consulta juridicas', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(13, 'Salud', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(15, 'Medidas de abrigo', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL),
(16, 'Otros', '2024-10-24 01:59:55', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `provincia`
--

CREATE TABLE `provincia` (
  `id` int NOT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `provincia`
--

INSERT INTO `provincia` (`id`, `nombre`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Buenos Aires', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(2, 'Catamarca', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'Chaco', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(4, 'Chubut', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(5, 'Córdoba', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(6, 'Corrientes', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(7, 'Entre Ríos', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(8, 'Formosa', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(9, 'Jujuy', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(10, 'La Pampa', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(11, 'La Rioja', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(12, 'Mendoza', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(13, 'Misiones', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(14, 'Neuquén', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(15, 'Río Negro', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(16, 'Salta', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(17, 'San Juan', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(18, 'San Luis', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(19, 'Santa Cruz', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(20, 'Santa Fe', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(21, 'Santiago del Estero', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(22, 'Tierra del Fuego', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(23, 'Tucumán', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `referente_familiar`
--

CREATE TABLE `referente_familiar` (
  `id` int NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `edad` int DEFAULT NULL,
  `estado_civil` varchar(20) DEFAULT NULL,
  `representante` tinyint(1) NOT NULL,
  `direccion` varchar(20) NOT NULL,
  `relacion` varchar(20) DEFAULT NULL,
  `id_localidad` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `referente_familiar`
--

INSERT INTO `referente_familiar` (`id`, `nombre`, `apellido`, `telefono`, `dni`, `edad`, `estado_civil`, `representante`, `direccion`, `relacion`, `id_localidad`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(25, 'MARICE', 'BALBUENA', '3364016433', '26048428', 50, 'SOLTERO', 1, 'Belgrano 1061', 'madre', 5, '2024-10-24 06:27:06', NULL, NULL, '2024-10-24 06:27:06', NULL),
(26, 'Maria Celeste', 'Coceres', '3364518111', '30293579', 36, 'SOLTERO', 1, 'Belgrano 1061', 'madre', 5, '2024-10-24 06:33:08', NULL, NULL, '2024-10-24 06:33:08', NULL),
(27, 'JOHANA MICAELA', 'ZANZO', '3364291017', '20876540', 36, 'CASADO', 1, 'MORIDANI 1260', 'madre', 5, '2024-10-24 06:38:36', NULL, NULL, '2024-10-24 06:38:36', NULL),
(28, 'JESICA', 'SANCHEZ', '3364016431', '33722418', 36, 'SOLTERO', 1, 'Cavalli', 'madre', 5, '2024-10-24 07:08:00', NULL, NULL, '2024-10-24 07:08:00', NULL),
(29, 'monica', 'peralta', '3364618815', '28976915', 50, 'CASADO', 1, 'irigoyen 1805', 'madre', 5, '2024-10-24 07:36:56', NULL, NULL, '2024-10-24 07:36:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registros_eliminados`
--

CREATE TABLE `registros_eliminados` (
  `id` bigint UNSIGNED NOT NULL,
  `tabla` varchar(255) NOT NULL,
  `registro` json NOT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NOT NULL,
  `motivo` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `registros_eliminados`
--

INSERT INTO `registros_eliminados` (`id`, `tabla`, `registro`, `deleted_by`, `deleted_at`, `motivo`, `created_at`, `updated_at`) VALUES
(1, 'encargado', '{\"id\": 2, \"dni\": \"465465\", \"nombre\": \"nombre\", \"apellido\": \"apellido\", \"telefono\": \"65456465\", \"direccion\": \"direccion123\", \"created_at\": \"2024-10-23T02:26:43.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2024-10-23T02:26:43.000000Z\", \"updated_by\": null, \"id_localidad\": 2}', 1, '2024-10-23 05:27:02', 'prueba', '2024-10-23 05:27:02', '2024-10-23 05:27:02'),
(2, 'problematica', '{\"id\": 5, \"nombre\": \"nose\", \"created_at\": \"2024-10-23T03:07:27.000000Z\", \"deleted_at\": null, \"deleted_by\": null, \"updated_at\": \"2024-10-23T03:07:27.000000Z\", \"updated_by\": null}', 3, '2024-10-23 06:07:40', 'nose', '2024-10-23 06:07:40', '2024-10-23 06:07:40');

-- --------------------------------------------------------

--
-- Table structure for table `sub_problematica`
--

CREATE TABLE `sub_problematica` (
  `id` int NOT NULL,
  `nombre` varchar(600) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_problematica` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_problematica`
--

INSERT INTO `sub_problematica` (`id`, `nombre`, `id_problematica`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Progenitor/a privado de libertad', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(3, 'Progenitor con problematica de salud', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(4, 'Progenitor/a con mediante de prot.excepcional', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(5, 'Abandono por parte del guardador', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(6, 'Progenitora victima de femicidio', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(7, 'Niño hallado en la via publica', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(8, 'Bebe hallado en via publica', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(9, 'Madre decide der bebe en adopicion', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(10, 'Situacion de calle', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(11, 'Progenitor/a fallecido/s', 1, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(12, 'Fisico por parte de adulto/s responsable', 3, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(13, 'Fisico entre pares', 3, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(14, 'Psicologico hacia el NNoA', 3, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(15, 'NNoA victima de violencia de genero a su madre', 3, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(16, 'NNoA victima violencia de genero', 3, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(17, 'Negligencia', 4, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(18, 'Intrafamiliar del padre', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(19, 'Intrafamiliar de la madre', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(20, 'Intrafamiliar de la pareja de la madre', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(21, 'Intrafamiliar del abuelo', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(22, 'Intrafamiliar del hermano', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(23, 'Intrafamiliar del tio/a', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(24, 'Intrafamiliar por parte de otro/a', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(25, 'Intrafamiliar se desconoce perpetroador', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(26, 'por parte de referente comunitario', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(27, 'Extrafamiliar', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(28, 'Sexting', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(29, 'Grooming o ciberacoso', 6, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(30, 'Sexual sin calificacion de trata', 7, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(31, 'sexual con calificacion de trata', 7, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(32, 'Laboral sin calificacion de trata', 7, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(33, 'laboral con calificacion de trata', 7, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(34, 'Acceso a seguridad social', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(35, ' Educacion / desercion', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(36, 'Ecucacion / dificultades de acceso', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(37, 'Alimentacion', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(38, 'Vivienda / inminente desalojo', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(39, 'Vivienda / vivienda inadecuada', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(40, 'Vivienda / familia en situacion de calle', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(41, 'Integracion social/desarrollo competencia laboral', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(42, 'Integracion social / recreacion, cultura, deporte', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(43, 'Niños/as en contexto de encierro', 8, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(44, 'Seguridad', 9, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(45, ' Educacion', 9, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(46, 'Salud', 9, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(47, 'Poder judicial', 9, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(48, 'Organismo o dispositivos de proteccion ', 9, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(49, 'Inscripcion ', 10, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(50, 'Documentacion', 10, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(51, 'Genero', 10, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(52, 'Origen', 10, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(53, 'ART.63 LEY 13.634 (no publico)', 11, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(54, 'ART.63 LEY 13.634 (punible c/medida)', 11, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(55, 'Consulta juridicas', 12, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(56, 'Autolesion - intento de suicidio', 13, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(57, 'Consumo problematica de sustancias (adicciones)', 13, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(58, 'Mental', 13, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(59, 'Discapacidad', 13, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(60, 'Plan enia', 13, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(61, ' Med. de abrigo en institución', 15, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(62, 'Med. ampliada 60 días', 15, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(63, 'Med. ampliada 180 días', 15, '2024-10-24 02:02:08', NULL, NULL, NULL, NULL),
(64, 'SERVICIOS-EDUCACION', 8, '2024-10-24 03:07:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(80) NOT NULL,
  `nivel_id` int NOT NULL,
  `aprobado` varchar(2) DEFAULT NULL,
  `email` varchar(50) NOT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nivel_id`, `aprobado`, `email`, `nombre`, `apellido`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', '$2y$12$RWjcjGxeuR2x0bmGcWhcKuRYOrWK.mSDardJr3V7N35PjhKLun8Q2', 2, '1', 'admin@gmial.com', 'admin', 'admin', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(2, 'usuario', '$2y$12$7sDQh8xm0VXIz3aqGBs/O.D3Bw.JlctzBkrMKM/WAcLWHkhpc.Voq', 3, '1', 'usuario@gmail.com', 'usuario', 'usuario', '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'programador', '$2y$12$a0OKtYUeCg5X8H0IHJmqj.uwDUuOTM5rcOmZiqB79xaARlOyC9Jym', 4, '1', 'programador@gmail.com', 'raulelprogramador', 'apellido', '2024-10-23 02:41:32', NULL, NULL, NULL, NULL),
(4, 'prueba', '$2y$12$touH/GOvEsVvZRhEThxqn.MONLzntAVVVd43BofBZanH//Lhm134m', 1, NULL, 'pruebas@gmail.com', 'pruebas', 'pruebas2', '2024-10-23 03:32:58', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barrio`
--
ALTER TABLE `barrio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_barrio_localidad` (`id_localidad`);

--
-- Indexes for table `cud`
--
ALTER TABLE `cud`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_cud` (`numero_cud`);

--
-- Indexes for table `encargado`
--
ALTER TABLE `encargado`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_encargado_localidad` (`id_localidad`);

--
-- Indexes for table `legajo`
--
ALTER TABLE `legajo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_encargado` (`id_encargado`),
  ADD KEY `fk_legajo_referente` (`id_referente_familiar`),
  ADD KEY `fk_cud` (`id_cud`),
  ADD KEY `fk_barrio` (`id_barrio`),
  ADD KEY `fk_problematica` (`id_problematica`),
  ADD KEY `fk_localidad` (`id_localidad`),
  ADD KEY `fk_sub_problematica` (`id_sub`);

--
-- Indexes for table `localidad`
--
ALTER TABLE `localidad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_localidad_provincia` (`id_provincia`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nivel`
--
ALTER TABLE `nivel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `problematica`
--
ALTER TABLE `problematica`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `provincia`
--
ALTER TABLE `provincia`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_referente_localidad` (`id_localidad`);

--
-- Indexes for table `registros_eliminados`
--
ALTER TABLE `registros_eliminados`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sub_problematica_problematica` (`id_problematica`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_users` (`nivel_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barrio`
--
ALTER TABLE `barrio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `cud`
--
ALTER TABLE `cud`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `encargado`
--
ALTER TABLE `encargado`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `legajo`
--
ALTER TABLE `legajo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `localidad`
--
ALTER TABLE `localidad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=471;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `problematica`
--
ALTER TABLE `problematica`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `provincia`
--
ALTER TABLE `provincia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `registros_eliminados`
--
ALTER TABLE `registros_eliminados`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barrio`
--
ALTER TABLE `barrio`
  ADD CONSTRAINT `fk_barrio_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`);

--
-- Constraints for table `encargado`
--
ALTER TABLE `encargado`
  ADD CONSTRAINT `fk_encargado_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`);

--
-- Constraints for table `legajo`
--
ALTER TABLE `legajo`
  ADD CONSTRAINT `fk_barrioo` FOREIGN KEY (`id_barrio`) REFERENCES `barrio` (`id`),
  ADD CONSTRAINT `fk_cud` FOREIGN KEY (`id_cud`) REFERENCES `cud` (`id`),
  ADD CONSTRAINT `fk_encargado` FOREIGN KEY (`id_encargado`) REFERENCES `encargado` (`id`),
  ADD CONSTRAINT `fk_legajo_referente` FOREIGN KEY (`id_referente_familiar`) REFERENCES `referente_familiar` (`id`),
  ADD CONSTRAINT `fk_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`),
  ADD CONSTRAINT `fk_problematica` FOREIGN KEY (`id_problematica`) REFERENCES `problematica` (`id`),
  ADD CONSTRAINT `fk_sub_problematica` FOREIGN KEY (`id_sub`) REFERENCES `sub_problematica` (`id`);

--
-- Constraints for table `localidad`
--
ALTER TABLE `localidad`
  ADD CONSTRAINT `fk_localidad_provinciaa` FOREIGN KEY (`id_provincia`) REFERENCES `provincia` (`id`);

--
-- Constraints for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  ADD CONSTRAINT `fk_referente_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`);

--
-- Constraints for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  ADD CONSTRAINT `fk_sub_problematica_problematica` FOREIGN KEY (`id_problematica`) REFERENCES `problematica` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users` FOREIGN KEY (`nivel_id`) REFERENCES `nivel` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
