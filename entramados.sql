-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 23, 2026 at 11:54 PM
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
-- Database: `entramados`
--

-- --------------------------------------------------------

--
-- Table structure for table `actas`
--

CREATE TABLE `actas` (
  `id` int NOT NULL,
  `nombre` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_legajo` int NOT NULL,
  `ruta` varchar(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `actas`
--

INSERT INTO `actas` (`id`, `nombre`, `id_legajo`, `ruta`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'cv.pdf', 53, 'pdfs/1767928692_cv.pdf', '2026-01-09 06:18:12', 1, NULL, '2026-01-09 06:18:12', NULL),
(2, 'CV.pdf', 53, 'archivos/1767980127_69613c5ff40e5.pdf', '2026-01-09 20:35:28', NULL, NULL, '2026-01-09 20:35:28', NULL),
(3, 'Curriculum Vitae.pdf', 53, 'archivos/1767995163_6961771b22804.pdf', '2026-01-10 00:46:03', NULL, NULL, '2026-01-10 00:46:03', NULL),
(4, 'ESTADÍSTICAS 2025.pdf', 58, 'archivos/1767999496_696188082e5aa.pdf', '2026-01-10 01:58:16', NULL, NULL, '2026-01-10 01:58:16', NULL),
(5, 'ESTADÍSTICAS 2025.pdf', 58, 'archivos/1767999496_696188082f0aa.pdf', '2026-01-10 01:58:16', NULL, NULL, '2026-01-10 01:58:16', NULL),
(6, 'Curriculum Vitae.pdf', 56, 'archivos/1768067613_6962921d715a9.pdf', '2026-01-10 20:53:33', NULL, NULL, '2026-01-10 20:53:33', NULL),
(7, 'intervencion_28.docx', 58, 'archivos/intervencion_28.docx', '2026-01-13 20:48:01', NULL, NULL, '2026-01-13 20:48:01', NULL),
(8, 'intervencion_29.docx', 60, 'archivos/legajo_60/intervencion_29.docx', '2026-01-16 01:50:09', NULL, NULL, '2026-01-16 01:50:09', NULL),
(9, 'legajo_64.docx', 64, 'archivos/legajo_64/legajo_64.docx', '2026-01-17 20:19:29', NULL, NULL, '2026-01-17 20:19:29', NULL),
(10, 'legajo_66.docx', 66, 'archivos/legajo_66/legajo_66.docx', '2026-01-20 01:36:28', NULL, NULL, '2026-01-20 01:36:28', NULL),
(11, 'intervencion_30.docx', 66, 'archivos/legajo_66/intervencion_30.docx', '2026-01-22 21:27:56', NULL, NULL, '2026-01-22 21:27:56', NULL),
(12, 'legajo_67.docx', 67, 'archivos/legajo_67/legajo_67.docx', '2026-01-22 21:46:43', NULL, NULL, '2026-01-22 21:46:43', NULL),
(13, 'legajo_68.docx', 68, 'archivos/legajo_68/legajo_68.docx', '2026-01-22 21:53:31', NULL, NULL, '2026-01-22 21:53:31', NULL),
(14, 'legajo_69.docx', 69, 'archivos/legajo_69/legajo_69.docx', '2026-01-22 21:56:31', NULL, NULL, '2026-01-22 21:56:31', NULL),
(15, 'legajo_70.docx', 70, 'archivos/legajo_70/legajo_70.docx', '2026-01-24 00:48:41', NULL, NULL, '2026-01-24 00:48:41', NULL),
(16, 'legajo_71.docx', 71, 'archivos/legajo_71/legajo_71.docx', '2026-01-24 02:14:10', NULL, NULL, '2026-01-24 02:14:10', NULL),
(17, 'legajo_72.docx', 72, 'archivos/legajo_72/legajo_72.docx', '2026-01-24 02:16:17', NULL, NULL, '2026-01-24 02:16:17', NULL),
(18, 'legajo_73.docx', 73, 'archivos/legajo_73/legajo_73.docx', '2026-01-24 02:19:55', NULL, NULL, '2026-01-24 02:19:55', NULL),
(19, 'legajo_74.docx', 74, 'archivos/legajo_74/legajo_74.docx', '2026-01-24 02:26:03', NULL, NULL, '2026-01-24 02:26:03', NULL),
(20, 'legajo_75.docx', 75, 'archivos/legajo_75/legajo_75.docx', '2026-01-24 02:39:04', NULL, NULL, '2026-01-24 02:39:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `barrio`
--

CREATE TABLE `barrio` (
  `id` int NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `id_localidad` int NOT NULL,
  `zona_barrio_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `barrio`
--

INSERT INTO `barrio` (`id`, `nombre`, `id_localidad`, `zona_barrio_id`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Santa Teresita', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(2, 'Las Mellizas', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(3, 'Azopardo', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(4, 'Yaguaron', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(5, 'San Jorge', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(6, 'Castelli', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(7, 'San Martin', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(8, 'Suizo', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(9, 'Parque Norte', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(10, 'Parque Sarmiento', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(11, '25 de Mayo', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(12, 'Santa Clara', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(13, 'Moreno', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(14, 'Bola de Oro', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(15, 'San Cayetano', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(16, 'Prado Espanol', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(17, 'Alto Verde', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(18, 'San Pablo', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(19, 'La Loma', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(20, 'Guena', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(21, 'Asonia', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(22, 'Fraga', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(23, 'Martinez', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(24, 'Lares', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(25, 'Jose Ingenieros', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(26, '14 de Abril', 5, 1, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(27, 'Urquiza', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(28, 'Don Bosco', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(29, 'Obrero', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(30, 'Cavalli', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(31, 'Padre D amico', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(32, 'Quimica', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(33, 'Belgrano', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(34, 'San Isidro', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(35, 'Ponce de Leon', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(36, 'Saavedra', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(37, 'Los Fresnos', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(38, 'Alcoholera', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(39, 'Astul Urquiaga', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(40, 'Super Usina', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(41, 'Golf Club', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(42, 'Oeste', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(43, 'Lanza', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(44, 'Garetto', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(45, 'Evita', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(46, 'Santa Cecilia', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(47, 'Gines Garcia', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(48, 'ITEC', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(49, 'San Francisco', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(50, 'La Florida', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(51, 'Gral. Mosconi', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(52, 'Mitre', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(53, 'Irigoyen', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(54, 'Villa Maria', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(55, 'Los Vinedos', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(56, '12 de Marzo', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(57, 'Don Americo', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(58, 'Parque Cordova', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(59, 'Colombo', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(60, 'Malvinas', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(61, 'Virgen del Rosario', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(62, 'Colombini', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(63, '21 de Septiembre', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(64, 'Las Vinas', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(65, 'Pezzi', 5, 3, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(66, 'Las Flores', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(67, 'Juan XXIII', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(68, 'Del Carmen', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(69, 'Primavera', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(70, 'Ponte', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(71, '17 de Octubre', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(72, 'Los Pinos', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(73, 'Savio', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(74, 'Santa Rosa', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(75, '9 de Julio', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(76, 'Virgen de Lujan', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(77, 'Tripoli', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(78, 'La California', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(79, 'Parque Avamba e', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(80, 'Avamba e', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(81, '7 de Septiembre', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(82, 'San Eduardo', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(83, 'Guemes', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(84, 'Plastiversal', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(85, 'SOMISA', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(86, 'Sironi', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(87, 'Ayres del Sur', 5, 2, '2024-10-23 02:25:50', NULL, NULL, NULL, NULL),
(88, 'CENTRO', 5, 4, '2026-01-19 14:28:01', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `causa_penal`
--

CREATE TABLE `causa_penal` (
  `id` int NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `articulo` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `causa_penal`
--

INSERT INTO `causa_penal` (`id`, `nombre`, `articulo`, `created_at`, `updated_at`) VALUES
(1, 'Homicidio simple', 'Art. 79 CP', NULL, NULL),
(2, 'Homicidio agravado', 'Art. 80 CP', NULL, NULL),
(3, 'Homicidio culposo', 'Art. 84 CP', NULL, NULL),
(4, 'Lesiones leves', 'Art. 89 CP', NULL, NULL),
(5, 'Lesiones graves', 'Art. 90 CP', NULL, NULL),
(6, 'Lesiones gravísimas', 'Art. 91 CP', NULL, NULL),
(7, 'Violencia de género', 'Ley 26.485', NULL, NULL),
(8, 'Amenazas', 'Art. 149 bis CP', NULL, NULL),
(9, 'Coacción', 'Art. 149 ter CP', NULL, NULL),
(10, 'Privación ilegítima de la libertad', 'Art. 141 CP', NULL, NULL),
(11, 'Secuestro extorsivo', 'Art. 170 CP', NULL, NULL),
(12, 'Abuso sexual simple', 'Art. 119 CP', NULL, NULL),
(13, 'Abuso sexual agravado', 'Art. 119 CP', NULL, NULL),
(14, 'Corrupción de menores', 'Art. 125 CP', NULL, NULL),
(15, 'Grooming', 'Ley 27.737', NULL, NULL),
(16, 'Explotación sexual', 'Art. 127 CP', NULL, NULL),
(17, 'Trata de personas', 'Ley 26.364', NULL, NULL),
(18, 'Robo simple', 'Art. 164 CP', NULL, NULL),
(19, 'Robo agravado', 'Art. 166 CP', NULL, NULL),
(20, 'Robo con arma', 'Art. 166 inc. 2 CP', NULL, NULL),
(21, 'Hurto', 'Art. 162 CP', NULL, NULL),
(22, 'Hurto agravado', 'Art. 163 CP', NULL, NULL),
(23, 'Daños', 'Art. 183 CP', NULL, NULL),
(24, 'Usurpación', 'Art. 181 CP', NULL, NULL),
(25, 'Estafa', 'Art. 172 CP', NULL, NULL),
(26, 'Defraudación', 'Art. 173 CP', NULL, NULL),
(27, 'Administración fraudulenta', 'Art. 173 inc. 7 CP', NULL, NULL),
(28, 'Falsificación de documento público', 'Art. 292 CP', NULL, NULL),
(29, 'Falsificación de documento privado', 'Art. 296 CP', NULL, NULL),
(30, 'Uso de documento falso', 'Art. 296 CP', NULL, NULL),
(31, 'Tenencia de estupefacientes', 'Ley 23.737', NULL, NULL),
(32, 'Tenencia de estupefacientes para consumo personal', 'Ley 23.737', NULL, NULL),
(33, 'Comercialización de estupefacientes', 'Ley 23.737', NULL, NULL),
(34, 'Tráfico de estupefacientes', 'Ley 23.737', NULL, NULL),
(35, 'Portación ilegal de arma de fuego', 'Ley 20.429', NULL, NULL),
(36, 'Tenencia ilegal de arma de fuego', 'Ley 20.429', NULL, NULL),
(37, 'Disparo de arma de fuego', 'Art. 104 CP', NULL, NULL),
(38, 'Resistencia a la autoridad', 'Art. 239 CP', NULL, NULL),
(39, 'Atentado contra la autoridad', 'Art. 237 CP', NULL, NULL),
(40, 'Desobediencia judicial', 'Art. 239 CP', NULL, NULL),
(41, 'Falso testimonio', 'Art. 275 CP', NULL, NULL),
(42, 'Encubrimiento', 'Art. 277 CP', NULL, NULL),
(43, 'Abandono de persona', 'Art. 106 CP', NULL, NULL),
(44, 'Omisión de auxilio', 'Art. 108 CP', NULL, NULL),
(45, 'Incumplimiento de los deberes de asistencia familiar', 'Ley 13.944', NULL, NULL),
(46, 'Violación de domicilio', 'Art. 150 CP', NULL, NULL),
(47, 'Usurpación de identidad', 'Art. 139 CP', NULL, NULL),
(48, 'Lavado de activos', 'Ley 25.246', NULL, NULL),
(49, 'Evasión tributaria', 'Ley 24.769', NULL, NULL),
(50, 'Delitos informáticos', 'Ley 26.388', NULL, NULL),
(51, 'Acceso indebido a sistema informático', 'Ley 26.388', NULL, NULL),
(52, 'Averiguación de ilícito', NULL, NULL, NULL),
(53, 'Averiguación de paradero', NULL, NULL, NULL),
(54, 'Averiguación de causales de muerte', NULL, NULL, NULL);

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
(69, 'N arg-01-00016643788-20121309-20150708-NQN-223', 'Buenos Aires', 'NN', '2019-06-15', '2022-06-15', '2024-10-24 07:37:46', NULL, NULL, '2024-10-24 07:37:46', NULL),
(70, '8971227121', 'Buenos Aires', 'lala', '2026-01-05', '2026-01-23', '2026-01-17 02:01:36', NULL, NULL, '2026-01-17 02:01:36', NULL),
(71, '13213113', 'Misiones', 'dd', '2026-01-08', '2026-01-27', '2026-01-22 21:46:26', NULL, NULL, '2026-01-22 21:46:26', NULL),
(72, '1231322', 'Buenos Aires', 'qsq', '2026-01-13', '2026-02-04', '2026-01-22 21:51:24', NULL, NULL, '2026-01-22 21:51:24', NULL),
(73, 'aw3131', 'Buenos Aires', 'dqdq', '2025-12-30', '2026-01-05', '2026-01-22 21:56:20', NULL, NULL, '2026-01-22 21:56:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `derivacion`
--

CREATE TABLE `derivacion` (
  `id` int NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `derivacion`
--

INSERT INTO `derivacion` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'PRESENTACION ESPONTANEA', '2026-01-08 12:10:08', NULL),
(2, 'PODER JUDICIAL', '2026-01-08 12:10:08', NULL),
(3, 'SALUD', '2026-01-08 12:10:08', NULL),
(4, 'SALUD-CPA', '2026-01-08 12:10:08', NULL),
(5, 'EDUCACIÓN', '2026-01-08 12:10:08', NULL),
(6, 'SEGURIDAD', '2026-01-08 12:10:08', NULL),
(7, 'OPNyA-CENTRO CERRADO RESP. PENAL JUV.', '2026-01-08 12:10:08', NULL),
(8, 'OPNyA-CENTRO DE REFERENCIA', '2026-01-08 12:10:08', NULL),
(9, 'OPNyA-DIRECCIONES DEL OPNyA', '2026-01-08 12:10:08', NULL),
(10, 'OPNyA-LÍNEA 102(CUIDA NIÑOS)', '2026-01-08 12:10:08', NULL),
(11, 'OPNyA-PROGRAMAS DEL OPNyA', '2026-01-08 12:10:08', NULL),
(12, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-CABA', '2026-01-08 12:10:08', NULL),
(13, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-NACION(CENNAF)', '2026-01-08 12:10:08', NULL),
(14, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-OTRAS PROVINCIAS', '2026-01-08 12:10:08', NULL),
(15, 'ONG', '2026-01-08 12:10:08', NULL),
(16, 'ANSES', '2026-01-08 12:10:08', NULL),
(17, 'PROGRAMA ENVIÓN', '2026-01-08 12:10:08', NULL),
(18, 'DEFENSORÍA DEL NIÑO-DEFENSA DE ABOGADOS', '2026-01-08 12:10:08', NULL),
(19, 'PROGRAMA SOCIO-COMUNITARIO', '2026-01-08 12:10:08', NULL),
(20, 'PROGRAMA MUNICIPAL', '2026-01-08 12:10:08', NULL),
(21, 'PROGRAMA DE CALLE', '2026-01-08 12:10:08', NULL),
(22, 'MINISTERIO DESARROLLO SOCIAL DE LA NACIÓN', '2026-01-08 12:10:08', NULL),
(23, 'MINISTERIO DE TRABAJO PCIA BS. AS.', '2026-01-08 12:10:08', NULL),
(24, 'REGISTRO NAC. DE PERSONAS MENORES EXTRAVIADAS', '2026-01-08 12:10:08', NULL),
(25, 'MIN. DE JUSTICIA Y DD HH DE LA NACION', '2026-01-08 12:10:08', NULL),
(26, 'SECRETARÍA DE DD HH PCIA DE BUENOS AIRES', '2026-01-08 12:10:08', NULL),
(27, 'MINISTERIO DE LA MUJERES, GÉNEROS Y DIVERSIDAD DE LA NACIÓN', '2026-01-08 12:10:08', NULL),
(28, 'DEFENSOR DEL PUEBLO DE LA PCIA DE BUENOS AIRES', '2026-01-08 12:10:08', NULL),
(29, 'MIGRACIONES ', '2026-01-08 12:10:08', NULL),
(30, 'REGISTRO CIVIL', '2026-01-08 12:10:08', NULL),
(31, 'MUNICIPIO', '2026-01-08 12:10:08', NULL),
(32, 'SERVICIO PENITENCIARIO', '2026-01-08 12:10:08', NULL),
(33, 'MINISTERIO DE DESARROLLO SOCIAL PCIA DE BS. AS.', '2026-01-08 12:10:08', NULL),
(34, 'CAVAJ(CENTRO DE ASISTENCIA A VICTIMAS Y ACCESO A JUSTICIA)', '2026-01-08 12:10:08', NULL),
(35, 'MINISTERIO DE LAS MUJERES, POLÍTICAS DE GENERO Y DIVERSIDAD SEXUAL PCIA BS. AS.', '2026-01-08 12:10:08', NULL),
(36, 'OPISU(ORGANISMO PCIAL INTEGRACIO SOCIAL Y URBANA)', '2026-01-08 12:10:08', NULL),
(37, 'OFICINA DE VIOLENCIA DOMÉSTICA DE LA CORTE SUPREMA DE LA NACIÓN(OVB)', '2026-01-08 12:10:08', NULL);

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
(2, 'Lola', 'Perez', '41372891', '3364396741', 'Belgrano 1078', 5, '2024-10-24 01:47:30', '2025-12-29 18:20:31', '2025-12-29 18:20:31', 1, 1),
(3, 'Juana', 'Lopez', '43526891', '3364295718', 'Guemes 147', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(4, 'Martin', 'Sur', '47852439', '3364789574', 'Chopin 150', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(5, 'Alex', 'Lopes', '39545762', '3364527892', 'Eva Perón 185', 5, '2024-10-24 01:47:30', '2024-10-24 01:47:30', NULL, NULL, NULL),
(6, 'Luciana', 'Valles', '29897659', '3364016437', 'Belgrano 216', 5, '2024-10-24 05:35:18', '2024-10-24 05:35:18', NULL, NULL, NULL),
(7, 'Victoria', 'Giannelli', '29897657', '3364016438', 'Belgrano 213', 5, '2024-10-24 06:02:18', '2024-10-24 06:02:18', NULL, NULL, NULL),
(8, 'Italo', 'Botteri', '20459427', '336401643675', 'Urquiza 222', 5, '2024-10-24 06:04:44', '2024-10-24 06:04:44', NULL, NULL, NULL),
(9, 'Juan Segundo', 'Cian', '45032239', '03364318066', 'Almafuerte 748', 5, '2025-11-27 18:10:52', '2025-11-27 18:10:52', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genero`
--

CREATE TABLE `genero` (
  `id` int NOT NULL,
  `descripcion` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `genero`
--

INSERT INTO `genero` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'HOMBRE', NULL, '2026-01-17 04:06:28'),
(2, 'MUJER', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `intervenciones`
--

CREATE TABLE `intervenciones` (
  `id` int NOT NULL,
  `fecha` date DEFAULT NULL,
  `tipo_intervencion_id` int DEFAULT NULL,
  `legajo_id` int NOT NULL,
  `derivacion_id` int DEFAULT NULL,
  `problematica_id` int DEFAULT NULL,
  `sub_problematica_id` int DEFAULT NULL,
  `descripcion` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `intervenciones`
--

INSERT INTO `intervenciones` (`id`, `fecha`, `tipo_intervencion_id`, `legajo_id`, `derivacion_id`, `problematica_id`, `sub_problematica_id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 58, NULL, 1, 8, 'BRUNo gay', '2026-01-05 17:26:26', '2026-01-05 17:26:26'),
(2, NULL, NULL, 58, NULL, 6, 57, 'asdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjklpasdfghjkl', '2026-01-05 17:30:40', '2026-01-05 17:30:40'),
(3, NULL, NULL, 54, NULL, 1, 50, 'j', '2026-01-05 21:23:25', '2026-01-05 21:23:25'),
(12, NULL, NULL, 58, 34, 1, 57, 'QDEYAY', '2026-01-10 01:57:32', '2026-01-10 01:57:32'),
(22, '2026-01-17', NULL, 59, 15, 11, 36, 'jj', '2026-01-10 22:00:30', '2026-01-10 22:00:30'),
(23, '2023-02-20', NULL, 59, 31, 11, 27, 'asas', '2026-01-10 22:11:34', '2026-01-10 22:11:34'),
(24, '2025-10-21', 17, 59, 16, 7, 61, 'HOLA', '2026-01-11 18:25:28', '2026-01-11 18:25:28'),
(26, '2025-10-21', 142, 58, 16, 6, 35, 'as', '2026-01-13 20:41:54', '2026-01-13 20:41:54'),
(27, '2025-10-21', 142, 58, 16, 6, 35, 'as', '2026-01-13 20:41:56', '2026-01-13 20:41:56'),
(28, '2026-02-12', 134, 58, 34, 13, 36, 'hola', '2026-01-13 20:48:01', '2026-01-13 20:48:01'),
(29, '2026-01-14', 131, 60, 28, 6, 45, 'gt', '2026-01-16 01:50:05', '2026-01-16 01:50:05'),
(30, '2026-02-12', 92, 66, 16, 6, 59, 'sasx', '2026-01-22 21:27:54', '2026-01-22 21:27:54');

-- --------------------------------------------------------

--
-- Table structure for table `legajo`
--

CREATE TABLE `legajo` (
  `id` int NOT NULL,
  `organismo_id` bigint UNSIGNED DEFAULT NULL,
  `fase` varchar(100) DEFAULT NULL,
  `nombre` varchar(700) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `apellido` varchar(30) DEFAULT NULL,
  `dni` varchar(15) NOT NULL,
  `id_genero` int DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `motivo_ingreso` text NOT NULL,
  `id_referente_familiar` int DEFAULT NULL,
  `id_encargado` int NOT NULL,
  `id_localidad` int NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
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

INSERT INTO `legajo` (`id`, `organismo_id`, `fase`, `nombre`, `apellido`, `dni`, `id_genero`, `fecha_ingreso`, `motivo_ingreso`, `id_referente_familiar`, `id_encargado`, `id_localidad`, `fecha_nacimiento`, `telefono`, `direccion`, `id_barrio`, `id_cud`, `id_problematica`, `id_sub`, `numero`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(54, NULL, NULL, 'JUANA', 'ACOSTA', '48568775', NULL, '2008-03-21', 'Negligencia', 26, 7, 5, '2008-08-31', NULL, 'Belgrano 1061', 43, NULL, 4, 17, '41730324', '2024-10-24 03:33:22', NULL, NULL, NULL, NULL),
(55, NULL, NULL, 'TRINIDAD', 'ZANZO GOROSITO', '59165892', NULL, '2024-07-17', 'MALTRATO - FISICO POR PARTE DE ADULTO/S RESPONSABLE', 27, 8, 5, '2022-12-28', NULL, 'MORIDANI 1260', 72, NULL, 3, 12, '41863624', '2024-10-24 03:38:50', NULL, NULL, NULL, NULL),
(56, NULL, NULL, 'ALONDRA', 'ACOSTA', '54513179', NULL, '2024-07-23', 'FALTA DE ACCESO A SERVICIOS-EDUCACION', NULL, 6, 5, '2015-03-09', NULL, 'B Cavalli', 1, 68, 8, 35, '414304/24', '2024-10-24 04:30:03', NULL, NULL, NULL, NULL),
(58, NULL, NULL, 'JUAN', 'CIAN', '45032239', NULL, '2025-12-23', 'no se', 30, 3, 5, '2025-12-04', NULL, 'Almafuerte 748', 8, NULL, 4, 17, 'SNSN1', '2025-12-29 15:19:11', NULL, NULL, NULL, NULL),
(59, NULL, NULL, 'HOLA', 'CAROLA', '12345678', NULL, '2025-12-23', 'tgrtjgrj', NULL, 9, 5, '2014-02-11', NULL, 'Almafuerte 748', 32, NULL, 13, 56, 'SNSN2', '2026-01-04 14:21:53', NULL, NULL, NULL, NULL),
(60, NULL, NULL, 'pep', 'lolo', '214114', NULL, '2026-01-24', 'sqs', NULL, 3, 5, '2026-01-01', '313131', 'Almafuerte 749', 17, NULL, 13, 57, 'snsn4', '2026-01-15 22:49:36', NULL, NULL, NULL, NULL),
(61, NULL, NULL, 'Dani', 'Abal', '41899221', NULL, '2026-01-15', 'jaja', NULL, 9, 5, '2025-02-06', '33649', 'jujuy 432', 63, 70, 1, 1, 'snsn6', '2026-01-16 23:02:50', NULL, NULL, NULL, NULL),
(62, NULL, NULL, 'Enzo', 'Castonjauregui', '315596672', NULL, '2026-01-17', 'sasaas', NULL, 9, 5, '2026-01-15', '03364318066', 'jujuy 432', 63, NULL, 1, 1, 'snsn7', '2026-01-16 23:28:43', NULL, NULL, NULL, NULL),
(63, NULL, NULL, 'nana', 'lala', '21121212', NULL, '2026-01-16', 'qwq', NULL, 8, 5, '2026-01-01', '21212121213', 'ALVERAR N° 814', 63, NULL, 15, 62, 'snsn8', '2026-01-16 23:29:46', NULL, NULL, NULL, NULL),
(64, NULL, NULL, 'hernan', 'vilchez', '11111111', 1, '2020-06-09', 'asdasd', NULL, 3, 5, '1998-04-29', '03364367123', 'paraguay 1 384', 14, NULL, 13, 56, '123123123', '2026-01-17 17:19:26', NULL, NULL, NULL, NULL),
(65, NULL, NULL, 'enzo', 'brandan', '444444', NULL, '2026-01-19', 'asd', NULL, 3, 5, '2026-01-01', NULL, 'paraguay 1 384', 9, NULL, 15, 61, '1231231', '2026-01-20 01:26:52', NULL, NULL, '2026-01-20 01:26:52', NULL),
(66, NULL, NULL, 'hernan', 'brandan', '45444545', NULL, '2026-01-19', 'asd', NULL, 3, 5, '2026-01-01', NULL, 'paraguay 1 384', 6, NULL, 15, 61, '124244', '2026-01-20 01:36:26', NULL, NULL, '2026-01-20 01:36:26', NULL),
(67, NULL, NULL, 'js', 'c', '45032235', NULL, '2026-01-23', 'dwed', NULL, 4, 5, '2020-05-12', NULL, 'ALVERAR N° 819', 13, 71, 15, NULL, '43311', '2026-01-22 21:46:43', NULL, NULL, '2026-01-22 21:46:43', NULL),
(68, NULL, NULL, 'b', 'b', '2313113', NULL, '2026-01-01', 'wss', NULL, 7, 5, '2026-01-23', NULL, 'ALVERAR N° 810', 17, NULL, 15, 62, 'ab211', '2026-01-22 21:53:31', NULL, NULL, '2026-01-22 21:53:31', NULL),
(69, NULL, NULL, 'zz', 'a', '431132', NULL, '2026-01-07', 'qdqdq', NULL, 8, 5, '2026-01-16', NULL, 'Almafuerte', 14, 73, 15, 62, '31241', '2026-01-22 21:56:31', NULL, NULL, '2026-01-22 21:56:31', NULL),
(70, NULL, NULL, 'aa', 'aa', '708138133', NULL, '2026-01-19', 'dd', 31, 4, 5, '2026-01-24', NULL, 'Almafuerte 748', 10, NULL, 13, 58, '213113', '2026-01-24 00:48:39', NULL, NULL, '2026-01-24 00:48:39', NULL),
(71, NULL, NULL, 'sada', 'wada', '22121', NULL, '2026-01-16', 'a', NULL, 9, 5, '2026-01-07', NULL, 'daeda', 15, NULL, 12, 55, '12132', '2026-01-24 02:14:09', NULL, NULL, '2026-01-24 02:14:09', NULL),
(72, NULL, NULL, 'hola', 'chau', '1121', NULL, '2025-12-31', 'huh', NULL, 3, 5, '2026-01-22', NULL, 'dadada', 16, NULL, 13, 57, '12211', '2026-01-24 02:16:16', NULL, NULL, '2026-01-24 02:16:16', NULL),
(73, NULL, NULL, 'juanpe', 'ron', '1313', 1, '2026-01-16', 'eaca', NULL, 8, 5, '2026-01-21', NULL, 'deda', 12, NULL, 13, 60, 'chua21', '2026-01-24 02:19:55', NULL, NULL, '2026-01-24 02:19:55', NULL),
(74, 3, NULL, 'koka', 'kola', '123', 2, '2026-01-14', 'aea', NULL, 9, 5, '2026-02-06', NULL, '13dceac', 17, NULL, 13, 59, '32821', '2026-01-24 02:26:03', 1, NULL, '2026-01-24 02:30:39', NULL),
(75, 3, 'FASE 2', 'ROMINA', 'Villarreal', '78168177813', 2, '2026-01-06', 'A', NULL, 3, 5, '2026-01-22', NULL, 'sxaxa', 11, NULL, 12, 55, '13183871', '2026-01-24 02:39:04', 1, NULL, '2026-01-24 02:41:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `legajo_causa_penal`
--

CREATE TABLE `legajo_causa_penal` (
  `id` int NOT NULL,
  `legajo_id` int NOT NULL,
  `causa_penal_id` int NOT NULL,
  `IPP` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `descripcion` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `legajo_causa_penal`
--

INSERT INTO `legajo_causa_penal` (`id`, `legajo_id`, `causa_penal_id`, `IPP`, `created_at`, `updated_at`, `fecha`, `descripcion`) VALUES
(1, 66, 52, 123456, '2026-01-22 21:18:32', '2026-01-22 21:18:32', '2026-01-12', 'h'),
(2, 66, 15, 11311, '2026-01-22 21:20:17', '2026-01-22 21:20:17', '2025-02-13', 'dsw'),
(3, 55, 6, 7777777, '2026-01-24 00:49:13', '2026-01-24 00:49:13', '2026-01-20', 'dwwd');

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

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_08_27_191458_update_telefono_column_in_referente_familiar_table', 1);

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
-- Table structure for table `organismos`
--

CREATE TABLE `organismos` (
  `id` bigint UNSIGNED NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `organismos`
--

INSERT INTO `organismos` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'juzgado 11', '2026-01-24 01:32:30', '2026-01-24 01:52:14'),
(3, 'juzgado 3', '2026-01-24 01:33:56', '2026-01-24 01:33:56'),
(5, 'g', '2026-01-24 01:49:30', '2026-01-24 01:49:30'),
(6, 'g', '2026-01-24 01:50:37', '2026-01-24 01:50:37'),
(7, 't', '2026-01-24 01:51:04', '2026-01-24 01:51:04'),
(8, 'g', '2026-01-24 01:51:35', '2026-01-24 01:51:35');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(5, 'COVID 19', '2024-10-24 01:59:55', NULL, NULL, '2026-01-06 02:07:23', '2026-01-06 02:07:23'),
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
  `telefono` bigint NOT NULL,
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
(25, 'MARICE', 'BALBUENA', 3364016433, '26048428', 50, 'SOLTERO', 1, 'Belgrano 1061', 'madre', 5, '2024-10-24 06:27:06', NULL, NULL, '2024-10-24 06:27:06', NULL),
(26, 'Maria Celeste', 'Coceres', 3364518111, '30293579', 36, 'SOLTERO', 1, 'Belgrano 1061', 'madre', 5, '2024-10-24 06:33:08', NULL, NULL, '2024-10-24 06:33:08', NULL),
(27, 'JOHANA MICAELA', 'ZANZO', 3364291017, '20876540', 36, 'CASADO', 1, 'MORIDANI 1260', 'madre', 5, '2024-10-24 06:38:36', NULL, NULL, '2024-10-24 06:38:36', NULL),
(28, 'JESICA', 'SANCHEZ', 3364016431, '33722418', 36, 'SOLTERO', 1, 'Cavalli', 'madre', 5, '2024-10-24 07:08:00', NULL, NULL, '2024-10-24 07:08:00', NULL),
(29, 'monica', 'peralta', 3364618815, '28976915', 50, 'CASADO', 1, 'irigoyen 1805', 'madre', 5, '2024-10-24 07:36:56', NULL, NULL, '2024-10-24 07:36:56', NULL),
(30, 'hola', 'casa', 111121, '213123123', 68, 'SOLTERO', 1, 'ALVERAR N° 814', 'madre', 5, '2025-12-29 18:18:50', NULL, NULL, '2025-12-29 18:18:50', NULL),
(31, 'vv', 'vv', 99008877, '24224', 43, 'SOLTERO', 1, 'ALVERAR N° 814', 'padre', 5, '2026-01-24 00:48:19', NULL, NULL, '2026-01-24 00:48:19', NULL);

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
-- Table structure for table `tipo_intervencion`
--

CREATE TABLE `tipo_intervencion` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tipo_intervencion`
--

INSERT INTO `tipo_intervencion` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'GESTIÓN DE VACANTE->SOLICITUD DE VACANTE INSTITUCIONAL', '2026-01-11 06:05:08', '2026-01-11 06:05:08'),
(2, 'ADOP.MED.ABRIGO 180 DÍAS->ACTA DE ADOPCIÓN', '2026-01-11 03:53:42', NULL),
(3, 'ADOP.MED.ABRIGO SIN FILIACIÓN->ACTA DE ADOPCIÓN', '2026-01-11 03:53:42', NULL),
(4, 'ADOP.MED.PROTECCIÓN->ACTA ACUERDO ADOPCIÓN MEDIDA(SALUD)', '2026-01-11 03:53:42', NULL),
(5, 'CAUTELAR LEY VIOLENCIA FLIAR->RECEPCIÓN OFICIO', '2026-01-11 03:53:42', NULL),
(6, 'ACTA->GENERAL', '2026-01-11 03:53:42', NULL),
(7, 'ACTA->TELEFÓNICA', '2026-01-11 03:53:42', NULL),
(8, 'ACTA->GUARDIA', '2026-01-11 03:53:42', NULL),
(9, 'ORIENTACIÓN->PRESENCIAL', '2026-01-11 03:53:42', NULL),
(10, 'ORIENTACIÓN->POR CELULAR DE GUARDIA', '2026-01-11 03:53:42', NULL),
(11, 'ORIENTACIÓN->EN CALLE', '2026-01-11 03:53:42', NULL),
(12, 'ORIENTACIÓN->TELEFÓNICA', '2026-01-11 03:53:42', NULL),
(13, 'ORIENTACIÓN->A SERVICIO LOCAL', '2026-01-11 03:53:42', NULL),
(14, 'ENTREVISTA->EN DOMICILIO', '2026-01-11 03:53:42', NULL),
(15, 'ENTREVISTA->EN CALLE', '2026-01-11 03:53:42', NULL),
(16, 'ENTREVISTA->TELEFÓNICA', '2026-01-11 03:53:42', NULL),
(17, 'ENTREVISTA->EN SEDE', '2026-01-11 03:53:42', NULL),
(18, 'ENTREVISTA->EN INSTITUCIÓN', '2026-01-11 03:53:42', NULL),
(19, 'ENTREVISTA->NO CONCURRE A ENTREVISTA', '2026-01-11 03:53:42', NULL),
(20, 'INFORME->GENERAL', '2026-01-11 03:53:42', NULL),
(21, 'INFORME->DE SEGUIMIENTO', '2026-01-11 03:53:42', NULL),
(22, 'INFORME->PSICOLÓGICO', '2026-01-11 03:53:42', NULL),
(23, 'INFORME->TRABAJADOR/A SOCIAL', '2026-01-11 03:53:42', NULL),
(24, 'INFORME->ACOMPAÑANTE TERAPEUTICO', '2026-01-11 03:53:42', NULL),
(25, 'INFORME->INFORME', '2026-01-11 03:53:42', NULL),
(26, 'INFORME->VIOLENCIA CONTRA NNYA-SOLICITA MEDIDA CAUTELAR', '2026-01-11 03:53:42', NULL),
(27, 'INFORME->ENCUENTRO DE VINCULACIÓN', '2026-01-11 03:53:42', NULL),
(28, 'GESTIÓN->GESTIONES PARA GARANTIZAR VACANTE EDUCATIVA', '2026-01-11 03:53:42', NULL),
(29, 'GESTIÓN->RECURSOS MUNICIPIO', '2026-01-11 03:53:42', NULL),
(30, 'GESTIÓN->RECURSOS ORGANISMO PROVINCIAL DE LA NIÑEZ Y ADOLESCENCIA', '2026-01-11 03:53:42', NULL),
(31, 'GESTIÓN->VARIAS', '2026-01-11 03:53:42', NULL),
(32, 'GESTIÓN->CONSTANCIA DE PARTO -0 A 12 AÑOS-', '2026-01-11 03:53:42', NULL),
(33, 'GESTIÓN->CONSTANCIA DE PARTO -13 A 18 AÑOS-', '2026-01-11 03:53:42', NULL),
(34, 'GESTIÓN->GESTIONES ASOCIADAS A IDENTIDAD', '2026-01-11 03:53:42', NULL),
(35, 'GESTIÓN->NOTA EXIMICIÓN DE PAGO RENAPER', '2026-01-11 03:53:42', NULL),
(36, 'GESTIÓN->GESTIÓN DE TURNO', '2026-01-11 03:53:42', NULL),
(37, 'GESTIÓN->GESTIÓN DE BECA SOSTEN(PREEGRESO/AUTOELEVAMIENTO)', '2026-01-11 03:53:42', NULL),
(38, 'GESTIÓN->TRAMITES POR DISCAPACIDAD', '2026-01-11 03:53:42', NULL),
(39, 'GESTIÓN->RESTITUCIÓN INTERNACIONAL DE NNYA', '2026-01-11 03:53:42', NULL),
(40, 'RECEPCIÓN->ACTA DE PROCEDIMIENTO POLICIAL -MOTIVOS VARIOS-', '2026-01-11 03:53:42', NULL),
(41, 'RECEPCIÓN->ACTA DE APREHESIÓN POLICIAL DEL NNOA(RES.2031/2023)', '2026-01-11 03:53:42', NULL),
(42, 'RECEPCIÓN->OFICIO LEGALIDAD DE LA MEDIDA', '2026-01-11 03:53:42', NULL),
(43, 'RECEPCIÓN->OFICIO JUDICIAL', '2026-01-11 03:53:42', NULL),
(44, 'RECEPCIÓN->RECEPCIÓN DE OFICIO-RESTRICCIÓN PERIMETRAL', '2026-01-11 04:03:59', NULL),
(45, 'RECEPCIÓN->INFORMES', '2026-01-11 04:03:59', NULL),
(46, 'RECEPCIÓN->INFORME CENTRO DE REFERENCIA', '2026-01-11 04:03:59', NULL),
(47, 'RECEPCIÓN->GUÍA DE TRÁMITE', '2026-01-11 04:03:59', NULL),
(48, 'RECEPCIÓN->DENUNCIA POLICIAL', '2026-01-11 04:03:59', NULL),
(49, 'RECEPCIÓN->DENUNCIA POR LÍNEA 102', '2026-01-11 04:03:59', NULL),
(50, 'RECEPCIÓN->EXPEDIENTES', '2026-01-11 04:03:59', NULL),
(51, 'RECEPCIÓN->DOCUMENTACIÓN DEL NNOA', '2026-01-11 04:03:59', NULL),
(52, 'RECEPCIÓN->SOLICITUD DE INTERVENCIÓN', '2026-01-11 04:03:59', NULL),
(53, 'RECEPCIÓN->NOTIFICACIÓN ELECTRÓNICA', '2026-01-11 04:03:59', NULL),
(54, 'REMITE->OFICIO A SERVICIO LOCAL', '2026-01-11 04:03:59', NULL),
(55, 'REMITE->INFORMES', '2026-01-11 04:03:59', NULL),
(56, 'REMITE->DOCUMENTACIÓN', '2026-01-11 04:03:59', NULL),
(57, 'REMITE->EXPEDIENTES', '2026-01-11 04:03:59', NULL),
(58, 'RESPONDE->OFICIO JUDICIAL', '2026-01-11 04:03:59', NULL),
(59, 'RESPONDE->NOTIFICACIÓN ELECTRÓNICA', '2026-01-11 04:03:59', NULL),
(60, 'RESPONDE->INFORME/NOTA', '2026-01-11 04:03:59', NULL),
(61, 'RESPONDE->GUÍA DE TRÁMITE', '2026-01-11 04:03:59', NULL),
(62, 'SOLICITA->PETICIÓN ABOGADO NNYA\r\n', '2026-01-11 04:03:59', NULL),
(63, 'SOLICITA->INFORME', '2026-01-11 14:23:53', NULL),
(64, 'SOLICITA->A LOCAL ACTUALICACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 14:23:53', NULL),
(65, 'SOLICITA->A ZONAL ACTUALICACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 14:23:53', NULL),
(66, 'SOLICITA->A HOGAR, CASA DE ABRIGO O PROGRAMA, ACTUALICACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 14:23:53', NULL),
(67, 'SOLICITA->BÚSQUEDA DE PARADERO', '2026-01-11 14:23:53', NULL),
(68, 'SOLICITA->FUERZA PÚBLICA', '2026-01-11 14:23:53', NULL),
(69, 'SOLICITA->A LOCAL ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 14:23:53', NULL),
(70, 'SOLICITA->A ZONAL ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 14:23:53', NULL),
(71, 'SOLICITA->A HOGAR, CASA DE ABRIGO O PROGRAMA, ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 14:23:53', NULL),
(72, 'SOLICITA INTERVENCIÓN->SUPERVICIÓN DE LEGAJO', '2026-01-11 14:23:53', NULL),
(73, 'SOLICITA INTERVENCIÓN->SERVICIO LOCAL', '2026-01-11 14:23:53', NULL),
(74, 'SOLICITA INTERVENCIÓN->SERVICIO ZONAL', '2026-01-11 14:23:53', NULL),
(75, 'SOLICITA INTERVENCIÓN->HOGAR/PROGRAMA OFICIAL/CASA DE ABRIGO', '2026-01-11 14:23:53', NULL),
(76, 'SOLICITA INTERVENCIÓN->ORGANISMO PCIAL. NYA -SEDE CENTRAL-', '2026-01-11 14:23:53', NULL),
(77, 'SOLICITA INTERVENCIÓN->PODER JUDICIAL\r\nSOLICITA INTERVENCIÓN->CENTRO DE REFERENCIA', '2026-01-11 14:23:53', NULL),
(78, 'SOLICITA INTERVENCIÓN->SEGURIDAD', '2026-01-11 14:23:53', NULL),
(79, 'SOLICITA INTERVENCIÓN->SALUD', '2026-01-11 14:23:53', NULL),
(80, 'SOLICITA INTERVENCIÓN->EDUCACIÓN', '2026-01-11 14:23:53', NULL),
(81, 'SOLICITA INTERVENCIÓN->DESARROLLO SOCIAL', '2026-01-11 14:50:11', NULL),
(82, 'SOLICITA INTERVENCIÓN->OTROS', '2026-01-11 14:50:11', NULL),
(83, 'FIN DE INTERVENCIÓN->CERTIFICADO DE ACTUACIÓN SLPPD', '2026-01-11 14:50:11', NULL),
(84, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR MAYORÍA DE EDAD', '2026-01-11 14:50:11', NULL),
(85, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR FALLECIMINETO DE NNOA', '2026-01-11 14:50:11', NULL),
(86, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR BAJA ADMINISTRATIVA', '2026-01-11 14:50:11', NULL),
(87, 'FIN DE INTERVENCIÓN->NO CORRESPONDE INTERVENCIÓN', '2026-01-11 14:50:11', NULL),
(88, 'INCLUSIÓN A PROGRAMA->SOLICITA INCLUSIÓN A PROGRAMA OFICIAL OPNYA', '2026-01-11 14:50:11', NULL),
(89, 'INCLUSIÓN A PROGRAMA->SOLICITA INCLUSIÓN A PROGRAMA ONG - MUNICIPIO', '2026-01-11 14:50:11', NULL),
(90, 'INCLUSIÓN A PROGRAMA->ADMINISIÓN EN PROGRAMA', '2026-01-11 14:50:11', NULL),
(91, 'INCLUSIÓN A PROGRAMA->EGRESO DE PROGRAMA', '2026-01-11 14:50:11', NULL),
(92, 'AUTONOMÍA JOVEN Y PAE->PROG. AUTONOMÍA JOVEN/FECHA DE INSCRIPCIÓN', '2026-01-11 14:50:11', NULL),
(93, 'AUTONOMÍA JOVEN Y PAE->CONSENTIMIENTO INFORMADO PAE', '2026-01-11 14:50:11', NULL),
(94, 'MEDIDAS DEL ART.35 LEY 13298->A)APOYO A NNOA PARA PERMANENCIA EN NUCLEO FAMILIAR', '2026-01-11 14:50:11', NULL),
(95, 'MEDIDAS DEL ART.35 LEY 13298->B)ORIENTACIÓN A PADRES O RESPONSABLES', '2026-01-11 14:50:11', NULL),
(96, 'MEDIDAS DEL ART.35 LEY 13298->C)ORIENTACIÓN, APOYO Y SEGUIMIENTO A NNYA Y SU FAMILIA', '2026-01-11 14:50:11', NULL),
(97, 'MEDIDAS DEL ART.35 LEY 13298->D)INSCRIPCIÓN Y ASISTENCIA A ESTABLECIMIENTO EDUCATIVO', '2026-01-11 14:50:11', NULL),
(98, 'MEDIDAS DEL ART.35 LEY 13298->E)BECAS DE ESTUDIO Y/O GUARDERÍA Y/O APOYO ESCOLAR', '2026-01-11 14:50:11', NULL),
(99, 'MEDIDAS DEL ART.35 LEY 13298->F)ASISTENCIA INTEGRAL A LA EMBARAZADA', '2026-01-11 14:50:11', NULL),
(100, 'MEDIDAS DEL ART.35 LEY 13298->G)INCLUSIÓN EN PROGRAMAS DE ASISTENCIA FLIAR', '2026-01-11 14:50:11', NULL),
(101, 'MEDIDAS DEL ART.35 LEY 13298->H)SEGUIMIENTO DEL NNYA Y FLIA A TRAVÉS DE PROGRAMA', '2026-01-11 15:13:59', NULL),
(102, 'MEDIDAS DEL ART.35 LEY 13298->I)TRATAMIENTO MÉDICO, PSIC O PSIQUIÁTRICO DEL NNOA O REFERENTES', '2026-01-11 15:13:59', NULL),
(103, 'MEDIDAS DEL ART.35 LEY 13298->J)TRATAMIENTO POR ADICCIONES', '2026-01-11 15:13:59', NULL),
(104, 'MEDIDAS DEL ART.35 LEY 13298->K)ASISTENCIA ECONÓMICA', '2026-01-11 15:13:59', NULL),
(105, 'OTRAS INTERVENCIONES->AUTORIZACIÓN DE SALIDA', '2026-01-11 15:13:59', NULL),
(106, 'OTRAS INTERVENCIONES->ESCRITOS JURÍDICOS VARIOS', '2026-01-11 15:13:59', NULL),
(107, 'OTRAS INTERVENCIONES->NOTIFICACIÓN', '2026-01-11 15:13:59', NULL),
(108, 'OTRAS INTERVENCIONES->AUTORIZACIÓN DE VISITA', '2026-01-11 15:13:59', NULL),
(109, 'OTRAS INTERVENCIONES->COMUNICA/ELEVA.GENÉRICO', '2026-01-11 15:13:59', NULL),
(110, 'OTRAS INTERVENCIONES->LOCAL NO UTILIZA VACANTE OTORGADA', '2026-01-11 15:13:59', NULL),
(111, 'OTRAS INTERVENCIONES->FICHA DE SEGUIMIENTO DE EXPEDIENTES', '2026-01-11 15:13:59', NULL),
(112, 'OTRAS INTERVENCIONES->CITACIÓN POR CEDULA', '2026-01-11 15:13:59', NULL),
(113, 'OTRAS INTERVENCIONES->NO RESPONDE A CITACIÓN', '2026-01-11 15:13:59', NULL),
(114, 'OTRAS INTERVENCIONES->CONCURRE A CITACIÓN', '2026-01-11 15:13:59', NULL),
(115, 'OTRAS INTERVENCIONES->REUNIÓN INTERINSTITUCIONAL', '2026-01-11 15:13:59', NULL),
(116, 'OTRAS INTERVENCIONES->NOTA. DISCREPANCIA EN ESTRATEGIA', '2026-01-11 15:13:59', NULL),
(117, 'OTRAS INTERVENCIONES->SERVICIO LOCAL/ZONAL REALIZA DENUNCIA', '2026-01-11 15:13:59', NULL),
(118, 'OTRAS INTERVENCIONES->SERVICIO CONCURRE A AUDIENCIA', '2026-01-11 15:13:59', NULL),
(119, 'OTRAS INTERVENCIONES->ASISTENCIA A TALLER', '2026-01-11 15:13:59', NULL),
(120, 'OTRAS INTERVENCIONES->ACOMPAÑAMINETO (TURNOS MÉDICOS, ACTIVIDADES, ETC)', '2026-01-11 15:13:59', NULL),
(121, 'OTRAS INTERVENCIONES->FÓRMULA DENUNCIA-BÚSQUEDA DE PARADERO', '2026-01-11 15:23:29', NULL),
(122, 'OTRAS INTERVENCIONES->INTERVENCIONES ASOCIADAS AL ABOGADO DEL NIÑO', '2026-01-11 15:23:29', NULL),
(123, 'VACUNACIÓN COVID 19->TURNO 1° DOSIS', '2026-01-11 15:23:29', NULL),
(124, 'VACUNACIÓN COVID 19->TURNO 2° DOSIS', '2026-01-11 15:23:29', NULL),
(125, 'VACUNACIÓN COVID 19->TURNO 3° DOSIS', '2026-01-11 15:23:29', NULL),
(126, 'VACUNACIÓN COVID 19->VACUNADA/O 1° DOSIS', '2026-01-11 15:23:29', NULL),
(127, 'VACUNACIÓN COVID 19->VACUNADA/O 2° DOSIS', '2026-01-11 15:23:29', NULL),
(128, 'VACUNACIÓN COVID 19->VACUNADA/O 3° DOSIS', '2026-01-11 15:23:29', NULL),
(129, 'VACUNACIÓN COVID 19->NEGACIÓN A SER VACUNADA/O', '2026-01-11 15:23:29', NULL),
(130, 'VACUNACIÓN COVID 19->CANCELACIÓN DE TURNO', '2026-01-11 15:23:29', NULL),
(131, 'AUH->NOTA ELEVACIÓN ANSES', '2026-01-11 15:23:29', NULL),
(132, 'AUH->DECLARACIÓN JURADA', '2026-01-11 15:23:29', NULL),
(133, 'AUH->INFORME RECONVERSIÓN RELACIÓN', '2026-01-11 15:23:29', NULL),
(134, 'AUH->SOLICITUD DE APERTURA DE CUENTA', '2026-01-11 15:23:29', NULL),
(135, 'GESTIÓN DE PENSIÓN->SOLICITUD APERTURA DE CUENTA', '2026-01-11 15:23:29', NULL),
(136, 'GESTIÓN DE PENSIÓN->RECEPCIÓN OFICIO APERTURA CUENTA', '2026-01-11 15:23:29', NULL),
(137, 'GESTIÓN DE PENSIÓN->PRESENTACIÓN TRÁMITE A ANSES', '2026-01-11 15:23:29', NULL),
(138, 'GESTIÓN DE PENSIÓN->PRESENTACIÓN TRAMITES IPS', '2026-01-11 15:23:29', NULL),
(139, 'GESTIÓN DE PENSIÓN->CONSUKTA ESTADO TRÁMITE', '2026-01-11 15:23:29', NULL),
(140, 'GESTIÓN DE PENSIÓN->IPS OTORGA PENSIÓN', '2026-01-11 15:23:29', NULL),
(141, 'ACCESO A IOMA->SOLICITUD DE ALTA', '2026-01-11 15:23:29', NULL),
(142, 'ACCESO A IOMA->ALTA EN IOMA', '2026-01-11 15:23:29', NULL),
(143, 'ACCESO A IOMA->SE SOLICITA BAJA DE IOMA', '2026-01-11 15:23:29', NULL);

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
(4, 'prueba', '$2y$12$touH/GOvEsVvZRhEThxqn.MONLzntAVVVd43BofBZanH//Lhm134m', 1, '1', 'pruebas@gmail.com', 'pruebas', 'pruebas2', '2024-10-23 03:32:58', NULL, NULL, NULL, NULL),
(5, 'juansegundo', '$2y$12$mKjfA23qtt6mn5W9A5e1oeR75VtEG7abt2QPhweu1iSbSPQbOP0Ki', 4, '1', 'juansegundocian@gmail.com', 'Juan Segundo', 'Cian', '2026-01-02 14:26:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `zona_barrio`
--

CREATE TABLE `zona_barrio` (
  `id` int NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `zona_barrio`
--

INSERT INTO `zona_barrio` (`id`, `nombre`) VALUES
(4, 'CENTRO'),
(1, 'NORTE'),
(3, 'OESTE'),
(2, 'SUR');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actas`
--
ALTER TABLE `actas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `barrio`
--
ALTER TABLE `barrio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_barrio_localidad` (`id_localidad`),
  ADD KEY `fk_barrio_zona` (`zona_barrio_id`);

--
-- Indexes for table `causa_penal`
--
ALTER TABLE `causa_penal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cud`
--
ALTER TABLE `cud`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_cud` (`numero_cud`);

--
-- Indexes for table `derivacion`
--
ALTER TABLE `derivacion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `encargado`
--
ALTER TABLE `encargado`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dni` (`dni`),
  ADD KEY `fk_encargado_localidad` (`id_localidad`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `intervenciones`
--
ALTER TABLE `intervenciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_intervenciones_legajo_idx` (`legajo_id`),
  ADD KEY `fk_intervencion_derivacion` (`derivacion_id`),
  ADD KEY `fk_intervencion_problematica` (`problematica_id`),
  ADD KEY `fk_intervencion_subproblematica` (`sub_problematica_id`),
  ADD KEY `fk_intervencion_tipo` (`tipo_intervencion_id`);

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
  ADD KEY `fk_sub_problematica` (`id_sub`),
  ADD KEY `fk_legajos_organismo` (`organismo_id`);

--
-- Indexes for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_legajo_causa` (`legajo_id`,`causa_penal_id`),
  ADD KEY `fk_causa_penal` (`causa_penal_id`);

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
-- Indexes for table `organismos`
--
ALTER TABLE `organismos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- Indexes for table `tipo_intervencion`
--
ALTER TABLE `tipo_intervencion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_users` (`nivel_id`);

--
-- Indexes for table `zona_barrio`
--
ALTER TABLE `zona_barrio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actas`
--
ALTER TABLE `actas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `barrio`
--
ALTER TABLE `barrio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=162;

--
-- AUTO_INCREMENT for table `causa_penal`
--
ALTER TABLE `causa_penal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `cud`
--
ALTER TABLE `cud`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `derivacion`
--
ALTER TABLE `derivacion`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `encargado`
--
ALTER TABLE `encargado`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genero`
--
ALTER TABLE `genero`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `intervenciones`
--
ALTER TABLE `intervenciones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `legajo`
--
ALTER TABLE `legajo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `localidad`
--
ALTER TABLE `localidad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=471;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `organismos`
--
ALTER TABLE `organismos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `registros_eliminados`
--
ALTER TABLE `registros_eliminados`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `tipo_intervencion`
--
ALTER TABLE `tipo_intervencion`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `zona_barrio`
--
ALTER TABLE `zona_barrio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barrio`
--
ALTER TABLE `barrio`
  ADD CONSTRAINT `fk_barrio_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`),
  ADD CONSTRAINT `fk_barrio_zona` FOREIGN KEY (`zona_barrio_id`) REFERENCES `zona_barrio` (`id`);

--
-- Constraints for table `encargado`
--
ALTER TABLE `encargado`
  ADD CONSTRAINT `fk_encargado_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`);

--
-- Constraints for table `intervenciones`
--
ALTER TABLE `intervenciones`
  ADD CONSTRAINT `fk_intervencion_derivacion` FOREIGN KEY (`derivacion_id`) REFERENCES `derivacion` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_intervencion_problematica` FOREIGN KEY (`problematica_id`) REFERENCES `problematica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_intervencion_subproblematica` FOREIGN KEY (`sub_problematica_id`) REFERENCES `sub_problematica` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_intervencion_tipo` FOREIGN KEY (`tipo_intervencion_id`) REFERENCES `tipo_intervencion` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_intervenciones_legajo` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `legajo`
--
ALTER TABLE `legajo`
  ADD CONSTRAINT `fk_barrioo` FOREIGN KEY (`id_barrio`) REFERENCES `barrio` (`id`),
  ADD CONSTRAINT `fk_cud` FOREIGN KEY (`id_cud`) REFERENCES `cud` (`id`),
  ADD CONSTRAINT `fk_encargado` FOREIGN KEY (`id_encargado`) REFERENCES `encargado` (`id`),
  ADD CONSTRAINT `fk_legajo_referente` FOREIGN KEY (`id_referente_familiar`) REFERENCES `referente_familiar` (`id`),
  ADD CONSTRAINT `fk_legajos_organismo` FOREIGN KEY (`organismo_id`) REFERENCES `organismos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_localidad` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`),
  ADD CONSTRAINT `fk_problematica` FOREIGN KEY (`id_problematica`) REFERENCES `problematica` (`id`),
  ADD CONSTRAINT `fk_sub_problematica` FOREIGN KEY (`id_sub`) REFERENCES `sub_problematica` (`id`);

--
-- Constraints for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  ADD CONSTRAINT `fk_causa_penal` FOREIGN KEY (`causa_penal_id`) REFERENCES `causa_penal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_legajo` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE;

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
