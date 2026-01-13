-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 03, 2024 at 11:46 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE registros_eliminados (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tabla VARCHAR(255) NOT NULL,               -- Nombre de la tabla de origen
    registro JSON NOT NULL,                     -- Datos del registro eliminado en formato JSON
    deleted_by BIGINT UNSIGNED DEFAULT NULL,   -- ID del usuario que eliminó el registro
    deleted_at TIMESTAMP NOT NULL,              -- Fecha de eliminación
    motivo TEXT NOT NULL,                       -- Motivo de la eliminación
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Fecha de creación
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -- Fecha de actualización
);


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
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL, -- Usuario que editó
  `deleted_by` int DEFAULT NULL, -- Usuario que eliminó
  `updated_at` timestamp NULL DEFAULT NULL, -- Última actualización
  `deleted_at` timestamp NULL DEFAULT NULL  -- Eliminación suave
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barrio`
--

INSERT INTO `barrio` (`id`, `nombre`, `id_localidad`) VALUES
(1, 'Santa Teresita', 5),
(2, 'Las Mellizas', 5),
(3, 'Azopardo', 5),
(4, 'Yaguaron', 5),
(5, 'San Jorge', 5),
(6, 'Castelli', 5),
(7, 'San Martin', 5),
(8, 'Suizo', 5),
(9, 'Parque Norte', 5),
(10, 'Parque Sarmiento', 5),
(11, '25 de Mayo', 5),
(12, 'Santa Clara', 5),
(13, 'Moreno', 5),
(14, 'Bola de Oro', 5),
(15, 'San Cayetano', 5),
(16, 'Prado Espanol', 5),
(17, 'Alto Verde', 5),
(18, 'San Pablo', 5),
(19, 'La Loma', 5),
(20, 'Guena', 5),
(21, 'Asonia', 5),
(22, 'Fraga', 5),
(23, 'Martinez', 5),
(24, 'Lares', 5),
(25, 'Jose Ingenieros', 5),
(26, '14 de Abril', 5),
(27, 'Urquiza', 5),
(28, 'Don Bosco', 5),
(29, 'Obrero', 5),
(30, 'Cavalli', 5),
(31, 'Padre D amico', 5),
(32, 'Quimica', 5),
(33, 'Belgrano', 5),
(34, 'San Isidro', 5),
(35, 'Ponce de Leon', 5),
(36, 'Saavedra', 5),
(37, 'Los Fresnos', 5),
(38, 'Alcoholera', 5),
(39, 'Astul Urquiaga', 5),
(40, 'Super Usina', 5),
(41, 'Golf Club', 5),
(42, 'Oeste', 5),
(43, 'Lanza', 5),
(44, 'Garetto', 5),
(45, 'Evita', 5),
(46, 'Santa Cecilia', 5),
(47, 'Gines Garcia', 5),
(48, 'ITEC', 5),
(49, 'San Francisco', 5),
(50, 'La Florida', 5),
(51, 'Gral. Mosconi', 5),
(52, 'Mitre', 5),
(53, 'Irigoyen', 5),
(54, 'Villa Maria', 5),
(55, 'Los Vinedos', 5),
(56, '12 de Marzo', 5),
(57, 'Don Americo', 5),
(58, 'Parque Cordova', 5),
(59, 'Colombo', 5),
(60, 'Malvinas', 5),
(61, 'Virgen del Rosario', 5),
(62, 'Colombini', 5),
(63, '21 de Septiembre', 5),
(64, 'Las Vinas', 5),
(65, 'Pezzi', 5),
(66, 'Las Flores', 5),
(67, 'Juan XXIII', 5),
(68, 'Del Carmen', 5),
(69, 'Primavera', 5),
(70, 'Ponte', 5),
(71, '17 de Octubre', 5),
(72, 'Los Pinos', 5),
(73, 'Savio', 5),
(74, 'Santa Rosa', 5),
(75, '9 de Julio', 5),
(76, 'Virgen de Lujan', 5),
(77, 'Tripoli', 5),
(78, 'La California', 5),
(79, 'Parque Avamba e', 5),
(80, 'Avamba e', 5),
(81, '7 de Septiembre', 5),
(82, 'San Eduardo', 5),
(83, 'Guemes', 5),
(84, 'Plastiversal', 5),
(85, 'SOMISA', 5),
(86, 'Sironi', 5),
(87, 'Ayres del Sur', 5);

-- --------------------------------------------------------

--
-- Table structure for table `cud`
--

CREATE TABLE `cud` (
  `id` int NOT NULL,
  `numero_cud` varchar(30) NOT NULL unique,
  `provincia` varchar(20) DEFAULT NULL,
  `observaciones` text,
  `vigencia` date DEFAULT NULL,
  `vencimiento` date DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cud`
