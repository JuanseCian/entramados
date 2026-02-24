-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 24, 2026 at 03:21 PM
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
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_legajo` int NOT NULL,
  `ruta` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `deleted_by` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `actas`
--

INSERT INTO `actas` (`id`, `nombre`, `id_legajo`, `ruta`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'legajo_1.docx', 1, 'archivos/legajo_1/legajo_1.docx', NULL, NULL, '2026-01-31 04:25:16', '2026-01-31 04:25:16', NULL),
(2, 'legajo_2.docx', 2, 'archivos/legajo_2/legajo_2.docx', NULL, NULL, '2026-01-31 16:11:08', '2026-01-31 16:11:08', NULL),
(3, 'legajo_3.docx', 3, 'archivos/legajo_3/legajo_3.docx', NULL, NULL, '2026-02-01 17:14:15', '2026-02-01 17:14:15', NULL),
(4, 'intervencion_1.docx', 1, 'archivos/legajo_1/intervencion_1.docx', NULL, NULL, '2026-02-01 17:22:34', '2026-02-01 17:22:34', NULL),
(5, 'intervencion_2.docx', 1, 'archivos/legajo_1/intervencion_2.docx', NULL, NULL, '2026-02-01 17:22:57', '2026-02-01 17:22:57', NULL),
(6, 'cud.pdf', 1, 'archivos/legajo_1/1769956055_697f62d70d452.pdf', NULL, NULL, '2026-02-01 17:27:35', '2026-02-01 17:27:35', NULL),
(7, 'intervencion_3.docx', 1, 'archivos/legajo_1/intervencion_3.docx', NULL, NULL, '2026-02-01 17:27:35', '2026-02-01 17:27:35', NULL),
(8, 'legajo_4.docx', 4, 'archivos/legajo_4/legajo_4.docx', NULL, NULL, '2026-02-02 15:47:36', '2026-02-02 15:47:36', NULL),
(9, 'intervencion_4.docx', 4, 'archivos/legajo_4/intervencion_4.docx', NULL, NULL, '2026-02-02 16:29:52', '2026-02-02 16:29:52', NULL),
(10, 'intervencion_5.docx', 4, 'archivos/legajo_4/intervencion_5.docx', NULL, NULL, '2026-02-02 16:38:28', '2026-02-02 16:38:28', NULL),
(11, 'legajo_5.docx', 5, 'archivos/legajo_5/legajo_5.docx', NULL, NULL, '2026-02-02 17:52:11', '2026-02-02 17:52:11', NULL),
(12, 'legajo_6.docx', 6, 'archivos/legajo_6/legajo_6.docx', NULL, NULL, '2026-02-02 17:55:52', '2026-02-02 17:55:52', NULL),
(13, 'legajo_7.docx', 7, 'archivos/legajo_7/legajo_7.docx', NULL, NULL, '2026-02-02 18:26:41', '2026-02-02 18:26:41', NULL),
(14, 'legajo_8.docx', 8, 'archivos/legajo_8/legajo_8.docx', NULL, NULL, '2026-02-02 18:35:10', '2026-02-02 18:35:10', NULL),
(15, 'intervencion_6.docx', 8, 'archivos/legajo_8/intervencion_6.docx', NULL, NULL, '2026-02-03 15:06:54', '2026-02-03 15:06:54', NULL),
(16, 'intervencion_7.docx', 5, 'archivos/legajo_5/intervencion_7.docx', NULL, NULL, '2026-02-08 16:39:32', '2026-02-08 16:39:32', NULL),
(17, 'intervencion_8.docx', 5, 'archivos/legajo_5/intervencion_8.docx', NULL, NULL, '2026-02-08 16:43:29', '2026-02-08 16:43:29', NULL),
(18, 'legajo_9.docx', 9, 'archivos/legajo_9/legajo_9.docx', NULL, NULL, '2026-02-12 16:26:10', '2026-02-12 16:26:10', NULL),
(19, 'legajo_10.docx', 10, 'archivos/legajo_10/legajo_10.docx', NULL, NULL, '2026-02-12 16:34:48', '2026-02-12 16:34:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `barrio`
--

CREATE TABLE `barrio` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_localidad` bigint UNSIGNED NOT NULL,
  `zona_barrio_id` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barrio`
--

INSERT INTO `barrio` (`id`, `nombre`, `id_localidad`, `zona_barrio_id`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Santa Teresita', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(2, 'Las Mellizas', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(3, 'Azopardo', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(4, 'Yaguaron', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(5, 'San Jorge', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(6, 'Castelli', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(7, 'San Martin', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(8, 'Suizo', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(9, 'Parque Norte', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(10, 'Parque Sarmiento', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(11, '25 de Mayo', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(12, 'Santa Clara', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(13, 'Moreno', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(14, 'Bola de Oro', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(15, 'San Cayetano', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(16, 'Prado Español', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(17, 'Alto Verde', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(18, 'San Pablo', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(19, 'La Loma', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(20, 'Guena', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(21, 'Asonia', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(22, 'Fraga', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(23, 'Martinez', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(24, 'Lares', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(25, 'Jose Ingenieros', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(26, '14 de Abril', 5, 1, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(27, 'Urquiza', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(28, 'Don Bosco', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(29, 'Obrero', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(30, 'Cavalli', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(31, 'Padre D´Amico', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(32, 'Química', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(33, 'Belgrano', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(34, 'San Isidro', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(35, 'Ponce de León', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(36, 'Saavedra', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(37, 'Los Fresnos', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(38, 'Alcoholera', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(39, 'Astul Urquiaga', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(40, 'Super Usina', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(41, 'Golf Club', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(42, 'Oeste', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(43, 'Lanza', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(44, 'Garetto', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(45, 'Evita', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(46, 'Santa Cecilia', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(47, 'Ginés García', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(48, 'ITEC', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(49, 'San Francisco', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(50, 'La Florida', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(51, 'General Mosconi', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(52, 'Mitre', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(53, 'Irigoyen', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(54, 'Villa María', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(55, 'Los Viñedos', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(56, '12 de Marzo', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(57, 'Don Americo', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(58, 'Parque Córdoba', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(59, 'Colombo', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(60, 'Malvinas', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(61, 'Virgen del Rosario', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(62, 'Colombini', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(63, '21 de Septiembre', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(64, 'Las Viñas', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(65, 'Pezzi', 5, 3, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(66, 'Las Flores', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(67, 'Juan XXIII', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(68, 'Del Carmen', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(69, 'Primavera', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(70, 'Ponte', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(71, '17 de Octubre', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(72, 'Los Pinos', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(73, 'Savio', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(74, 'Santa Rosa', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(75, '9 de Julio', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(76, 'Virgen de Luján', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(77, 'Trípoli', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(78, 'California', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(79, 'Parque Avamba´e', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(80, 'Avamba´e', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(81, '7 de Septiembre', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(82, 'San Eduardo', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(83, 'Guemes', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(84, 'Plastiversal', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(85, 'Somisa', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(86, 'Sironi', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(87, 'Ayres del Sur', 5, 2, NULL, NULL, '2024-10-23 05:25:50', NULL, NULL),
(88, 'CENTRO', 5, 4, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(89, 'La Emilia', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(90, 'Villa Riccio', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(91, 'Villa Canto', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(92, 'Villa Campi', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(93, 'Campos Salles', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(94, 'General Rojo', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(95, 'Conesa', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(96, 'Erezcano', 5, 5, NULL, NULL, '2026-01-19 17:28:01', NULL, NULL),
(97, 'Los Provincianos', 5, 2, NULL, NULL, NULL, NULL, NULL),
(98, 'Piolin', 5, 2, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `causa_penal`
--

CREATE TABLE `causa_penal` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `articulo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `causa_penal`
--

