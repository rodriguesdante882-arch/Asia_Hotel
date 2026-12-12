-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2026 a las 16:43:27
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
-- Base de datos: `bd_asia_hotel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_habitacion`
--

CREATE TABLE `categorias_habitacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `tarifa_base` decimal(10,2) NOT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_habitacion`
--

INSERT INTO `categorias_habitacion` (`id`, `nombre`, `tarifa_base`, `activa`, `created_at`, `updated_at`) VALUES
(1, 'Simple', 40.00, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(2, 'Matrimonial', 80.00, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(3) NOT NULL,
  `piso` tinyint(3) UNSIGNED NOT NULL,
  `capacidad` tinyint(3) UNSIGNED NOT NULL,
  `camas` tinyint(3) UNSIGNED NOT NULL,
  `estado_operativo` varchar(20) NOT NULL DEFAULT 'DISPONIBLE',
  `ultima_limpieza_at` timestamp NULL DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `habitaciones`
--

INSERT INTO `habitaciones` (`id`, `categoria_id`, `numero`, `piso`, `capacidad`, `camas`, `estado_operativo`, `ultima_limpieza_at`, `activa`, `created_at`, `updated_at`) VALUES
(1, 1, '101', 1, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(2, 1, '102', 1, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(3, 1, '103', 1, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(4, 1, '104', 1, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(5, 1, '105', 1, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(6, 2, '106', 1, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(7, 2, '107', 1, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(8, 2, '108', 1, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(9, 2, '109', 1, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(10, 2, '110', 1, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(11, 1, '201', 2, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(12, 1, '202', 2, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(13, 1, '203', 2, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(14, 1, '204', 2, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(15, 1, '205', 2, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(16, 2, '206', 2, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(17, 2, '207', 2, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(18, 2, '208', 2, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(19, 2, '209', 2, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(20, 2, '210', 2, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(21, 1, '301', 3, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(22, 1, '302', 3, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(23, 1, '303', 3, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(24, 1, '304', 3, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(25, 1, '305', 3, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(26, 2, '306', 3, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(27, 2, '307', 3, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(28, 2, '308', 3, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(29, 2, '309', 3, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(30, 2, '310', 3, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(31, 1, '401', 4, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(32, 1, '402', 4, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(33, 1, '403', 4, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(34, 1, '404', 4, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(35, 1, '405', 4, 1, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(36, 2, '406', 4, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(37, 2, '407', 4, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(38, 2, '408', 4, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(39, 2, '409', 4, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49'),
(40, 2, '410', 4, 2, 1, 'DISPONIBLE', NULL, 1, '2026-11-19 18:31:49', '2026-11-19 18:31:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `huespedes`
--

CREATE TABLE `huespedes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(12) NOT NULL,
  `numero_documento` varchar(20) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `huespedes`
--

INSERT INTO `huespedes` (`id`, `tipo_documento`, `numero_documento`, `nombres`, `apellidos`, `telefono`, `created_at`, `updated_at`) VALUES
(1, 'PASAPORTE', 'DEMO0001', 'Marina', 'Ejemplo', NULL, '2026-11-19 18:31:50', '2026-11-19 18:31:50'),
(2, 'DNI', '60019482', 'Luis Dante', 'Rodriguez Huacarpuma', '91011883243', '2026-11-19 18:33:27', '2026-11-19 18:33:27'),
(3, 'DNI', '60019481', 'Luis Dante', 'Rodriguez Huacarpuma', '910118923', '2026-11-19 18:37:39', '2026-11-19 18:37:39'),
(4, 'DNI', '60019490', 'Martin', 'Chaco', '910585174', '2026-11-20 14:58:23', '2026-11-20 14:58:23'),
(5, 'DNI', '60125200', 'dante', 'Chaco', '910585173', '2026-11-26 14:01:58', '2026-11-26 14:01:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_18_000001_crear_gestion_hotelera', 1),
(5, '2026_11_19_000001_agregar_telefono_a_users', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `accion` varchar(80) NOT NULL,
  `entidad` varchar(60) NOT NULL,
  `entidad_id` bigint(20) UNSIGNED NOT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id`, `user_id`, `accion`, `entidad`, `entidad_id`, `detalle`, `fecha`) VALUES
(1, 1, 'Confirmó reserva', 'reservas', 1, NULL, '2026-11-19 18:33:27'),
(2, 1, 'Guardó cuenta de acceso', 'users', 1, NULL, '2026-11-19 18:34:21'),
(3, 1, 'Guardó cuenta de acceso', 'users', 1, NULL, '2026-11-19 18:34:39'),
(4, 1, 'Guardó cuenta de acceso', 'users', 2, NULL, '2026-11-19 18:35:34'),
(5, 1, 'Guardó cuenta de acceso', 'users', 2, NULL, '2026-11-19 18:36:46'),
(6, 2, 'Confirmó reserva', 'reservas', 2, NULL, '2026-11-19 18:37:39'),
(7, 2, 'Confirmó reserva', 'reservas', 3, NULL, '2026-11-20 14:58:23'),
(8, 2, 'Confirmó reserva', 'reservas', 4, NULL, '2026-11-26 14:01:58'),
(9, 2, 'Canceló reserva', 'reservas', 4, 'retiro', '2026-11-26 14:04:35'),
(10, 1, 'Guardó cuenta de acceso', 'users', 3, NULL, '2026-11-26 14:10:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reserva_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `clave_solicitud` char(36) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo` varchar(15) NOT NULL,
  `referencia` varchar(60) DEFAULT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `estado` varchar(15) NOT NULL DEFAULT 'VIGENTE',
  `motivo_anulacion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(45) NOT NULL,
  `clave_solicitud` char(36) NOT NULL,
  `habitacion_id` bigint(20) UNSIGNED NOT NULL,
  `huesped_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `entrada` date NOT NULL,
  `salida` date NOT NULL,
  `cantidad_personas` tinyint(3) UNSIGNED NOT NULL,
  `tarifa_aplicada` decimal(10,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'CONFIRMADA',
  `check_in_at` timestamp NULL DEFAULT NULL,
  `check_out_at` timestamp NULL DEFAULT NULL,
  `motivo_cancelacion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `codigo`, `clave_solicitud`, `habitacion_id`, `huesped_id`, `user_id`, `entrada`, `salida`, `cantidad_personas`, `tarifa_aplicada`, `estado`, `check_in_at`, `check_out_at`, `motivo_cancelacion`, `created_at`, `updated_at`) VALUES
(1, 'AH-01M7THBHDSBRKKRAJGZ8RCWX7N', '546f9eca-7c63-4166-8177-8a092508dd60', 40, 2, 1, '2026-11-19', '2026-11-20', 1, 80.00, 'CONFIRMADA', NULL, NULL, NULL, '2026-11-19 18:33:27', '2026-11-19 18:33:27'),
(2, 'AH-01M7THK7B4RQKXG2D0TNA1QBMY', '927a9d50-8c55-4fe0-8bb9-b380d2ad72c0', 19, 3, 2, '2026-11-19', '2026-11-20', 1, 80.00, 'CONFIRMADA', NULL, NULL, NULL, '2026-11-19 18:37:39', '2026-11-19 18:37:39'),
(3, 'AH-01M7WQEER5KPJVP8E8YDEKPFVC', 'b30acec8-edec-45d9-b2fc-aa55426441b4', 1, 4, 2, '2026-11-20', '2026-11-21', 1, 40.00, 'CONFIRMADA', NULL, NULL, NULL, '2026-11-20 14:58:23', '2026-11-20 14:58:23'),
(4, 'AH-01M8C2KFN922QEP764EJS7W5DF', '7081f067-8671-4064-b138-af0900d9af29', 1, 5, 2, '2026-11-26', '2026-11-27', 1, 40.00, 'CANCELADA', NULL, NULL, 'retiro', '2026-11-26 14:01:58', '2026-11-26 14:04:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('EBI9TE5cJUzJT60BmXtW43yGaZ2zlqIuJLfdbs0g', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMllBcVN2QnpsaWRXbE1VRXdpbWZiaDByQVNMR21zUmJNVjYzNzd1MCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYW5lbCI7czo1OiJyb3V0ZSI7czo1OiJwYW5lbCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImI0Y2RlOGY4Mzg0ZmNiYjE2MjBjN2JkNDAwNzBmMmMyNDdhMDhiYTM0NjU1MzRiOWMyYjEwZTVhNTExY2RkOWUiO30=', 1795702242),
('fsCWsz8pIeF9uNNw1wvwst2xHGHB7BMgy1tleYxW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXFrejFweDF4d29qTUd0ajgwTnY1dFNwZ0FjR3N2Z3BZNFd6anl5diI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1795186858),
('JrRCKQFJjX1pIOpJWfe1YnzMYNVrtwyp1fxNrhAY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.147.0 Chrome/150.0.7871.250 Electron/43.8.9 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieGF0cGJ4dXVlTVVDRWtWbERMSExPNVJCR2l1Z0J6NE5GM1RmNmJwOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795184682);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'recepcionista',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `telefono` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `rol`, `activo`, `telefono`) VALUES
(1, 'Administración', 'administrador@asiahotel.test', NULL, '$2y$12$.AcSVC/wWA0gXgqVaP1BuOqHTGkPIKTHrWU7KRi7WDn0ebjfZloha', NULL, '2026-11-19 18:31:49', '2026-11-20 14:26:40', 'administrador', 1, '91011883243'),
(2, 'Recepción', 'recepcionista@asiahotel.test', NULL, '$2y$12$8/c3doiXR7qhSNplAd0TX.tjb0sEs2bhQ9Xi7xur9TWB6JkT8YzNu', NULL, '2026-11-19 18:31:50', '2026-11-19 18:36:46', 'recepcionista', 1, '910118923'),
(3, 'dante', 'dante@gmail.com', NULL, '$2y$12$8PCAUki5FCJLyV8u0WhInOorWUsDFZUyFJYyI8ayVFLoVqwK9IKyO', NULL, '2026-11-26 14:10:06', '2026-11-26 14:10:06', 'recepcionista', 1, '999999999');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `categorias_habitacion`
--
ALTER TABLE `categorias_habitacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_habitacion_nombre_unique` (`nombre`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `habitaciones_numero_unique` (`numero`),
  ADD KEY `habitaciones_categoria_id_foreign` (`categoria_id`);

--
-- Indices de la tabla `huespedes`
--
ALTER TABLE `huespedes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `huespedes_tipo_documento_numero_documento_unique` (`tipo_documento`,`numero_documento`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movimientos_user_id_foreign` (`user_id`),
  ADD KEY `movimientos_fecha_index` (`fecha`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pagos_user_id_clave_solicitud_unique` (`user_id`,`clave_solicitud`),
  ADD KEY `pagos_reserva_id_foreign` (`reserva_id`),
  ADD KEY `pagos_fecha_pago_index` (`fecha_pago`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reservas_user_id_clave_solicitud_unique` (`user_id`,`clave_solicitud`),
  ADD UNIQUE KEY `reservas_codigo_unique` (`codigo`),
  ADD KEY `reservas_huesped_id_foreign` (`huesped_id`),
  ADD KEY `reservas_habitacion_id_estado_entrada_salida_index` (`habitacion_id`,`estado`,`entrada`,`salida`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias_habitacion`
--
ALTER TABLE `categorias_habitacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de la tabla `huespedes`
--
ALTER TABLE `huespedes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD CONSTRAINT `habitaciones_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_habitacion` (`id`);

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `movimientos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `pagos_reserva_id_foreign` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`),
  ADD CONSTRAINT `pagos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_habitacion_id_foreign` FOREIGN KEY (`habitacion_id`) REFERENCES `habitaciones` (`id`),
  ADD CONSTRAINT `reservas_huesped_id_foreign` FOREIGN KEY (`huesped_id`) REFERENCES `huespedes` (`id`),
  ADD CONSTRAINT `reservas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