--

INSERT INTO `cud` (`id`, `numero_cud`, `provincia`, `observaciones`, `vigencia`, `vencimiento`) VALUES
(1, '1', 'Buenos Aires', 'mnse', '2024-04-13', '2025-05-17'),
(2, '2', 'Buenos Aires', 'mnse', '2024-04-13', '2025-05-17'),
(3, '3', 'Buenos Aires', 'mnse', '2024-04-13', '2025-05-17'),
(4, '4', 'Buenos Aires', 'nie', '2024-05-06', '2025-10-12'),
(5, '5', 'Buenos Aires', 'aslpa', '2024-04-12', '2025-10-25'),
(6, '6', 'Buenos Aires', 'queoepepe', '2024-05-04', '2025-03-12'),
(7, '7', 'Buenos Aires', 'jjfj', '2024-03-12', '2025-02-12'),
(8, '8', 'Buenos Aires', 'kikikiiik', '2024-03-12', '2025-07-16'),
(9, '9', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(10, '10', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(11, '11', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(12, '12', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(13, '13', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(14, '14', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(15, '15', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(16, '16', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(17, '17', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(18, '18', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(19, '19', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(20, '20', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(21, '21', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(22, '22', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(23, '23', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(24, '24', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(25, '25', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(26, '26', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(27, '27', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(28, '28', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(29, '29', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(30, '30', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(31, '31', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(32, '32', 'Buenos Aires', 'nose', '2024-01-13', '2025-04-04'),
(33, '33', 'Buenos Aires', 'kjjj', '2024-03-12', '2025-03-23'),
(34, '34', 'Buenos Aires', 'kjjj', '2024-03-12', '2025-03-23'),
(35, '35', 'Buenos Aires', 'kjjj', '2024-03-12', '2025-03-23'),
(36, '36', 'Buenos Aires', 'kjjj', '2024-03-12', '2025-03-23');

-- --------------------------------------------------------

--
-- Table structure for table `encargado`
--

CREATE TABLE `encargado` (
  `id` int NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `dni` varchar(15) NOT NULL unique,
  `telefono` varchar(30) NOT NULL,
  `direccion` varchar(100) NOT NULL,
  `id_localidad` int NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_by` INT NULL,
    `deleted_by` INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


--
-- Dumping data for table `encargado`
--

INSERT INTO `encargado` (`id`, `nombre`, `apellido`, `dni`, `telefono`, `direccion`, `id_localidad`) VALUES
(1, 'raul', 'robertoraul', '4519430', '3364016434', 'savio13', 5);

-- --------------------------------------------------------

--
-- Table structure for table `legajo`
--

CREATE TABLE `legajo` (
  `id` int NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `dni` varchar(15) NOT NULL unique,
  `fecha_ingreso` date NOT NULL,
  `motivo_ingreso` text NOT NULL,
  `id_referente_familiar` int DEFAULT NULL,
  `id_encargado` int NOT NULL,
  `id_localidad` int NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `direccion` varchar(70) NOT NULL,
  `id_barrio` int DEFAULT NULL,
  `id_cud` int NOT NULL,
  `id_problematica` int NOT NULL,
  `id_sub` int DEFAULT NULL,
  `numero` int NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `legajo`
--

INSERT INTO `legajo` (`id`, `nombre`, `apellido`, `dni`, `fecha_ingreso`, `motivo_ingreso`, `id_referente_familiar`, `id_encargado`, `id_localidad`, `fecha_nacimiento`, `direccion`, `id_barrio`, `id_cud`, `id_problematica`, `id_sub`, `numero`) VALUES
(1, 'leila', 'galiano', '41312456', '2018-03-12', 'ni idea reyyyyyyyyyyyyy', 17, 1, 5, '2008-03-12', 'snsna', 12, 32, 4, 1, 12),
(2, 'leila', 'galiano', '45319340', '2015-03-12', 'noselllll', 18, 1, 5, '2003-03-12', 'aromos', 1, 36, 4, NULL, 12);

-- --------------------------------------------------------

--
-- Table structure for table `localidad`
--

CREATE TABLE `localidad` (
  `id` int NOT NULL,
  `nombre` varchar(60) DEFAULT NULL,
  `codigo_postal` int NOT NULL,
  `id_provincia` int DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `localidad`
-- --
INSERT INTO `localidad` (`id`, `nombre`, `codigo_postal`, `id_provincia`) VALUES
(2, 'La Plata', 1900, 1),
(3, 'Mar del Plata', 7601, 1),
(4, 'Bahía Blanca', 8000, 1),
(5, 'San Nicolás de los Arroyos', 2900, 1),
(6, 'Tandil', 7000, 1),
(7, 'Olavarría', 7400, 1),
(8, 'Junín', 6000, 1),
(9, 'Pergamino', 2700, 1),
(10, 'San Isidro', 1642, 1),
(11, 'Luján', 6700, 1),
(12, 'Zárate', 2800, 1),
(13, 'Campana', 2804, 1),
(14, 'General Pueyrredón', 7600, 1),
(15, 'La Matanza', 1702, 1),
(16, 'San Fernando', 1646, 1),
(17, 'Tres de Febrero', 1651, 1),
(18, 'San Miguel', 1663, 1),
(19, 'Lomas de Zamora', 1832, 1),
(20, 'Quilmes', 1879, 1),
(21, 'Avellaneda', 1870, 1),
(22, 'Berazategui', 1884, 1),
(23, 'Ituzaingó', 1714, 1),
(24, 'Morón', 1708, 1),
(25, 'Florencio Varela', 1888, 1),
(26, 'San Martín', 1650, 1),
(27, 'Vicente López', 1638, 1),
(28, 'San Fernando del Valle de Catamarca', 4700, 2),
(29, 'Ramallo', 2915, 1),
(30, 'Andalgalá', 4740, 2),
(31, 'Belén', 4750, 2),
(32, 'Tinogasta', 5340, 2),
(33, 'Santa María', 4742, 2),
(34, 'Fiambalá', 4733, 2),
(35, 'La Merced', 4753, 2),
(36, 'Aconquija', 4741, 2),
(37, 'San José', 4701, 2),
(38, 'Saujil', 5335, 2),
(39, 'Pomán', 4724, 2),
(40, 'Capayán', 4722, 2),
(41, 'Valle Viejo', 4718, 2),
(42, 'Ancasti', 4747, 2),
(43, 'El Rodeo', 4730, 2),
(44, 'Los Altos', 4709, 2),
(45, 'Puerta de Corral Quemado', 4745, 2),
(46, 'La Puerta', 4703, 2),
(47, 'Resistencia', 3500, 3),
(48, 'Barranqueras', 3503, 3),
(49, 'Fontana', 3506, 3),
(50, 'Presidencia Roque Sáenz Peña', 3700, 3),
(51, 'Villa Ángela', 3541, 3),
(52, 'Charata', 3730, 3),
(53, 'Machagai', 3708, 3),
(54, 'Las Breñas', 3722, 3),
(55, 'Quitilipi', 3540, 3),
(56, 'Tres Isletas', 3535, 3),
(57, 'General Pinedo', 3703, 3),
(58, 'La Leonesa', 3511, 3),
(59, 'Puerto Tirol', 3519, 3),
(60, 'Colonia Benítez', 3513, 3),
(61, 'Puerto Vilelas', 3507, 3),
(62, 'Margarita Belén', 3505, 3),
(63, 'General San Martín', 3542, 3),
(64, 'San Bernardo', 3706, 3),
(65, 'Juan José Castelli', 3705, 3),
(66, 'Coronel Du Graty', 3724, 3),
(67, 'Comodoro Rivadavia', 9000, 4),
(68, 'Puerto Madryn', 9120, 4),
(69, 'Trelew', 9100, 4),
(70, 'Rawson', 9103, 4),
(71, 'Esquel', 9200, 4),
(72, 'Gaiman', 9105, 4),
(73, 'Trevelin', 9203, 4),
(74, 'Dolavon', 9101, 4),
(75, 'Rada Tilly', 9001, 4),
(76, 'Sarmiento', 9005, 4),
(77, 'Lago Puelo', 9211, 4),
(78, 'Río Mayo', 9011, 4),
(79, 'Río Senguer', 9017, 4),
(80, 'Gobernador Costa', 9221, 4),
(81, 'Paso de Indios', 9023, 4),
(82, 'Córdoba', 5000, 5),
(83, 'Villa María', 5900, 5),
(84, 'Río Cuarto', 5800, 5),
(85, 'San Francisco', 2400, 5),
(86, 'Jesús María', 5220, 5),
(87, 'Villa Carlos Paz', 5152, 5),
(88, 'La Falda', 5172, 5),
(89, 'Cosquín', 5166, 5),
(90, 'Alta Gracia', 5186, 5),
(91, 'Bell Ville', 2550, 5),
(92, 'Villa Allende', 5105, 5),
(93, 'Rio Tercero', 5850, 5),
(94, 'Villa Dolores', 5870, 5),
(95, 'Río Ceballos', 5111, 5),
(96, 'Arroyito', 2440, 5),
(97, 'Mina Clavero', 5889, 5),
(98, 'Villa General Belgrano', 5194, 5),
(99, 'Marcos Juárez', 2580, 5),
(100, 'Corrientes', 3400, 6),
(101, 'Goya', 3450, 6),
(102, 'Mercedes', 3471, 6),
(103, 'Ituzaingó', 3302, 6),
(104, 'Santo Tomé', 3340, 6),
(105, 'Curuzú Cuatiá', 3470, 6),
(106, 'Bella Vista', 3452, 6),
(107, 'Esquina', 3229, 6),
(108, 'Empedrado', 3416, 6),
(109, 'Monte Caseros', 3220, 6),
(110, 'Saladas', 3451, 6),
(111, 'Virasoro', 3342, 6),
(112, 'San Lorenzo', 3425, 6),
(113, 'La Cruz', 3226, 6),
(114, 'Paso de los Libres', 3230, 6),
(115, 'Alvear', 3424, 6),
(116, 'San Luis del Palmar', 3407, 6),
(117, 'Berón de Astrada', 3414, 6),
(118, 'Paraná', 3100, 7),
(119, 'Concordia', 3200, 7),
(120, 'Gualeguaychú', 2821, 7),
(121, 'Gualeguay', 2820, 7),
(122, 'Victoria', 3153, 7),
(123, 'Villaguay', 3240, 7),
(124, 'La Paz', 3190, 7),
(125, 'Colón', 3280, 7),
(126, 'Federal', 3181, 7),
(127, 'Chajarí', 3228, 7),
(128, 'Diamante', 3105, 7),
(129, 'San José', 3283, 7),
(130, 'Crespo', 3116, 7),
(131, 'Ramírez', 3113, 7),
(132, 'Rosario del Tala', 3170, 7),
(133, 'San Justo', 3195, 7),
(134, 'Pueblo Belgrano', 3180, 7),
(135, 'Pueblo General Alvear', 3175, 7),
(136, 'Salto', 3224, 7),
(137, 'Mendoza', 5500, 8),
(138, 'San Rafael', 5600, 8),
(139, 'Godoy Cruz', 5501, 8),
(140, 'Luján de Cuyo', 5505, 8),
(141, 'Guaymallén', 5519, 8),
(142, 'Las Heras', 5502, 8),
(143, 'Maipú', 5515, 8),
(144, 'Junín', 5512, 8),
(145, 'San Martín', 5560, 8),
(146, 'Tupungato', 5565, 8),
(147, 'Malargüe', 5613, 8),
(148, 'Rivadavia', 5562, 8),
(149, 'General Alvear', 5623, 8),
(150, 'Villa Nueva', 5516, 8),
(151, 'Las Compuertas', 5547, 8),
(152, 'San Carlos', 5567, 8),
(153, 'San José del Carril', 5537, 8),
(154, 'Rincón del Indio', 5555, 8),
(155, 'La Consulta', 5568, 8),
(156, 'Parque General San Martín', 5518, 8),
(157, 'El Carrizal', 5520, 8),
(158, 'Tunuyán', 5561, 8),
(159, 'Santa Rosa', 6370, 9),
(160, 'General Alvear', 6070, 9),
(161, 'Toay', 6300, 9),
(162, 'Catriló', 6109, 9),
(163, 'General Pico', 6360, 9),
(164, 'Intendente Alvear', 6343, 9),
(165, 'Macachín', 6316, 9),
(166, 'Realicó', 6150, 9),
(167, 'Santo Tomás', 6332, 9),
(168, 'Victorica', 6338, 9),
(169, 'Rancul', 6307, 9),
(170, 'Pico de Orizaba', 6113, 9),
(171, 'Puelches', 6120, 9),
(172, 'Ceballos', 6351, 9),
(173, 'Chamaico', 6340, 9),
(174, 'Lonquimay', 6176, 9),
(175, 'Rucanelo', 6116, 9),
(176, 'Bernasconi', 6100, 9),
(177, 'Chamanal', 6152, 9),
(178, 'Huantraico', 6095, 9),
(179, 'Rivadavia', 6350, 9),
(180, 'La Maruja', 6118, 9),
(181, 'Puelches', 6349, 9),
(182, 'Carhué', 6465, 10),
(183, 'Guaminí', 6461, 10),
(184, 'Daireaux', 6460, 10),
(185, 'Adolfo Alsina', 6462, 10),
(186, 'Salliqueló', 6463, 10),
(187, 'Pihué', 6466, 10),
(188, 'Pehuajó', 6468, 10),
(189, 'Trenque Lauquen', 6469, 10),
(190, 'General Villegas', 6470, 10),
(191, 'Intendente Alvear', 6471, 10),
(192, 'Trevino', 6482, 10),
(193, 'Banderaló', 6483, 10),
(194, 'Guaminí', 6484, 10),
(195, 'Dorrego', 6485, 10),
(196, 'San Miguel del Monte', 6486, 10),
(197, 'General La Madrid', 6487, 10),
(198, 'Tornquist', 6488, 10),
(199, 'Laprida', 6489, 10),
(200, 'Las Flores', 6490, 10),
(201, 'Azul', 6491, 10),
(202, 'Tandil', 6492, 10),
(203, 'Berazategui', 6493, 10),
(204, 'Zárate', 6494, 10),
(205, 'General Alvear', 6495, 10),
(206, 'General La Madrid', 6496, 10),
(207, 'Castelli', 6497, 10),
(208, 'General Alvear', 6498, 10);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nivel`
--

CREATE TABLE `nivel` (
  `id` int NOT NULL,
  `nivel` varchar(20) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nivel`
--

INSERT INTO `nivel` (`id`, `nivel`) VALUES
(1, 'inactivo'),
(2, 'administrador '),
(3, 'usuario'),
(4, 'programador');

-- --------------------------------------------------------

--
-- Table structure for table `problematica`
--

CREATE TABLE `problematica` (
  `id` int NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `problematica`
--

INSERT INTO `problematica` (`id`, `nombre`) VALUES
(1, 'ASI'),
(2, 'Grooming'),
(3, 'Maltrato'),
(4, 'aspeil');

-- --------------------------------------------------------

--
-- Table structure for table `provincia`
--

CREATE TABLE `provincia` (
  `id` int NOT NULL,
  `nombre` varchar(30) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `provincia`
--

INSERT INTO `provincia` (`id`, `nombre`) VALUES
(1, 'Buenos Aires'),
(2, 'Catamarca'),
(3, 'Chaco'),
(4, 'Chubut'),
(5, 'Córdoba'),
(6, 'Corrientes'),
(7, 'Entre Ríos'),
(8, 'Formosa'),
(9, 'Jujuy'),
(10, 'La Pampa'),
(11, 'La Rioja'),
(12, 'Mendoza'),
(13, 'Misiones'),
(14, 'Neuquén'),
(15, 'Río Negro'),
(16, 'Salta'),
(17, 'San Juan'),
(18, 'San Luis'),
(19, 'Santa Cruz'),
(20, 'Santa Fe'),
(21, 'Santiago del Estero'),
(22, 'Tierra del Fuego'),
(23, 'Tucumán');

-- --------------------------------------------------------

--
-- Table structure for table `referente_familiar`
--

CREATE TABLE `referente_familiar` (
  `id` int NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `dni` varchar(15) NOT NULL unique,
  `edad` int DEFAULT NULL,
  `estado_civil` varchar(20) DEFAULT NULL,
  `representante` tinyint(1) NOT NULL,
  `direccion` varchar(20) NOT NULL,
  `relacion` varchar(20) DEFAULT NULL,
  `id_localidad` int NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `referente_familiar`
--

INSERT INTO `referente_familiar` (`id`, `nombre`, `apellido`, `telefono`, `dni`, `edad`, `estado_civil`, `representante`, `direccion`, `relacion`, `id_localidad`) VALUES
(1, 'hernan', 'hernene', '3364016434', '45319341', 34, 'soltera', 1, 'pedor', 'abuela', 5),
(2, 'nicols', 'lopezj', '3364016434', '45319340', 77, 'soltera', 1, 'pedor', 'abuela', 5),
(3, 'lauri', 'lopez', '3364016434', '45319342', 66, 'soltera', 1, 'pedor', 'abuela', 5),
(4, 'monica', 'peralta', '3364016434', '45319343', 34, 'soltera', 1, 'andresiv', 'abuela', 5),
(5, 'lauri', 'lopez', '3364016434', '45319344', 89, 'soltera', 1, 'aromos', 'abuela', 5),
(6, 'lauri', 'lopez', '3364016434', '45319345', 89, 'soltera', 1, 'aromos', 'abuela', 5),
(7, 'monica', 'lopez', '3364016434', '45319346', 34, 'soltera', 1, 'pedor', 'abuela', 5),
(8, 'monica', 'peralta', '3364016434', '45319347', 34, 'soltera', 1, 'pedor', 'abuela', 5),
(9, 'axela', 'rubit', '3364016434', '45319348', 33, 'soltera', 1, 'pedor', 'abuela', 5),
(10, 'was', 'lopez', '3364016434', '45319349', 55, 'soltera', 1, 'pedor', 'hermana', 5),
(11, 'leila', 'galiano', '3364016434', '45319350', 20, 'soltera', 1, 'pedor', 'abuela', 5),
(12, 'leila', 'galiano', '3364016434', '45319351', 20, 'soltera', 1, 'pedor', 'abuela', 5),
(13, 'arika', 'andres', '33649248', '45319240', 44, 'SOLTERO', 1, 'cde', 'abuela', 5),
(14, 'nosw', 'lopez', '3364016434', '233222', 22, 'soltera', 1, 'pedor2', 'abuela', 5),
(15, 'nosw', 'lopez', '3364016434', '233224', 22, 'soltera', 1, 'pedor2', 'abuela', 5),
(16, 'nosw', 'lopez', '3364016434', '233225', 22, 'soltera', 1, 'pedor2', 'abuela', 5),
(17, 'nosw', 'lopez', '1212', '233226', 22, 'soltera', 1, 'pedor2', 'abuela', 5),
(18, 'lauri', 'lopez', '3364016434', '45319352', 56, 'CASADO', 1, 'iber', 'padre', 5);

-- --------------------------------------------------------

--
-- Table structure for table `sub_problematica`
--

CREATE TABLE `sub_problematica` (
  `id` int NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `id_problematica` int DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_problematica`
--

INSERT INTO `sub_problematica` (`id`, `nombre`, `id_problematica`) VALUES
(1, 'aspireld', 4);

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
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nivel_id`, `aprobado`, `email`, `nombre`, `apellido`) VALUES
(1, 'admin', '$2y$12$RWjcjGxeuR2x0bmGcWhcKuRYOrWK.mSDardJr3V7N35PjhKLun8Q2', 2, '1', 'admin@gmial.com', 'admin', 'admin'),
(2, 'usuario', '$2y$12$7sDQh8xm0VXIz3aqGBs/O.D3Bw.JlctzBkrMKM/WAcLWHkhpc.Voq', 3, '1', 'usuario@gmail.com', 'usuario', 'usuario');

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `encargado`
--
ALTER TABLE `encargado`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_encargado_localidad` (`id_localidad`);

--
-- Indexes for table `legajo`
--
ALTER TABLE `legajo`
  ADD PRIMARY KEY (`id`),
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
  ADD KEY `fk_referente_localidad` (`id_localidad`);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `cud`
--
ALTER TABLE `cud`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `encargado`
--
ALTER TABLE `encargado`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `legajo`
--
ALTER TABLE `legajo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `provincia`
--
ALTER TABLE `provincia`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