INSERT INTO `causa_penal` (`id`, `nombre`, `articulo`, `created_at`, `updated_at`) VALUES
(1, 'Homicidio simple', 'Art. 79 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(2, 'Homicidio agravado', 'Art. 80 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(3, 'Homicidio culposo', 'Art. 84 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(4, 'Lesiones leves', 'Art. 89 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(5, 'Lesiones graves', 'Art. 90 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(6, 'Lesiones gravísimas', 'Art. 91 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(7, 'Violencia de género', 'Ley 26.485', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(8, 'Amenazas', 'Art. 149 bis CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(9, 'Coacción', 'Art. 149 ter CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(10, 'Privación ilegítima de la libertad', 'Art. 141 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(11, 'Secuestro extorsivo', 'Art. 170 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(12, 'Abuso sexual simple', 'Art. 119 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(13, 'Abuso sexual agravado', 'Art. 119 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(14, 'Corrupción de menores', 'Art. 125 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(15, 'Grooming', 'Ley 27.737', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(16, 'Explotación sexual', 'Art. 127 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(17, 'Trata de personas', 'Ley 26.364', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(18, 'Robo simple', 'Art. 164 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(19, 'Robo agravado', 'Art. 166 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(20, 'Robo con arma', 'Art. 166 inc. 2 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(21, 'Hurto', 'Art. 162 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(22, 'Hurto agravado', 'Art. 163 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(23, 'Daños', 'Art. 183 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(24, 'Usurpación', 'Art. 181 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(25, 'Estafa', 'Art. 172 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(26, 'Defraudación', 'Art. 173 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(27, 'Administración fraudulenta', 'Art. 173 inc. 7 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(28, 'Falsificación de documento público', 'Art. 292 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(29, 'Falsificación de documento privado', 'Art. 296 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(30, 'Uso de documento falso', 'Art. 296 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(31, 'Tenencia de estupefacientes', 'Ley 23.737', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(32, 'Tenencia de estupefacientes para consumo personal', 'Ley 23.737', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(33, 'Comercialización de estupefacientes', 'Ley 23.737', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(34, 'Tráfico de estupefacientes', 'Ley 23.737', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(35, 'Portación ilegal de arma de fuego', 'Ley 20.429', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(36, 'Tenencia ilegal de arma de fuego', 'Ley 20.429', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(37, 'Disparo de arma de fuego', 'Art. 104 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(38, 'Resistencia a la autoridad', 'Art. 239 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(39, 'Atentado contra la autoridad', 'Art. 237 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(40, 'Desobediencia judicial', 'Art. 239 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(41, 'Falso testimonio', 'Art. 275 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(42, 'Encubrimiento', 'Art. 277 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(43, 'Abandono de persona', 'Art. 106 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(44, 'Omisión de auxilio', 'Art. 108 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(45, 'Incumplimiento de los deberes de asistencia familiar', 'Ley 13.944', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(46, 'Violación de domicilio', 'Art. 150 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(47, 'Usurpación de identidad', 'Art. 139 CP', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(48, 'Lavado de activos', 'Ley 25.246', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(49, 'Evasión tributaria', 'Ley 24.769', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(50, 'Delitos informáticos', 'Ley 26.388', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(51, 'Acceso indebido a sistema informático', 'Ley 26.388', '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(52, 'Averiguación de ilícito', NULL, '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(53, 'Averiguación de paradero', NULL, '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(54, 'Averiguación de causales de muerte', NULL, '2026-01-31 04:22:19', '2026-01-31 04:22:19'),
(55, 'Robo en tentativa', 'Art. 42', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cud`
--

CREATE TABLE `cud` (
  `id` bigint UNSIGNED NOT NULL,
  `numero_cud` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provincia` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `vigencia` date DEFAULT NULL,
  `vencimiento` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cud`
--

INSERT INTO `cud` (`id`, `numero_cud`, `provincia`, `observaciones`, `vigencia`, `vencimiento`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(2, '1245', 'Chaco', '---', '2025-12-30', '2026-01-29', '2026-01-31 04:38:52', 1, NULL, '2026-01-31 16:09:17', NULL),
(3, '8888', 'Entre Ríos', 'h', '2025-12-31', '2026-01-31', '2026-01-31 16:32:36', NULL, NULL, '2026-01-31 16:32:36', NULL),
(4, '777', 'Buenos Aires', '---', '2026-01-01', '2026-01-31', '2026-01-31 16:33:23', NULL, NULL, '2026-01-31 16:33:23', NULL),
(5, '12345', 'Buenos Aires', 'ww', '2026-02-08', '2026-02-20', '2026-02-08 16:37:56', NULL, NULL, '2026-02-08 16:37:56', NULL),
(6, '12121', 'Buenos Aires', '2', '2026-02-04', '2026-02-15', '2026-02-08 16:38:25', NULL, NULL, '2026-02-08 16:38:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `derivacion`
--

CREATE TABLE `derivacion` (
  `id` bigint UNSIGNED NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `derivacion`
--

INSERT INTO `derivacion` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'PRESENTACION ESPONTANEA', '2026-01-08 15:10:08', NULL),
(2, 'PODER JUDICIAL', '2026-01-08 15:10:08', NULL),
(3, 'SALUD', '2026-01-08 15:10:08', NULL),
(4, 'SALUD-CPA', '2026-01-08 15:10:08', NULL),
(5, 'EDUCACIÓN', '2026-01-08 15:10:08', NULL),
(6, 'SEGURIDAD', '2026-01-08 15:10:08', NULL),
(7, 'OPNyA-CENTRO CERRADO RESP. PENAL JUV.', '2026-01-08 15:10:08', NULL),
(8, 'OPNyA-CENTRO DE REFERENCIA', '2026-01-08 15:10:08', NULL),
(9, 'OPNyA-DIRECCIONES DEL OPNyA', '2026-01-08 15:10:08', NULL),
(10, 'OPNyA-LÍNEA 102(CUIDA NIÑOS)', '2026-01-08 15:10:08', NULL),
(11, 'OPNyA-PROGRAMAS DEL OPNyA', '2026-01-08 15:10:08', NULL),
(12, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-CABA', '2026-01-08 15:10:08', NULL),
(13, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-NACION(CENNAF)', '2026-01-08 15:10:08', NULL),
(14, 'ORGANISMOS NIÑEZ Y ADOLESCENCIA-OTRAS PROVINCIAS', '2026-01-08 15:10:08', NULL),
(15, 'ONG', '2026-01-08 15:10:08', NULL),
(16, 'ANSES', '2026-01-08 15:10:08', NULL),
(17, 'PROGRAMA ENVIÓN', '2026-01-08 15:10:08', NULL),
(18, 'DEFENSORÍA DEL NIÑO-DEFENSA DE ABOGADOS', '2026-01-08 15:10:08', NULL),
(19, 'PROGRAMA SOCIO-COMUNITARIO', '2026-01-08 15:10:08', NULL),
(20, 'PROGRAMA MUNICIPAL', '2026-01-08 15:10:08', NULL),
(21, 'PROGRAMA DE CALLE', '2026-01-08 15:10:08', NULL),
(22, 'MINISTERIO DESARROLLO SOCIAL DE LA NACIÓN', '2026-01-08 15:10:08', NULL),
(23, 'MINISTERIO DE TRABAJO PCIA BS. AS.', '2026-01-08 15:10:08', NULL),
(24, 'REGISTRO NAC. DE PERSONAS MENORES EXTRAVIADAS', '2026-01-08 15:10:08', NULL),
(25, 'MIN. DE JUSTICIA Y DD HH DE LA NACION', '2026-01-08 15:10:08', NULL),
(26, 'SECRETARÍA DE DD HH PCIA DE BUENOS AIRES', '2026-01-08 15:10:08', NULL),
(27, 'MINISTERIO DE LA MUJERES, GÉNEROS Y DIVERSIDAD DE LA NACIÓN', '2026-01-08 15:10:08', NULL),
(28, 'DEFENSOR DEL PUEBLO DE LA PCIA DE BUENOS AIRES', '2026-01-08 15:10:08', NULL),
(29, 'MIGRACIONES', '2026-01-08 15:10:08', NULL),
(30, 'REGISTRO CIVIL', '2026-01-08 15:10:08', NULL),
(31, 'MUNICIPIO', '2026-01-08 15:10:08', NULL),
(32, 'SERVICIO PENITENCIARIO', '2026-01-08 15:10:08', NULL),
(33, 'MINISTERIO DE DESARROLLO SOCIAL PCIA DE BS. AS.', '2026-01-08 15:10:08', NULL),
(34, 'CAVAJ(CENTRO DE ASISTENCIA A VICTIMAS Y ACCESO A JUSTICIA)', '2026-01-08 15:10:08', NULL),
(35, 'MINISTERIO DE LAS MUJERES, POLÍTICAS DE GENERO Y DIVERSIDAD SEXUAL PCIA BS. AS.', '2026-01-08 15:10:08', NULL),
(36, 'OPISU(ORGANISMO PCIAL INTEGRACIO SOCIAL Y URBANA)', '2026-01-08 15:10:08', NULL),
(37, 'OFICINA DE VIOLENCIA DOMÉSTICA DE LA CORTE SUPREMA DE LA NACIÓN(OVB)', '2026-01-08 15:10:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `encargado`
--

CREATE TABLE `encargado` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dni` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_localidad` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `encargado`
--

INSERT INTO `encargado` (`id`, `nombre`, `apellido`, `dni`, `telefono`, `direccion`, `id_localidad`, `created_at`, `updated_at`, `deleted_at`, `updated_by`, `deleted_by`) VALUES
(1, 'José Pablo', 'Correa', '26512720', '3364-635012', 'Italia 259', 5, '2026-01-31 01:22:19', '2026-01-31 01:22:19', NULL, NULL, NULL),
(2, 'Victoria', 'Gianelli', '4358933', '3364-362453', 'Rivadavia 463', 5, '2026-01-31 01:22:19', '2026-01-31 01:22:19', NULL, NULL, NULL),
(3, 'Soledad', 'Belaza', '31850408', '3364-526704', 'Mansilla 1028', 5, '2026-01-31 01:22:19', '2026-01-31 01:22:19', NULL, NULL, NULL),
(4, 'Natalia Luján', 'Sarli', '26388940', '3364-624290', 'Echeverria 15', 5, '2026-01-31 01:22:19', '2026-01-31 01:22:19', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `escolaridades`
--

CREATE TABLE `escolaridades` (
  `id` bigint UNSIGNED NOT NULL,
  `legajo_id` bigint UNSIGNED NOT NULL,
  `concurre` tinyint(1) NOT NULL DEFAULT '0',
  `institucion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nivel` enum('Primario','Secundario','Secundario Tecnico') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion_institucion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `escolaridades`
--

INSERT INTO `escolaridades` (`id`, `legajo_id`, `concurre`, `institucion`, `nivel`, `anio`, `direccion_institucion`, `created_at`, `updated_at`) VALUES
(5, 1, 1, 'isft38', 'Secundario', '3ro', 'ii876', '2026-02-24 18:19:08', '2026-02-24 18:19:16');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genero`
--

CREATE TABLE `genero` (
  `id` bigint UNSIGNED NOT NULL,
  `descripcion` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genero`
--

INSERT INTO `genero` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'HOMBRE', NULL, NULL),
(2, 'MUJER', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `intervenciones`
--

CREATE TABLE `intervenciones` (
  `id` bigint UNSIGNED NOT NULL,
  `fecha` date DEFAULT NULL,
  `tipo_intervencion_id` bigint UNSIGNED DEFAULT NULL,
  `legajo_id` bigint UNSIGNED NOT NULL,
  `derivacion_id` bigint UNSIGNED DEFAULT NULL,
  `problematica_id` bigint UNSIGNED DEFAULT NULL,
  `sub_problematica_id` bigint UNSIGNED DEFAULT NULL,
  `descripcion` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `intervenciones`
--

INSERT INTO `intervenciones` (`id`, `fecha`, `tipo_intervencion_id`, `legajo_id`, `derivacion_id`, `problematica_id`, `sub_problematica_id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, '2026-02-19', 6, 1, 34, 6, 20, '--', '2026-02-01 17:22:32', '2026-02-01 17:22:32'),
(2, '2026-02-24', 92, 1, 18, 1, 13, '---', '2026-02-01 17:22:57', '2026-02-01 17:22:57'),
(3, '2026-02-14', 15, 1, 34, 6, 51, '---', '2026-02-01 17:27:35', '2026-02-01 17:27:35'),
(4, '2026-02-16', 92, 4, 16, 9, 6, '--', '2026-02-02 16:29:52', '2026-02-02 16:29:52'),
(5, '2026-02-08', 5, 4, 16, 6, 18, '---', '2026-02-02 16:38:28', '2026-02-02 16:38:28'),
(6, '2026-02-16', 14, 8, 16, 6, 19, 'gg', '2026-02-03 15:06:50', '2026-02-03 15:06:50'),
(7, '2026-02-16', 18, 5, 22, 11, 54, '22', '2026-02-08 16:39:30', '2026-02-08 16:39:30'),
(8, '2026-02-20', 142, 5, 15, 1, 1, 's', '2026-02-08 16:43:29', '2026-02-08 16:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `legajo`
--

CREATE TABLE `legajo` (
  `id` bigint UNSIGNED NOT NULL,
  `organismo_id` bigint UNSIGNED DEFAULT NULL,
  `fase` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(700) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dni` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_genero` bigint UNSIGNED DEFAULT NULL,
  `fecha_ingreso` date NOT NULL,
  `motivo_ingreso` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_referente_familiar` bigint UNSIGNED DEFAULT NULL,
  `id_encargado` bigint UNSIGNED NOT NULL,
  `id_localidad` bigint UNSIGNED NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_barrio` bigint UNSIGNED DEFAULT NULL,
  `id_cud` bigint UNSIGNED DEFAULT NULL,
  `id_problematica` bigint UNSIGNED DEFAULT NULL,
  `id_sub` bigint UNSIGNED DEFAULT NULL,
  `numero` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legajo`
--

INSERT INTO `legajo` (`id`, `organismo_id`, `fase`, `nombre`, `apellido`, `dni`, `id_genero`, `fecha_ingreso`, `motivo_ingreso`, `id_referente_familiar`, `id_encargado`, `id_localidad`, `fecha_nacimiento`, `telefono`, `direccion`, `id_barrio`, `id_cud`, `id_problematica`, `id_sub`, `numero`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'FASE 1', 'Juan Segundo', 'Cian', '45032239', 1, '2026-01-21', '---', NULL, 2, 5, '2003-11-06', '03364318066', 'Almafuerte 748', 34, 2, 3, 12, 'SNSN1', '2026-01-31 04:25:15', 1, NULL, '2026-02-02 15:26:09', NULL),
(2, 7, 'FASE 1', 'Hernan', 'Vilchez', '12345678', 1, '2026-01-01', '---', NULL, 2, 5, '2000-02-02', '12345678', 'paraguay 1', 14, 4, 3, 13, 'SNSN2', '2026-01-31 16:11:07', 1, NULL, '2026-01-31 16:33:23', NULL),
(3, 1, 'FASE 2', 'Bruno', 'Massoco', '1234567', 1, '2026-02-13', '===', NULL, 2, 5, '2001-04-04', '12345', 'AAWS 123', 17, NULL, 3, 12, 'SNSN3', '2026-02-01 17:14:13', NULL, NULL, '2026-02-01 17:14:13', NULL),
(4, 8, 'FASE 2', 'Juan Tercero', 'Cian', '45032237', 1, '2026-02-03', '---', NULL, 2, 5, '2004-01-03', '03364318066', 'Almafuerte 748', 17, NULL, 15, 63, 'SNSN4', '2026-02-02 15:47:33', 1, NULL, '2026-02-02 17:51:15', NULL),
(5, 1, 'FASE 2', 'mm', 'mm', '1212', 2, '2025-12-31', '===', NULL, 2, 5, '2019-01-09', '112', '21', 95, 6, 3, 12, 'SNSN5', '2026-02-02 17:52:11', 8, NULL, '2026-02-08 16:38:25', NULL),
(6, 8, 'FASE 2', 'EDED', 'EDED', '45032233', 2, '2025-09-28', 'SQ', NULL, 2, 5, '2012-09-12', '33', 'WSWS', 88, NULL, 13, 60, 'SNSN6', '2026-02-02 17:55:52', NULL, NULL, '2026-02-02 17:55:52', NULL),
(7, 2, 'FASE 1', 'ss', 'ss', '33', 2, '2016-11-13', '--', NULL, 2, 5, '2012-02-21', '22', 'cd', 63, NULL, 1, 3, 'SNSN7', '2026-02-02 18:26:40', NULL, NULL, '2026-02-02 18:26:40', NULL),
(8, 1, 'FASE 2', 'Juan Segundo', 'Cian', '45032231', 2, '2026-02-19', '.', NULL, 1, 5, '2014-03-31', '03364318066', 'Almafuerte 748', 96, NULL, 3, 13, 'SNSN8', '2026-02-02 18:35:10', NULL, NULL, '2026-02-02 18:35:10', NULL),
(9, 7, 'S', 'PEDRO', 'PEREZ', '7373', 1, '2026-02-02', 'B', NULL, 2, 5, '2009-12-08', '73737', '383S', 34, NULL, 12, NULL, 'SNSN9', '2026-02-12 16:26:08', NULL, NULL, '2026-02-12 16:26:08', NULL),
(10, 3, NULL, 'TATA', 'TALLAMI', '111', 1, '2026-02-11', 'QADSUGDASDUASUDBSAIUBDIAUSBDUBSAIUDBSAUIDASBDSABDIUSABDIUSAD', NULL, 2, 5, '2026-02-10', NULL, 'a', 89, NULL, 1, 1, 'SNSN10', '2026-02-12 16:34:48', 8, NULL, '2026-02-13 18:02:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `legajo_causa_penal`
--

CREATE TABLE `legajo_causa_penal` (
  `id` bigint UNSIGNED NOT NULL,
  `legajo_id` bigint UNSIGNED NOT NULL,
  `causa_penal_id` bigint UNSIGNED NOT NULL,
  `IPP` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legajo_causa_penal`
--

INSERT INTO `legajo_causa_penal` (`id`, `legajo_id`, `causa_penal_id`, `IPP`, `created_at`, `updated_at`, `fecha`, `descripcion`) VALUES
(1, 1, 48, '89021121122', '2026-02-01 18:19:46', '2026-02-01 18:19:46', '2026-02-04', '---'),
(2, 1, 30, '89021121112', '2026-02-01 18:21:22', '2026-02-01 18:21:22', '2026-02-10', '---'),
(3, 1, 39, '89021124342', '2026-02-01 18:21:55', '2026-02-01 18:21:55', '2026-02-20', '---'),
(4, 4, 11, '23456789', '2026-02-02 16:51:07', '2026-02-02 16:51:07', '2026-02-17', '----'),
(5, 4, 15, '2345678', '2026-02-02 16:51:26', '2026-02-02 16:51:26', '2026-03-04', 'vbn'),
(6, 4, 17, '43567', '2026-02-02 16:51:42', '2026-02-02 16:51:42', '2026-02-20', 'f'),
(7, 3, 15, '456', '2026-02-02 16:52:30', '2026-02-02 16:52:30', '2026-02-21', 'er'),
(8, 2, 17, '5678', '2026-02-02 16:52:52', '2026-02-02 16:52:52', '2026-02-21', 'h'),
(9, 5, 2, '234', '2026-02-08 16:44:10', '2026-02-08 16:44:10', '2025-10-30', 'q'),
(12, 10, 41, '2345-878.8881', '2026-02-12 18:28:51', '2026-02-12 18:28:51', '2026-02-08', 'aa'),
(13, 10, 54, '229', '2026-02-12 18:29:04', '2026-02-12 18:29:04', '2026-02-12', 'Q');

-- --------------------------------------------------------

--
-- Table structure for table `legajo_referente`
--

CREATE TABLE `legajo_referente` (
  `id` bigint UNSIGNED NOT NULL,
  `legajo_id` bigint UNSIGNED NOT NULL,
  `referente_familiar_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `legajo_referente`
--

INSERT INTO `legajo_referente` (`id`, `legajo_id`, `referente_familiar_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-01-31 04:26:30', '2026-01-31 04:26:30'),
(2, 2, 2, '2026-01-31 16:36:56', '2026-01-31 16:36:56'),
(3, 2, 3, '2026-01-31 18:17:25', '2026-01-31 18:17:25'),
(4, 6, 4, '2026-02-08 16:15:25', '2026-02-08 16:15:25'),
(5, 5, 5, '2026-02-08 16:38:55', '2026-02-08 16:38:55');

-- --------------------------------------------------------

--
-- Table structure for table `localidad`
--

CREATE TABLE `localidad` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `codigo_postal` int NOT NULL,
  `id_provincia` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `localidad`
--

INSERT INTO `localidad` (`id`, `nombre`, `codigo_postal`, `id_provincia`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(2, 'La Plata', 1900, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(3, 'Mar del Plata', 7601, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(4, 'Bahía Blanca', 8000, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(5, 'San Nicolás de los Arroyos', 2900, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(6, 'Tandil', 7000, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(7, 'Olavarría', 7400, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(8, 'Junín', 6000, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(9, 'Pergamino', 2700, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(10, 'San Isidro', 1642, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(11, 'Luján', 6700, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(12, 'Zárate', 2800, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(13, 'Campana', 2804, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(14, 'General Pueyrredón', 7600, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(15, 'La Matanza', 1702, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(16, 'San Fernando', 1646, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(17, 'Tres de Febrero', 1651, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(18, 'San Miguel', 1663, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(19, 'Lomas de Zamora', 1832, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(20, 'Quilmes', 1879, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(21, 'Avellaneda', 1870, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(22, 'Berazategui', 1884, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(23, 'Ituzaingó', 1714, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(24, 'Morón', 1708, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(25, 'Florencio Varela', 1888, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(26, 'San Martín', 1650, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(27, 'Vicente López', 1638, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(28, 'San Fernando del Valle de Catamarca', 4700, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(29, 'Ramallo', 2915, 1, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(30, 'Andalgalá', 4740, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(31, 'Belén', 4750, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(32, 'Tinogasta', 5340, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(33, 'Santa María', 4742, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(34, 'Fiambalá', 4733, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(35, 'La Merced', 4753, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(36, 'Aconquija', 4741, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(37, 'San José', 4701, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(38, 'Saujil', 5335, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(39, 'Pomán', 4724, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(40, 'Capayán', 4722, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(41, 'Valle Viejo', 4718, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(42, 'Ancasti', 4747, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(43, 'El Rodeo', 4730, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(44, 'Los Altos', 4709, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(45, 'Puerta de Corral Quemado', 4745, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(46, 'La Puerta', 4703, 2, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(47, 'Resistencia', 3500, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(48, 'Barranqueras', 3503, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(49, 'Fontana', 3506, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(50, 'Presidencia Roque Sáenz Peña', 3700, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(51, 'Villa Ángela', 3541, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(52, 'Charata', 3730, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(53, 'Machagai', 3708, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(54, 'Las Breñas', 3722, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(55, 'Quitilipi', 3540, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(56, 'Tres Isletas', 3535, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(57, 'General Pinedo', 3703, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(58, 'La Leonesa', 3511, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(59, 'Puerto Tirol', 3519, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(60, 'Colonia Benítez', 3513, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(61, 'Puerto Vilelas', 3507, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(62, 'Margarita Belén', 3505, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(63, 'General San Martín', 3542, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(64, 'San Bernardo', 3706, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(65, 'Juan José Castelli', 3705, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(66, 'Coronel Du Graty', 3724, 3, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(67, 'Comodoro Rivadavia', 9000, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(68, 'Puerto Madryn', 9120, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(69, 'Trelew', 9100, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(70, 'Rawson', 9103, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(71, 'Esquel', 9200, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(72, 'Gaiman', 9105, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(73, 'Trevelin', 9203, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(74, 'Dolavon', 9101, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(75, 'Rada Tilly', 9001, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(76, 'Sarmiento', 9005, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(77, 'Lago Puelo', 9211, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(78, 'Río Mayo', 9011, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(79, 'Río Senguer', 9017, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(80, 'Gobernador Costa', 9221, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(81, 'Paso de Indios', 9023, 4, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(82, 'Córdoba', 5000, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(83, 'Villa María', 5900, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(84, 'Río Cuarto', 5800, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(85, 'San Francisco', 2400, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(86, 'Jesús María', 5220, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(87, 'Villa Carlos Paz', 5152, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(88, 'La Falda', 5172, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(89, 'Cosquín', 5166, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(90, 'Alta Gracia', 5186, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(91, 'Bell Ville', 2550, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(92, 'Villa Allende', 5105, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(93, 'Rio Tercero', 5850, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(94, 'Villa Dolores', 5870, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(95, 'Río Ceballos', 5111, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(96, 'Arroyito', 2440, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(97, 'Mina Clavero', 5889, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(98, 'Villa General Belgrano', 5194, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(99, 'Marcos Juárez', 2580, 5, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(100, 'Corrientes', 3400, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(101, 'Goya', 3450, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(102, 'Mercedes', 3471, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(103, 'Ituzaingó', 3302, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(104, 'Santo Tomé', 3340, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(105, 'Curuzú Cuatiá', 3470, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(106, 'Bella Vista', 3452, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(107, 'Esquina', 3229, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(108, 'Empedrado', 3416, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(109, 'Monte Caseros', 3220, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(110, 'Saladas', 3451, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(111, 'Virasoro', 3342, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(112, 'San Lorenzo', 3425, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(113, 'La Cruz', 3226, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(114, 'Paso de los Libres', 3230, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(115, 'Alvear', 3424, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(116, 'San Luis del Palmar', 3407, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(117, 'Berón de Astrada', 3414, 6, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(118, 'Paraná', 3100, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(119, 'Concordia', 3200, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(120, 'Gualeguaychú', 2821, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(121, 'Gualeguay', 2820, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(122, 'Victoria', 3153, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(123, 'Villaguay', 3240, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(124, 'La Paz', 3190, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(125, 'Colón', 3280, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(126, 'Federal', 3181, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(127, 'Chajarí', 3228, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(128, 'Diamante', 3105, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(129, 'San José', 3283, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(130, 'Crespo', 3116, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(131, 'Ramírez', 3113, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(132, 'Rosario del Tala', 3170, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(133, 'San Justo', 3195, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(134, 'Pueblo Belgrano', 3180, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(135, 'Pueblo General Alvear', 3175, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(136, 'Salto', 3224, 7, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(137, 'Mendoza', 5500, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(138, 'San Rafael', 5600, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(139, 'Godoy Cruz', 5501, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(140, 'Luján de Cuyo', 5505, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(141, 'Guaymallén', 5519, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(142, 'Las Heras', 5502, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(143, 'Maipú', 5515, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(144, 'Junín', 5512, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(145, 'San Martín', 5560, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(146, 'Tupungato', 5565, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(147, 'Malargüe', 5613, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(148, 'Rivadavia', 5562, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(149, 'General Alvear', 5623, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(150, 'Villa Nueva', 5516, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(151, 'Las Compuertas', 5547, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(152, 'San Carlos', 5567, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(153, 'San José del Carril', 5537, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(154, 'Rincón del Indio', 5555, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(155, 'La Consulta', 5568, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(156, 'Parque General San Martín', 5518, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(157, 'El Carrizal', 5520, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(158, 'Tunuyán', 5561, 8, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(159, 'Santa Rosa', 6370, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(160, 'General Alvear', 6070, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(161, 'Toay', 6300, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(162, 'Catriló', 6109, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(163, 'General Pico', 6360, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(164, 'Intendente Alvear', 6343, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(165, 'Macachín', 6316, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(166, 'Realicó', 6150, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(167, 'Santo Tomás', 6332, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(168, 'Victorica', 6338, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(169, 'Rancul', 6307, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(170, 'Pico de Orizaba', 6113, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(171, 'Puelches', 6120, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(172, 'Ceballos', 6351, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(173, 'Chamaico', 6340, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(174, 'Lonquimay', 6176, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(175, 'Rucanelo', 6116, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(176, 'Bernasconi', 6100, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(177, 'Chamanal', 6152, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(178, 'Huantraico', 6095, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(179, 'Rivadavia', 6350, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(180, 'La Maruja', 6118, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(181, 'Puelches', 6349, 9, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(182, 'Carhué', 6465, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(183, 'Guaminí', 6461, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(184, 'Daireaux', 6460, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(185, 'Adolfo Alsina', 6462, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(186, 'Salliqueló', 6463, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(187, 'Pihué', 6466, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(188, 'Pehuajó', 6468, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(189, 'Trenque Lauquen', 6469, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(190, 'General Villegas', 6470, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(191, 'Intendente Alvear', 6471, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(192, 'Trevino', 6482, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(193, 'Banderaló', 6483, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(194, 'Guaminí', 6484, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(195, 'Dorrego', 6485, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(196, 'San Miguel del Monte', 6486, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(197, 'General La Madrid', 6487, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(198, 'Tornquist', 6488, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(199, 'Laprida', 6489, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(200, 'Las Flores', 6490, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(201, 'Azul', 6491, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(202, 'Tandil', 6492, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(203, 'Berazategui', 6493, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(204, 'Zárate', 6494, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(205, 'General Alvear', 6495, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(206, 'General La Madrid', 6496, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(207, 'Castelli', 6497, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(208, 'General Alvear', 6498, 10, '2026-01-31 01:22:19', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000002_create_nivel_table', 1),
(2, '2014_10_12_000003_create_users_table', 1),
(3, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2026_01_28_123916_create_actas_table', 1),
(7, '2026_01_28_124441_create_provincia_table', 1),
(8, '2026_01_28_124443_create_localidad_table', 1),
(9, '2026_01_28_124444_create_zona_barrio_table', 1),
(10, '2026_01_28_124445_create_barrio_table', 1),
(11, '2026_01_28_131209_create_causa_penal_table', 1),
(12, '2026_01_28_132801_create_cud_table', 1),
(13, '2026_01_28_133238_create_derivacion_table', 1),
(14, '2026_01_28_133751_create_encargado_table', 1),
(15, '2026_01_28_133900_create_referente_familiar_table', 1),
(16, '2026_01_28_134019_create_genero_table', 1),
(17, '2026_01_28_134070_create_organismos_table', 1),
(18, '2026_01_28_134080_create_problematica_table', 1),
(19, '2026_01_28_134090_create_sub_problematica_table', 1),
(20, '2026_01_28_134100_create_legajo_table', 1),
(21, '2026_01_28_134101_create_legajo_referente_table', 1),
(22, '2026_01_28_134101_create_tipo_intervencion_table', 1),
(23, '2026_01_28_134102_create_intervenciones_table', 1),
(24, '2026_01_28_134456_create_legajo_causa_penal_table', 1),
(25, '2026_01_28_135834_create_registros_eliminados_table', 1),
(26, '2026_01_30_144307_add_unique_to_legajo_numero', 1),
(27, '2026_02_24_125305_create_escolaridades_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `nivel`
--

CREATE TABLE `nivel` (
  `id` bigint UNSIGNED NOT NULL,
  `nivel` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nivel`
--

INSERT INTO `nivel` (`id`, `nivel`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'inactivo', '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(2, 'administrador', '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(3, 'usuario', '2026-01-31 01:22:19', NULL, NULL, NULL, NULL),
(4, 'programador', '2026-01-31 01:22:19', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `organismos`
--

CREATE TABLE `organismos` (
  `id` bigint UNSIGNED NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organismos`
--

INSERT INTO `organismos` (`id`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'JUZ. FAM. N° 1', '2026-01-24 04:32:30', '2026-01-24 04:52:14'),
(2, 'JUZ. FAM. N° 2', '2026-01-24 04:32:30', '2026-01-24 04:52:14'),
(3, 'JUZ. FAM. N° 3', '2026-01-24 04:32:30', '2026-01-24 04:52:14'),
(4, 'FISCALÍA DE RESP. PENAL JUVENIL', '2026-01-24 04:51:04', '2026-01-24 04:51:04'),
(5, 'COMISARÍA 1RA', '2026-01-24 04:51:35', '2026-01-24 04:51:35'),
(6, 'COMISARÍA 2DA', '2026-01-24 04:51:35', '2026-01-24 04:51:35'),
(7, 'COMISARÍA 3RA', '2026-01-24 04:51:35', '2026-01-24 04:51:35'),
(8, 'COMISARÍA DE LA MUJER', '2026-01-24 04:51:35', '2026-01-24 04:51:35'),
(9, 'SERVICIO LOCAL', '2026-01-24 04:51:35', '2026-01-24 04:51:35');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('abaldani03@gmail.com', '$2y$12$6kAXEAZjw/z8gcoLzsdhZ..de2O9ytu6SThrf0y4aBZvUTvJ.yzZ6', '2026-02-07 00:01:44'),
('gmurisengo@gmail.com', '$2y$12$yKOW4e.ByZRS4txYm7CmaeqIZMK.DZzJEMTlUfjIfMIHCGy8V1grW', '2026-02-06 17:58:36'),
('juansegundocian@gmail.com', '$2y$12$d5jUO06kvEMKXDC2GPyByekxwE1rhKyhWZKw84JMFqYnLmsnVgLB.', '2026-02-07 00:21:22');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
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
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `deleted_by` int UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `problematica`
--

INSERT INTO `problematica` (`id`, `nombre`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Ausencia del adulto responsable', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(3, 'Maltrato', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(4, 'Negligencia', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(5, 'COVID 19', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(6, 'Abuso sexual', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(7, 'Explotacion', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(8, 'Falta de acceso a servicios', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(9, 'Discriminacion/Violencia institucional', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(10, 'Identidad', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(11, 'Responsabilidad penal juvenil', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(12, 'Consulta juridicas', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(13, 'Salud', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(15, 'Medidas de abrigo', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL),
(16, 'Otros', '2024-10-24 04:59:55', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `provincia`
--

CREATE TABLE `provincia` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `deleted_by` int UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `provincia`
--

INSERT INTO `provincia` (`id`, `nombre`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Buenos Aires', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(2, 'Catamarca', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(3, 'Chaco', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(4, 'Chubut', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(5, 'Córdoba', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(6, 'Corrientes', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(7, 'Entre Ríos', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(8, 'Formosa', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(9, 'Jujuy', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(10, 'La Pampa', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(11, 'La Rioja', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(12, 'Mendoza', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(13, 'Misiones', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(14, 'Neuquén', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(15, 'Río Negro', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(16, 'Salta', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(17, 'San Juan', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(18, 'San Luis', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(19, 'Santa Cruz', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(20, 'Santa Fe', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(21, 'Santiago del Estero', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(22, 'Tierra del Fuego', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL),
(23, 'Tucumán', '2024-10-23 05:25:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `referente_familiar`
--

CREATE TABLE `referente_familiar` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dni` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `edad` int DEFAULT NULL,
  `estado_civil` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `representante` tinyint(1) NOT NULL,
  `direccion` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `relacion` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_localidad` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `deleted_by` int UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `referente_familiar`
--

INSERT INTO `referente_familiar` (`id`, `nombre`, `apellido`, `telefono`, `dni`, `edad`, `estado_civil`, `representante`, `direccion`, `relacion`, `id_localidad`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'DANIELA', 'ABAL', '2222', '222', 21, 'CASADO', 1, '22', 'tio', 5, '2026-01-31 04:26:30', NULL, NULL, '2026-01-31 04:26:30', NULL),
(2, 'Juan Segundo', 'Cian', '2', '45', 22, 'CASADO', 1, 'Almafuerte 748', 'tio', 5, '2026-01-31 16:36:56', 1, NULL, '2026-01-31 16:55:48', NULL),
(3, 'Claudio', 'Perez', '3364123456', '12121212', 21, 'SOLTERO', 1, 'Calle falsa 123', 'padre', 5, '2026-01-31 18:17:25', 1, NULL, '2026-01-31 18:23:17', NULL),
(4, 'Juan Segundo', 'Cian', '3364318066', '6787654', 54, 'CASADO', 1, 'Almafuerte 748', 'hermano', 5, '2026-02-08 16:15:25', 5, NULL, '2026-02-08 16:15:46', NULL),
(5, 'Juan Segundo', 'Cian', '3364318066', '44', 33, 'SOLTERO', 1, 'Almafuerte 748', 'abuelo', 2, '2026-02-08 16:38:55', 8, NULL, '2026-02-08 16:39:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registros_eliminados`
--

CREATE TABLE `registros_eliminados` (
  `id` bigint UNSIGNED NOT NULL,
  `tabla` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registro` json NOT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NOT NULL,
  `motivo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_problematica`
--

CREATE TABLE `sub_problematica` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(600) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_problematica` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int UNSIGNED DEFAULT NULL,
  `deleted_by` int UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_problematica`
--

INSERT INTO `sub_problematica` (`id`, `nombre`, `id_problematica`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Progenitor/a privado de libertad', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(3, 'Progenitor con problematica de salud', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(4, 'Progenitor/a con mediante de prot.excepcional', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(5, 'Abandono por parte del guardador', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(6, 'Progenitora victima de femicidio', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(7, 'Niño hallado en la via publica', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(8, 'Bebe hallado en via publica', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(9, 'Madre decide der bebe en adopicion', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(10, 'Situacion de calle', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(11, 'Progenitor/a fallecido/s', 1, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(12, 'Fisico por parte de adulto/s responsable', 3, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(13, 'Fisico entre pares', 3, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(14, 'Psicologico hacia el NNoA', 3, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(15, 'NNoA victima de violencia de genero a su madre', 3, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(16, 'NNoA victima violencia de genero', 3, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(17, 'Negligencia', 4, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(18, 'Intrafamiliar del padre', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(19, 'Intrafamiliar de la madre', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(20, 'Intrafamiliar de la pareja de la madre', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(21, 'Intrafamiliar del abuelo', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(22, 'Intrafamiliar del hermano', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(23, 'Intrafamiliar del tio/a', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(24, 'Intrafamiliar por parte de otro/a', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(25, 'Intrafamiliar se desconoce perpetroador', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(26, 'por parte de referente comunitario', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(27, 'Extrafamiliar', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(28, 'Sexting', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(29, 'Grooming o ciberacoso', 6, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(30, 'Sexual sin calificacion de trata', 7, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(31, 'sexual con calificacion de trata', 7, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(32, 'Laboral sin calificacion de trata', 7, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(33, 'laboral con calificacion de trata', 7, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(34, 'Acceso a seguridad social', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(35, 'Educacion / desercion', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(36, 'Ecucacion / dificultades de acceso', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(37, 'Alimentacion', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(38, 'Vivienda / inminente desalojo', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(39, 'Vivienda / vivienda inadecuada', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(40, 'Vivienda / familia en situacion de calle', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(41, 'Integracion social/desarrollo competencia laboral', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(42, 'Integracion social / recreacion, cultura, deporte', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(43, 'Niños/as en contexto de encierro', 8, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(44, 'Seguridad', 9, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(45, 'Educacion', 9, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(46, 'Salud', 9, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(47, 'Poder judicial', 9, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(48, 'Organismo o dispositivos de proteccion', 9, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(49, 'Inscripcion', 10, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(50, 'Documentacion', 10, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(51, 'Genero', 10, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(52, 'Origen', 10, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(53, 'ART.63 LEY 13.634 (no publico)', 11, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(54, 'ART.63 LEY 13.634 (punible c/medida)', 11, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(55, 'Consulta juridicas', 12, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(56, 'Autolesion - intento de suicidio', 13, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(57, 'Consumo problematica de sustancias (adicciones)', 13, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(58, 'Mental', 13, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(59, 'Discapacidad', 13, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(60, 'Plan enia', 13, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(61, 'Med. de abrigo en institución', 15, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(62, 'Med. ampliada 60 días', 15, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(63, 'Med. ampliada 180 días', 15, '2024-10-24 05:02:08', NULL, NULL, NULL, NULL),
(64, 'SERVICIOS-EDUCACION', 8, '2024-10-24 06:07:50', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tipo_intervencion`
--

CREATE TABLE `tipo_intervencion` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tipo_intervencion`
--

INSERT INTO `tipo_intervencion` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'GESTIÓN DE VACANTE->SOLICITUD DE VACANTE INSTITUCIONAL', '2026-01-11 09:05:08', '2026-01-11 09:05:08'),
(2, 'ADOP.MED.ABRIGO 180 DÍAS->ACTA DE ADOPCIÓN', '2026-01-11 06:53:42', NULL),
(3, 'ADOP.MED.ABRIGO SIN FILIACIÓN->ACTA DE ADOPCIÓN', '2026-01-11 06:53:42', NULL),
(4, 'ADOP.MED.PROTECCIÓN->ACTA ACUERDO ADOPCIÓN MEDIDA(SALUD)', '2026-01-11 06:53:42', NULL),
(5, 'CAUTELAR LEY VIOLENCIA FLIAR->RECEPCIÓN OFICIO', '2026-01-11 06:53:42', NULL),
(6, 'ACTA->GENERAL', '2026-01-11 06:53:42', NULL),
(7, 'ACTA->TELEFÓNICA', '2026-01-11 06:53:42', NULL),
(8, 'ACTA->GUARDIA', '2026-01-11 06:53:42', NULL),
(9, 'ORIENTACIÓN->PRESENCIAL', '2026-01-11 06:53:42', NULL),
(10, 'ORIENTACIÓN->POR CELULAR DE GUARDIA', '2026-01-11 06:53:42', NULL),
(11, 'ORIENTACIÓN->EN CALLE', '2026-01-11 06:53:42', NULL),
(12, 'ORIENTACIÓN->TELEFÓNICA', '2026-01-11 06:53:42', NULL),
(13, 'ORIENTACIÓN->A SERVICIO LOCAL', '2026-01-11 06:53:42', NULL),
(14, 'ENTREVISTA->EN DOMICILIO', '2026-01-11 06:53:42', NULL),
(15, 'ENTREVISTA->EN CALLE', '2026-01-11 06:53:42', NULL),
(16, 'ENTREVISTA->TELEFÓNICA', '2026-01-11 06:53:42', NULL),
(17, 'ENTREVISTA->EN SEDE', '2026-01-11 06:53:42', NULL),
(18, 'ENTREVISTA->EN INSTITUCIÓN', '2026-01-11 06:53:42', NULL),
(19, 'ENTREVISTA->NO CONCURRE A ENTREVISTA', '2026-01-11 06:53:42', NULL),
(20, 'INFORME->GENERAL', '2026-01-11 06:53:42', NULL),
(21, 'INFORME->DE SEGUIMIENTO', '2026-01-11 06:53:42', NULL),
(22, 'INFORME->PSICOLÓGICO', '2026-01-11 06:53:42', NULL),
(23, 'INFORME->TRABAJADOR/A SOCIAL', '2026-01-11 06:53:42', NULL),
(24, 'INFORME->ACOMPAÑANTE TERAPEUTICO', '2026-01-11 06:53:42', NULL),
(25, 'INFORME->INFORME', '2026-01-11 06:53:42', NULL),
(26, 'INFORME->VIOLENCIA CONTRA NNYA-SOLICITA MEDIDA CAUTELAR', '2026-01-11 06:53:42', NULL),
(27, 'INFORME->ENCUENTRO DE VINCULACIÓN', '2026-01-11 06:53:42', NULL),
(28, 'GESTIÓN->GESTIONES PARA GARANTIZAR VACANTE EDUCATIVA', '2026-01-11 06:53:42', NULL),
(29, 'GESTIÓN->RECURSOS MUNICIPIO', '2026-01-11 06:53:42', NULL),
(30, 'GESTIÓN->RECURSOS ORGANISMO PROVINCIAL DE LA NIÑEZ Y ADOLESCENCIA', '2026-01-11 06:53:42', NULL),
(31, 'GESTIÓN->VARIAS', '2026-01-11 06:53:42', NULL),
(32, 'GESTIÓN->CONSTANCIA DE PARTO -0 A 12 AÑOS-', '2026-01-11 06:53:42', NULL),
(33, 'GESTIÓN->CONSTANCIA DE PARTO -13 A 18 AÑOS-', '2026-01-11 06:53:42', NULL),
(34, 'GESTIÓN->GESTIONES ASOCIADAS A IDENTIDAD', '2026-01-11 06:53:42', NULL),
(35, 'GESTIÓN->NOTA EXIMICIÓN DE PAGO RENAPER', '2026-01-11 06:53:42', NULL),
(36, 'GESTIÓN->GESTIÓN DE TURNO', '2026-01-11 06:53:42', NULL),
(37, 'GESTIÓN->GESTIÓN DE BECA SOSTEN(PREEGRESO/AUTOELEVAMIENTO)', '2026-01-11 06:53:42', NULL),
(38, 'GESTIÓN->TRAMITES POR DISCAPACIDAD', '2026-01-11 06:53:42', NULL),
(39, 'GESTIÓN->RESTITUCIÓN INTERNACIONAL DE NNYA', '2026-01-11 06:53:42', NULL),
(40, 'RECEPCIÓN->ACTA DE PROCEDIMIENTO POLICIAL -MOTIVOS VARIOS-', '2026-01-11 06:53:42', NULL),
(41, 'RECEPCIÓN->ACTA DE APREHESIÓN POLICIAL DEL NNOA(RES.2031/2023)', '2026-01-11 06:53:42', NULL),
(42, 'RECEPCIÓN->OFICIO LEGALIDAD DE LA MEDIDA', '2026-01-11 06:53:42', NULL),
(43, 'RECEPCIÓN->OFICIO JUDICIAL', '2026-01-11 06:53:42', NULL),
(44, 'RECEPCIÓN->RECEPCIÓN DE OFICIO-RESTRICCIÓN PERIMETRAL', '2026-01-11 07:03:59', NULL),
(45, 'RECEPCIÓN->INFORMES', '2026-01-11 07:03:59', NULL),
(46, 'RECEPCIÓN->INFORME CENTRO DE REFERENCIA', '2026-01-11 07:03:59', NULL),
(47, 'RECEPCIÓN->GUÍA DE TRÁMITE', '2026-01-11 07:03:59', NULL),
(48, 'RECEPCIÓN->DENUNCIA POLICIAL', '2026-01-11 07:03:59', NULL),
(49, 'RECEPCIÓN->DENUNCIA POR LÍNEA 102', '2026-01-11 07:03:59', NULL),
(50, 'RECEPCIÓN->EXPEDIENTES', '2026-01-11 07:03:59', NULL),
(51, 'RECEPCIÓN->DOCUMENTACIÓN DEL NNOA', '2026-01-11 07:03:59', NULL),
(52, 'RECEPCIÓN->SOLICITUD DE INTERVENCIÓN', '2026-01-11 07:03:59', NULL),
(53, 'RECEPCIÓN->NOTIFICACIÓN ELECTRÓNICA', '2026-01-11 07:03:59', NULL),
(54, 'REMITE->OFICIO A SERVICIO LOCAL', '2026-01-11 07:03:59', NULL),
(55, 'REMITE->INFORMES', '2026-01-11 07:03:59', NULL),
(56, 'REMITE->DOCUMENTACIÓN', '2026-01-11 07:03:59', NULL),
(57, 'REMITE->EXPEDIENTES', '2026-01-11 07:03:59', NULL),
(58, 'RESPONDE->OFICIO JUDICIAL', '2026-01-11 07:03:59', NULL),
(59, 'RESPONDE->NOTIFICACIÓN ELECTRÓNICA', '2026-01-11 07:03:59', NULL),
(60, 'RESPONDE->INFORME/NOTA', '2026-01-11 07:03:59', NULL),
(61, 'RESPONDE->GUÍA DE TRÁMITE', '2026-01-11 07:03:59', NULL),
(62, 'SOLICITA->PETICIÓN ABOGADO NNYA', '2026-01-11 07:03:59', NULL),
(63, 'SOLICITA->INFORME', '2026-01-11 17:23:53', NULL),
(64, 'SOLICITA->A LOCAL ACTUALICACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 17:23:53', NULL),
(65, 'SOLICITA->A ZONAL ACTUALICACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 17:23:53', NULL),
(66, 'SOLICITA->A HOGAR, CASA DE ABRIGO O PROGRAMA, ACTUALIZACIÓN DE DOCUMENTACIÓN FALTANTE', '2026-01-11 17:23:53', NULL),
(67, 'SOLICITA->BÚSQUEDA DE PARADERO', '2026-01-11 17:23:53', NULL),
(68, 'SOLICITA->FUERZA PÚBLICA', '2026-01-11 17:23:53', NULL),
(69, 'SOLICITA->A LOCAL ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 17:23:53', NULL),
(70, 'SOLICITA->A ZONAL ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 17:23:53', NULL),
(71, 'SOLICITA->A HOGAR, CASA DE ABRIGO O PROGRAMA, ACTUALIZACIÓN DE LEGAJO EN REUNA', '2026-01-11 17:23:53', NULL),
(72, 'SOLICITA INTERVENCIÓN->SUPERVICIÓN DE LEGAJO', '2026-01-11 17:23:53', NULL),
(73, 'SOLICITA INTERVENCIÓN->SERVICIO LOCAL', '2026-01-11 17:23:53', NULL),
(74, 'SOLICITA INTERVENCIÓN->SERVICIO ZONAL', '2026-01-11 17:23:53', NULL),
(75, 'SOLICITA INTERVENCIÓN->HOGAR/PROGRAMA OFICIAL/CASA DE ABRIGO', '2026-01-11 17:23:53', NULL),
(76, 'SOLICITA INTERVENCIÓN->ORGANISMO PCIAL. NYA -SEDE CENTRAL-', '2026-01-11 17:23:53', NULL),
(77, 'SOLICITA INTERVENCIÓN->PODER JUDICIAL SOLICITA INTERVENCIÓN->CENTRO DE REFERENCIA', '2026-01-11 17:23:53', NULL),
(78, 'SOLICITA INTERVENCIÓN->SEGURIDAD', '2026-01-11 17:23:53', NULL),
(79, 'SOLICITA INTERVENCIÓN->SALUD', '2026-01-11 17:23:53', NULL),
(80, 'SOLICITA INTERVENCIÓN->EDUCACIÓN', '2026-01-11 17:23:53', NULL),
(81, 'SOLICITA INTERVENCIÓN->DESARROLLO SOCIAL', '2026-01-11 17:50:11', NULL),
(82, 'SOLICITA INTERVENCIÓN->OTROS', '2026-01-11 17:50:11', NULL),
(83, 'FIN DE INTERVENCIÓN->CERTIFICADO DE ACTUACIÓN SLPPD', '2026-01-11 17:50:11', NULL),
(84, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR MAYORÍA DE EDAD', '2026-01-11 17:50:11', NULL),
(85, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR FALLECIMINETO DE NNOA', '2026-01-11 17:50:11', NULL),
(86, 'FIN DE INTERVENCIÓN->FIN DE ACTUACIÓN POR BAJA ADMINISTRATIVA', '2026-01-11 17:50:11', NULL),
(87, 'FIN DE INTERVENCIÓN->NO CORRESPONDE INTERVENCIÓN', '2026-01-11 17:50:11', NULL),
(88, 'INCLUSIÓN A PROGRAMA->SOLICITA INCLUSIÓN A PROGRAMA OFICIAL OPNYA', '2026-01-11 17:50:11', NULL),
(89, 'INCLUSIÓN A PROGRAMA->SOLICITA INCLUSIÓN A PROGRAMA ONG - MUNICIPIO', '2026-01-11 17:50:11', NULL),
(90, 'INCLUSIÓN A PROGRAMA->ADMINISIÓN EN PROGRAMA', '2026-01-11 17:50:11', NULL),
(91, 'INCLUSIÓN A PROGRAMA->EGRESO DE PROGRAMA', '2026-01-11 17:50:11', NULL),
(92, 'AUTONOMÍA JOVEN Y PAE->PROG. AUTONOMÍA JOVEN/FECHA DE INSCRIPCIÓN', '2026-01-11 17:50:11', NULL),
(93, 'AUTONOMÍA JOVEN Y PAE->CONSENTIMIENTO INFORMADO PAE', '2026-01-11 17:50:11', NULL),
(94, 'MEDIDAS DEL ART.35 LEY 13298->A)APOYO A NNOA PARA PERMANENCIA EN NUCLEO FAMILIAR', '2026-01-11 17:50:11', NULL),
(95, 'MEDIDAS DEL ART.35 LEY 13298->B)ORIENTACIÓN A PADRES O RESPONSABLES', '2026-01-11 17:50:11', NULL),
(96, 'MEDIDAS DEL ART.35 LEY 13298->C)ORIENTACIÓN, APOYO Y SEGUIMIENTO A NNYA Y SU FAMILIA', '2026-01-11 17:50:11', NULL),
(97, 'MEDIDAS DEL ART.35 LEY 13298->D)INSCRIPCIÓN Y ASISTENCIA A ESTABLECIMIENTO EDUCATIVO', '2026-01-11 17:50:11', NULL),
(98, 'MEDIDAS DEL ART.35 LEY 13298->E)BECAS DE ESTUDIO Y/O GUARDERÍA Y/O APOYO ESCOLAR', '2026-01-11 17:50:11', NULL),
(99, 'MEDIDAS DEL ART.35 LEY 13298->F)ASISTENCIA INTEGRAL A LA EMBARAZADA', '2026-01-11 17:50:11', NULL),
(100, 'MEDIDAS DEL ART.35 LEY 13298->G)INCLUSIÓN EN PROGRAMAS DE ASISTENCIA FLIAR', '2026-01-11 17:50:11', NULL),
(101, 'MEDIDAS DEL ART.35 LEY 13298->H)SEGUIMIENTO DEL NNYA Y FLIA A TRAVÉS DE PROGRAMA', '2026-01-11 18:13:59', NULL),
(102, 'MEDIDAS DEL ART.35 LEY 13298->I)TRATAMIENTO MÉDICO, PSIC O PSIQUIÁTRICO DEL NNOA O REFERENTES', '2026-01-11 18:13:59', NULL),
(103, 'MEDIDAS DEL ART.35 LEY 13298->J)TRATAMIENTO POR ADICCIONES', '2026-01-11 18:13:59', NULL),
(104, 'MEDIDAS DEL ART.35 LEY 13298->K)ASISTENCIA ECONÓMICA', '2026-01-11 18:13:59', NULL),
(105, 'OTRAS INTERVENCIONES->AUTORIZACIÓN DE SALIDA', '2026-01-11 18:13:59', NULL),
(106, 'OTRAS INTERVENCIONES->ESCRITOS JURÍDICOS VARIOS', '2026-01-11 18:13:59', NULL),
(107, 'OTRAS INTERVENCIONES->NOTIFICACIÓN', '2026-01-11 18:13:59', NULL),
(108, 'OTRAS INTERVENCIONES->AUTORIZACIÓN DE VISITA', '2026-01-11 18:13:59', NULL),
(109, 'OTRAS INTERVENCIONES->COMUNICA/ELEVA.GENÉRICO', '2026-01-11 18:13:59', NULL),
(110, 'OTRAS INTERVENCIONES->LOCAL NO UTILIZA VACANTE OTORGADA', '2026-01-11 18:13:59', NULL),
(111, 'OTRAS INTERVENCIONES->FICHA DE SEGUIMIENTO DE EXPEDIENTES', '2026-01-11 18:13:59', NULL),
(112, 'OTRAS INTERVENCIONES->CITACIÓN POR CEDULA', '2026-01-11 18:13:59', NULL),
(113, 'OTRAS INTERVENCIONES->NO RESPONDE A CITACIÓN', '2026-01-11 18:13:59', NULL),
(114, 'OTRAS INTERVENCIONES->CONCURRE A CITACIÓN', '2026-01-11 18:13:59', NULL),
(115, 'OTRAS INTERVENCIONES->REUNIÓN INTERINSTITUCIONAL', '2026-01-11 18:13:59', NULL),
(116, 'OTRAS INTERVENCIONES->NOTA. DISCREPANCIA EN ESTRATEGIA', '2026-01-11 18:13:59', NULL),
(117, 'OTRAS INTERVENCIONES->SERVICIO LOCAL/ZONAL REALIZA DENUNCIA', '2026-01-11 18:13:59', NULL),
(118, 'OTRAS INTERVENCIONES->SERVICIO CONCURRE A AUDIENCIA', '2026-01-11 18:13:59', NULL),
(119, 'OTRAS INTERVENCIONES->ASISTENCIA A TALLER', '2026-01-11 18:13:59', NULL),
(120, 'OTRAS INTERVENCIONES->ACOMPAÑAMINETO (TURNOS MÉDICOS, ACTIVIDADES, ETC)', '2026-01-11 18:13:59', NULL),
(121, 'OTRAS INTERVENCIONES->FÓRMULA DENUNCIA-BÚSQUEDA DE PARADERO', '2026-01-11 18:23:29', NULL),
(122, 'OTRAS INTERVENCIONES->INTERVENCIONES ASOCIADAS AL ABOGADO DEL NIÑO', '2026-01-11 18:23:29', NULL),
(123, 'VACUNACIÓN COVID 19->TURNO 1° DOSIS', '2026-01-11 18:23:29', NULL),
(124, 'VACUNACIÓN COVID 19->TURNO 2° DOSIS', '2026-01-11 18:23:29', NULL),
(125, 'VACUNACIÓN COVID 19->TURNO 3° DOSIS', '2026-01-11 18:23:29', NULL),
(126, 'VACUNACIÓN COVID 19->VACUNADA/O 1° DOSIS', '2026-01-11 18:23:29', NULL),
(127, 'VACUNACIÓN COVID 19->VACUNADA/O 2° DOSIS', '2026-01-11 18:23:29', NULL),
(128, 'VACUNACIÓN COVID 19->VACUNADA/O 3° DOSIS', '2026-01-11 18:23:29', NULL),
(129, 'VACUNACIÓN COVID 19->NEGACIÓN A SER VACUNADA/O', '2026-01-11 18:23:29', NULL),
(130, 'VACUNACIÓN COVID 19->CANCELACIÓN DE TURNO', '2026-01-11 18:23:29', NULL),
(131, 'AUH->NOTA ELEVACIÓN ANSES', '2026-01-11 18:23:29', NULL),
(132, 'AUH->DECLARACIÓN JURADA', '2026-01-11 18:23:29', NULL),
(133, 'AUH->INFORME RECONVERSIÓN RELACIÓN', '2026-01-11 18:23:29', NULL),
(134, 'AUH->SOLICITUD DE APERTURA DE CUENTA', '2026-01-11 18:23:29', NULL),
(135, 'GESTIÓN DE PENSIÓN->SOLICITUD APERTURA DE CUENTA', '2026-01-11 18:23:29', NULL),
(136, 'GESTIÓN DE PENSIÓN->RECEPCIÓN OFICIO APERTURA CUENTA', '2026-01-11 18:23:29', NULL),
(137, 'GESTIÓN DE PENSIÓN->PRESENTACIÓN TRÁMITE A ANSES', '2026-01-11 18:23:29', NULL),
(138, 'GESTIÓN DE PENSIÓN->PRESENTACIÓN TRAMITES IPS', '2026-01-11 18:23:29', NULL),
(139, 'GESTIÓN DE PENSIÓN->CONSUKTA ESTADO TRÁMITE', '2026-01-11 18:23:29', NULL),
(140, 'GESTIÓN DE PENSIÓN->IPS OTORGA PENSIÓN', '2026-01-11 18:23:29', NULL),
(141, 'ACCESO A IOMA->SOLICITUD DE ALTA', '2026-01-11 18:23:29', NULL),
(142, 'ACCESO A IOMA->ALTA EN IOMA', '2026-01-11 18:23:29', NULL),
(143, 'ACCESO A IOMA->SE SOLICITA BAJA DE IOMA', '2026-01-11 18:23:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel_id` bigint UNSIGNED NOT NULL,
  `aprobado` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apellido` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `deleted_by` bigint UNSIGNED DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nivel_id`, `aprobado`, `email`, `nombre`, `apellido`, `created_at`, `updated_by`, `deleted_by`, `updated_at`, `deleted_at`) VALUES
(3, 'hernanvilchez', '$2y$12$Nz6Aw80H392j4iNKTyNhneovM69gcCcFmn/bjE7wDC/NosSXc7bhm', 3, '1', 'hernan@gmail.com', 'Hernan', 'Vilchez', '2026-02-03 15:44:31', NULL, NULL, NULL, NULL),
(4, 'admin', '$2y$12$ugOGkDmFCtoFw2JpvsS9Fu6hsNulBKfaWUjBGyy1.J1.xivVMjmwS', 2, '1', 'admin@gmail.com', 'admin', 'admin', '2026-02-04 13:28:52', NULL, NULL, NULL, NULL),
(5, 'juansecian', '$2y$12$m79vTTdwbS2YaxOqd7SL4uPK3KUNr//OWfnH05W0ra/9d5Ies2mci', 4, '1', 'juansegundocian@gmail.com', 'Juan Segundo', 'Cian', '2026-02-05 13:00:40', NULL, NULL, NULL, NULL),
(6, 'GustavoNazi', '$2y$12$qw7aVoLFFyLjvytKgEP4e.l0TJtIvLjoygeY/v.TbZCB9mtg7UoOC', 2, '1', 'gmurisengo@gmail.com', 'Adolfo', 'Gitler', '2026-02-06 14:41:56', NULL, NULL, NULL, NULL),
(7, 'DaniAbal', '$2y$12$IL/liXdvtaSbM/fgz0VDWeExCjjtAIN/F6S2681WHGaiMF5.WUS82', 1, NULL, 'abaldani03@gmail.com', 'Danial', 'Abal', '2026-02-06 21:01:36', NULL, NULL, NULL, NULL),
(8, 'entramados', '$2y$12$qcy30ElSt3JVcw5r2rwsMOqIp1qB1OV4dYBDymV2c7.u7BpC4iDa2', 2, 'SI', 'entramados.sannicolas@gmail.com', 'entramados', 'entramados', '2026-02-08 16:26:11', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `zona_barrio`
--

CREATE TABLE `zona_barrio` (
  `id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zona_barrio`
--

INSERT INTO `zona_barrio` (`id`, `nombre`) VALUES
(4, 'CENTRO'),
(5, 'DELEGACIONES'),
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
  ADD KEY `barrio_id_localidad_foreign` (`id_localidad`),
  ADD KEY `barrio_zona_barrio_id_foreign` (`zona_barrio_id`);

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
  ADD UNIQUE KEY `cud_numero_cud_unique` (`numero_cud`);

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
  ADD UNIQUE KEY `encargado_dni_unique` (`dni`),
  ADD KEY `encargado_id_localidad_foreign` (`id_localidad`);

--
-- Indexes for table `escolaridades`
--
ALTER TABLE `escolaridades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `escolaridades_legajo_id_foreign` (`legajo_id`);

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
  ADD KEY `intervenciones_legajo_id_foreign` (`legajo_id`),
  ADD KEY `intervenciones_derivacion_id_foreign` (`derivacion_id`),
  ADD KEY `intervenciones_problematica_id_foreign` (`problematica_id`),
  ADD KEY `intervenciones_sub_problematica_id_foreign` (`sub_problematica_id`),
  ADD KEY `intervenciones_tipo_intervencion_id_foreign` (`tipo_intervencion_id`);

--
-- Indexes for table `legajo`
--
ALTER TABLE `legajo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `legajo_dni_unique` (`dni`),
  ADD UNIQUE KEY `legajo_numero_unique` (`numero`),
  ADD KEY `legajo_id_encargado_foreign` (`id_encargado`),
  ADD KEY `legajo_id_referente_familiar_foreign` (`id_referente_familiar`),
  ADD KEY `legajo_id_cud_foreign` (`id_cud`),
  ADD KEY `legajo_id_barrio_foreign` (`id_barrio`),
  ADD KEY `legajo_id_problematica_foreign` (`id_problematica`),
  ADD KEY `legajo_id_localidad_foreign` (`id_localidad`),
  ADD KEY `legajo_id_sub_foreign` (`id_sub`),
  ADD KEY `legajo_organismo_id_foreign` (`organismo_id`);

--
-- Indexes for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_legajo_causa` (`legajo_id`,`causa_penal_id`),
  ADD KEY `legajo_causa_penal_causa_penal_id_foreign` (`causa_penal_id`);

--
-- Indexes for table `legajo_referente`
--
ALTER TABLE `legajo_referente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_legajo_referente` (`legajo_id`,`referente_familiar_id`),
  ADD KEY `legajo_referente_referente_familiar_id_foreign` (`referente_familiar_id`);

--
-- Indexes for table `localidad`
--
ALTER TABLE `localidad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `localidad_id_provincia_foreign` (`id_provincia`);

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
  ADD UNIQUE KEY `referente_familiar_dni_unique` (`dni`),
  ADD KEY `referente_familiar_id_localidad_foreign` (`id_localidad`);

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
  ADD KEY `sub_problematica_id_problematica_foreign` (`id_problematica`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_nivel_id_foreign` (`nivel_id`);

--
-- Indexes for table `zona_barrio`
--
ALTER TABLE `zona_barrio`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `zona_barrio_nombre_unique` (`nombre`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actas`
--
ALTER TABLE `actas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `barrio`
--
ALTER TABLE `barrio`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `causa_penal`
--
ALTER TABLE `causa_penal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `cud`
--
ALTER TABLE `cud`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `derivacion`
--
ALTER TABLE `derivacion`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `encargado`
--
ALTER TABLE `encargado`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `escolaridades`
--
ALTER TABLE `escolaridades`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `genero`
--
ALTER TABLE `genero`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `intervenciones`
--
ALTER TABLE `intervenciones`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `legajo`
--
ALTER TABLE `legajo`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `legajo_referente`
--
ALTER TABLE `legajo_referente`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `localidad`
--
ALTER TABLE `localidad`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `nivel`
--
ALTER TABLE `nivel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `organismos`
--
ALTER TABLE `organismos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `problematica`
--
ALTER TABLE `problematica`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `provincia`
--
ALTER TABLE `provincia`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `registros_eliminados`
--
ALTER TABLE `registros_eliminados`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `tipo_intervencion`
--
ALTER TABLE `tipo_intervencion`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `zona_barrio`
--
ALTER TABLE `zona_barrio`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barrio`
--
ALTER TABLE `barrio`
  ADD CONSTRAINT `barrio_id_localidad_foreign` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barrio_zona_barrio_id_foreign` FOREIGN KEY (`zona_barrio_id`) REFERENCES `zona_barrio` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `encargado`
--
ALTER TABLE `encargado`
  ADD CONSTRAINT `encargado_id_localidad_foreign` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `escolaridades`
--
ALTER TABLE `escolaridades`
  ADD CONSTRAINT `escolaridades_legajo_id_foreign` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `intervenciones`
--
ALTER TABLE `intervenciones`
  ADD CONSTRAINT `intervenciones_derivacion_id_foreign` FOREIGN KEY (`derivacion_id`) REFERENCES `derivacion` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `intervenciones_legajo_id_foreign` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `intervenciones_problematica_id_foreign` FOREIGN KEY (`problematica_id`) REFERENCES `problematica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `intervenciones_sub_problematica_id_foreign` FOREIGN KEY (`sub_problematica_id`) REFERENCES `sub_problematica` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `intervenciones_tipo_intervencion_id_foreign` FOREIGN KEY (`tipo_intervencion_id`) REFERENCES `tipo_intervencion` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `legajo`
--
ALTER TABLE `legajo`
  ADD CONSTRAINT `legajo_id_barrio_foreign` FOREIGN KEY (`id_barrio`) REFERENCES `barrio` (`id`),
  ADD CONSTRAINT `legajo_id_cud_foreign` FOREIGN KEY (`id_cud`) REFERENCES `cud` (`id`),
  ADD CONSTRAINT `legajo_id_encargado_foreign` FOREIGN KEY (`id_encargado`) REFERENCES `encargado` (`id`),
  ADD CONSTRAINT `legajo_id_localidad_foreign` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`),
  ADD CONSTRAINT `legajo_id_problematica_foreign` FOREIGN KEY (`id_problematica`) REFERENCES `problematica` (`id`),
  ADD CONSTRAINT `legajo_id_referente_familiar_foreign` FOREIGN KEY (`id_referente_familiar`) REFERENCES `referente_familiar` (`id`),
  ADD CONSTRAINT `legajo_id_sub_foreign` FOREIGN KEY (`id_sub`) REFERENCES `sub_problematica` (`id`),
  ADD CONSTRAINT `legajo_organismo_id_foreign` FOREIGN KEY (`organismo_id`) REFERENCES `organismos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `legajo_causa_penal`
--
ALTER TABLE `legajo_causa_penal`
  ADD CONSTRAINT `legajo_causa_penal_causa_penal_id_foreign` FOREIGN KEY (`causa_penal_id`) REFERENCES `causa_penal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `legajo_causa_penal_legajo_id_foreign` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `legajo_referente`
--
ALTER TABLE `legajo_referente`
  ADD CONSTRAINT `legajo_referente_legajo_id_foreign` FOREIGN KEY (`legajo_id`) REFERENCES `legajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `legajo_referente_referente_familiar_id_foreign` FOREIGN KEY (`referente_familiar_id`) REFERENCES `referente_familiar` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `localidad`
--
ALTER TABLE `localidad`
  ADD CONSTRAINT `localidad_id_provincia_foreign` FOREIGN KEY (`id_provincia`) REFERENCES `provincia` (`id`);

--
-- Constraints for table `referente_familiar`
--
ALTER TABLE `referente_familiar`
  ADD CONSTRAINT `referente_familiar_id_localidad_foreign` FOREIGN KEY (`id_localidad`) REFERENCES `localidad` (`id`);

--
-- Constraints for table `sub_problematica`
--
ALTER TABLE `sub_problematica`
  ADD CONSTRAINT `sub_problematica_id_problematica_foreign` FOREIGN KEY (`id_problematica`) REFERENCES `problematica` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_nivel_id_foreign` FOREIGN KEY (`nivel_id`) REFERENCES `nivel` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
