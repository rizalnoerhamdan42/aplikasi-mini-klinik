-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_klinik
DROP DATABASE IF EXISTS `db_klinik`;
CREATE DATABASE IF NOT EXISTS `db_klinik` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_klinik`;

-- Dumping structure for table db_klinik.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.cache: ~0 rows (approximately)
DELETE FROM `cache`;

-- Dumping structure for table db_klinik.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.cache_locks: ~0 rows (approximately)
DELETE FROM `cache_locks`;

-- Dumping structure for table db_klinik.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for table db_klinik.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.jobs: ~0 rows (approximately)
DELETE FROM `jobs`;

-- Dumping structure for table db_klinik.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.job_batches: ~0 rows (approximately)
DELETE FROM `job_batches`;

-- Dumping structure for table db_klinik.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.migrations: ~0 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(142, '0001_01_01_000000_create_users_table', 1),
	(143, '0001_01_01_000001_create_cache_table', 1),
	(144, '0001_01_01_000002_create_jobs_table', 1),
	(145, '2025_09_08_121749_create_m_genders_table', 1),
	(146, '2025_09_08_123947_create_m_employee_types_table', 1),
	(147, '2025_09_08_125606_create_m_departements_table', 1),
	(148, '2025_09_08_132500_create_m_rooms_table', 1),
	(149, '2025_09_08_141101_create_m_employees_table', 1),
	(150, '2025_09_08_145416_create_m_exit_statuses_table', 1),
	(151, '2025_09_08_152807_create_m_patients_table', 1),
	(152, '2025_09_08_154906_create_t_visits_table', 1);

-- Dumping structure for table db_klinik.m_departements
DROP TABLE IF EXISTS `m_departements`;
CREATE TABLE IF NOT EXISTS `m_departements` (
  `id_departement` int unsigned NOT NULL AUTO_INCREMENT,
  `departement` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_departement`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_departements: ~5 rows (approximately)
DELETE FROM `m_departements`;
INSERT INTO `m_departements` (`id_departement`, `departement`) VALUES
	(1, 'Instalasi Rawat Jalan'),
	(2, 'Instalasi Rawat Inap'),
	(3, 'Instalasi Gawat Darurat'),
	(4, 'Instalasi Farmasi'),
	(5, 'Instalasi Radiologi');

-- Dumping structure for table db_klinik.m_employees
DROP TABLE IF EXISTS `m_employees`;
CREATE TABLE IF NOT EXISTS `m_employees` (
  `id_employee` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fk_id_employee_type` int unsigned NOT NULL,
  `fk_id_gender` int unsigned NOT NULL,
  PRIMARY KEY (`id_employee`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_employees: ~32 rows (approximately)
DELETE FROM `m_employees`;
INSERT INTO `m_employees` (`id_employee`, `name`, `fk_id_employee_type`, `fk_id_gender`) VALUES
	(1, 'dr. Cahyo', 1, 2),
	(2, 'dr. Dewi', 1, 1),
	(3, 'dr. Budi', 1, 2),
	(4, 'dr. Hana', 1, 1),
	(5, 'drg. Andi', 1, 2),
	(6, 'drg. Ayu', 1, 1),
	(7, 'dr. Fajar, Sp.A', 1, 2),
	(8, 'dr. Citra, Sp.A', 1, 1),
	(9, 'dr. Eko, Sp.OG', 1, 2),
	(10, 'dr. Bella, Sp.OG', 1, 1),
	(11, 'dr. Cahyo, Sp.B', 1, 2),
	(12, 'dr. Hana, Sp.B', 1, 1),
	(13, 'dr. Fajar, Sp.S', 1, 2),
	(14, 'dr. Fitri, Sp.S', 1, 1),
	(15, 'dr. Budi, Sp.JP', 1, 2),
	(16, 'dr. Gita, Sp.JP', 1, 1),
	(17, 'dr. Fajar, Sp.M', 1, 2),
	(18, 'dr. Fitri, Sp.M', 1, 1),
	(19, 'dr. Fajar, Sp.THT-KL', 1, 2),
	(20, 'dr. Gita, Sp.THT-KL', 1, 1),
	(21, 'dr. Eko, Sp.KK', 1, 2),
	(22, 'dr. Dewi, Sp.KK', 1, 1),
	(23, 'dr. Hendra, Sp.KJ', 1, 2),
	(24, 'dr. Fitri, Sp.KJ', 1, 1),
	(25, 'dr. Dedi, Sp.KFR', 1, 2),
	(26, 'dr. Hana, Sp.KFR', 1, 1),
	(27, 'dr. Fajar, Sp.GK', 1, 2),
	(28, 'dr. Eka, Sp.GK', 1, 1),
	(29, 'dr. Galih', 1, 2),
	(30, 'dr. Ayu', 1, 1),
	(31, 'dr. Dedi', 1, 2),
	(32, 'dr. Gita', 1, 1);

-- Dumping structure for table db_klinik.m_employee_types
DROP TABLE IF EXISTS `m_employee_types`;
CREATE TABLE IF NOT EXISTS `m_employee_types` (
  `id_employee_type` int unsigned NOT NULL AUTO_INCREMENT,
  `employee_type` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_employee_type`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_employee_types: ~5 rows (approximately)
DELETE FROM `m_employee_types`;
INSERT INTO `m_employee_types` (`id_employee_type`, `employee_type`) VALUES
	(1, 'Dokter'),
	(2, 'Perawat'),
	(3, 'Apoteker '),
	(4, 'Fisioterapis '),
	(5, 'Adnministrasi');

-- Dumping structure for table db_klinik.m_exit_status
DROP TABLE IF EXISTS `m_exit_status`;
CREATE TABLE IF NOT EXISTS `m_exit_status` (
  `id_exit_status` int unsigned NOT NULL AUTO_INCREMENT,
  `exit_status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_exit_status`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_exit_status: ~3 rows (approximately)
DELETE FROM `m_exit_status`;
INSERT INTO `m_exit_status` (`id_exit_status`, `exit_status`) VALUES
	(1, 'Pulang'),
	(2, 'Rujuk'),
	(3, 'Kabur');

-- Dumping structure for table db_klinik.m_genders
DROP TABLE IF EXISTS `m_genders`;
CREATE TABLE IF NOT EXISTS `m_genders` (
  `id_gender` int unsigned NOT NULL AUTO_INCREMENT,
  `gender` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender_initial` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_gender`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_genders: ~2 rows (approximately)
DELETE FROM `m_genders`;
INSERT INTO `m_genders` (`id_gender`, `gender`, `gender_initial`) VALUES
	(1, 'Perempuan', 'P'),
	(2, 'Laki-laki', 'L');

-- Dumping structure for table db_klinik.m_patients
DROP TABLE IF EXISTS `m_patients`;
CREATE TABLE IF NOT EXISTS `m_patients` (
  `id_patient` int unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `medical_record_number` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fk_id_gender` int unsigned NOT NULL,
  `birth_date` date NOT NULL,
  `phone` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_patient`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_patients: ~9 rows (approximately)
DELETE FROM `m_patients`;
INSERT INTO `m_patients` (`id_patient`, `nik`, `medical_record_number`, `name`, `fk_id_gender`, `birth_date`, `phone`, `address`, `created_at`, `updated_at`) VALUES
	(1, '3348927233421043', '000001', 'Budi Santoso', 2, '1974-09-08', '088464587915', 'Jl. Gatot Subroto No. 18, Medan', '2025-09-08 08:54:53', '2025-09-08 17:43:49'),
	(2, '4405044233777384', '000002', 'Rina Marlina', 1, '2006-09-08', '08705344438', 'Jl. Malioboro No. 5, Yogyakarta', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(3, '9714714379351185', '000003', 'Budi Santoso', 2, '1986-09-08', '08839520200', 'Jl. Gajah Mada No. 33, Semarang', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(4, '9607764956788292', '000004', 'Intan Permata', 1, '1971-09-08', '08335564368', 'Jl. Merdeka No. 10, Jakarta Pusat', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(5, '4706287865211784', '000005', 'Andi Saputro', 2, '2017-09-08', '08142539848', 'Jl. Gatot Subroto No. 88, Medan', '2025-09-08 08:54:53', '2025-09-08 12:14:23'),
	(6, '8490263030943564', '000006', 'Intan Permata', 1, '1968-09-08', '08917119150', 'Jl. Malioboro No. 5, Yogyakarta', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(7, '8155051675906620', '000007', 'Hendra Gunawan', 2, '1955-09-08', '08596991595', 'Jl. Sudirman No. 45, Yogyakarta', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(8, '5907856053396228', '000008', 'Maya Wulandari', 1, '1973-09-08', '08208416892', 'Jl. Diponegoro No. 25, Bandung', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(9, '7158560816500504', '000009', 'Budi Santoso', 2, '2002-09-08', '08838723202', 'Jl. Basuki Rahmat No. 14, Malang', '2025-09-08 08:54:53', '2025-09-08 08:54:53'),
	(15, '3209211204910006', '693905', 'Rizal Noer Hamdan', 2, '1999-07-08', '082125803153', 'Blok Cikalong Girang RT 4 RW 2 Cikalong Sukahaji Kab. Majalengka', '2025-09-08 17:35:32', '2025-09-08 17:35:46');

-- Dumping structure for table db_klinik.m_rooms
DROP TABLE IF EXISTS `m_rooms`;
CREATE TABLE IF NOT EXISTS `m_rooms` (
  `id_room` int unsigned NOT NULL AUTO_INCREMENT,
  `room` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fk_id_departement` int unsigned NOT NULL,
  PRIMARY KEY (`id_room`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.m_rooms: ~16 rows (approximately)
DELETE FROM `m_rooms`;
INSERT INTO `m_rooms` (`id_room`, `room`, `fk_id_departement`) VALUES
	(1, 'Medical Check Up', 1),
	(2, 'Poli Umum', 1),
	(3, 'Poli Gigi', 1),
	(4, 'Poli Anak', 1),
	(5, 'Poli Kandungan', 1),
	(6, 'Poli Bedah', 1),
	(7, 'Poli Saraf', 1),
	(8, 'Poli Jantung', 1),
	(9, 'Poli Mata', 1),
	(10, 'Poli THT', 1),
	(11, 'Poli Kulit & Kelamin', 1),
	(12, 'Poli Psikiatri', 1),
	(13, 'Poli Rehabilitasi Medik', 1),
	(14, 'Poli Gizi', 1),
	(15, 'Poli Lansia', 1),
	(16, 'Poli TB & DOTS', 1);

-- Dumping structure for table db_klinik.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.password_reset_tokens: ~0 rows (approximately)
DELETE FROM `password_reset_tokens`;

-- Dumping structure for table db_klinik.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.sessions: ~1 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('6cIAKdv4klqY9nJ6s2pvwfGNr6hq92PN6mJVai39', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidlluQlJRRlZNSVQyQ1JWTDZUSWZGV3BMbzI0Tkhzc2tEQkR6ckRxTyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1757378974);

-- Dumping structure for table db_klinik.t_visits
DROP TABLE IF EXISTS `t_visits`;
CREATE TABLE IF NOT EXISTS `t_visits` (
  `id_visit` int unsigned NOT NULL AUTO_INCREMENT,
  `fk_id_patient` int unsigned NOT NULL,
  `visit_date` datetime NOT NULL,
  `fk_id_room` int unsigned NOT NULL,
  `complaint` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_number` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `exit_date` datetime DEFAULT NULL,
  `fk_id_exit_status` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `fk_id_employee` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_visit`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.t_visits: ~20 rows (approximately)
DELETE FROM `t_visits`;
INSERT INTO `t_visits` (`id_visit`, `fk_id_patient`, `visit_date`, `fk_id_room`, `complaint`, `registration_number`, `exit_date`, `fk_id_exit_status`, `created_at`, `fk_id_employee`, `updated_at`) VALUES
	(10, 1, '2025-09-09 08:00:00', 2, 'Mengalami sakit kepala dan demam ringan.', '20250909080000123456789012345678', '2025-09-09 08:45:00', 1, '2025-09-08 23:20:12', 1, '2025-09-08 23:20:12'),
	(11, 3, '2025-09-09 08:15:00', 4, 'Sakit gigi dan gusi bengkak.', '20250909081500123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 3, '2025-09-08 23:20:12'),
	(13, 8, '2025-09-09 10:00:00', 5, 'Nafas pendek dan batuk berdahak.', '20250909100000123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 6, '2025-09-08 23:20:12'),
	(14, 2, '2025-09-09 00:00:00', 8, 'Mata merah dan gatal-gatal.', '20250909113000123456789012345678', '2025-09-09 12:00:00', 1, '2025-09-08 23:20:12', 7, '2025-09-08 17:38:27'),
	(15, 11, '2025-09-09 13:00:00', 6, 'Luka terbuka di kaki akibat terjatuh.', '20250909130000123456789012345678', '2025-09-09 14:15:00', 3, '2025-09-08 23:20:12', 9, '2025-09-08 23:20:12'),
	(16, 13, '2025-09-09 14:20:00', 2, 'Demam tinggi dan sakit tenggorokan.', '20250909142000123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 1, '2025-09-08 23:20:12'),
	(17, 14, '2025-09-09 15:00:00', 3, 'Sakit pada sendi lutut.', '20250909150000123456789012345678', '2025-09-09 16:00:00', 2, '2025-09-08 23:20:12', 5, '2025-09-08 23:20:12'),
	(18, 16, '2025-09-09 16:00:00', 4, 'Pusing dan mual.', '20250909160000123456789012345678', '2025-09-09 16:30:00', 1, '2025-09-08 23:20:12', 3, '2025-09-08 23:20:12'),
	(19, 17, '2025-09-09 16:45:00', 5, 'Gatal-gatal dan kulit kering.', '20250909164500123456789012345678', '2025-09-09 17:15:00', 2, '2025-09-08 23:20:12', 6, '2025-09-08 23:20:12'),
	(20, 18, '2025-09-09 17:00:00', 6, 'Nyeri dada dan sesak nafas.', '20250909170000123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 9, '2025-09-08 23:20:12'),
	(21, 19, '2025-09-09 18:30:00', 7, 'Sakit telinga.', '20250909183000123456789012345678', '2025-09-09 19:00:00', 1, '2025-09-08 23:20:12', 2, '2025-09-08 23:20:12'),
	(22, 20, '2025-09-09 19:15:00', 8, 'Gangguan pencernaan.', '20250909191500123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 7, '2025-09-08 23:20:12'),
	(23, 2, '2025-09-09 00:00:00', 13, 'Luka bakar di lengan.', '20250909200000123456789012345678', '2025-09-09 20:30:00', 3, '2025-09-08 23:20:12', 8, '2025-09-08 17:30:18'),
	(24, 4, '2025-09-09 21:00:00', 1, 'Sakit pinggang.', '20250909210000123456789012345678', NULL, NULL, '2025-09-08 23:20:12', 4, '2025-09-08 23:20:12'),
	(25, 7, '2025-09-09 00:00:00', 2, 'Insomnia dan stres', '20250909220000123456789012345678', '2025-09-09 22:45:00', 2, '2025-09-08 23:20:12', 1, '2025-09-08 17:38:51');

-- Dumping structure for table db_klinik.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_klinik.users: ~0 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Test User', 'test@example.com', '2025-09-08 08:54:52', '$2y$12$GtHwcG59rzfeU5mt8gS/t.stxRV5yPjDs0MzR1m99t2NgwXQQr0Ee', 'ChZnocksXl', '2025-09-08 08:54:53', '2025-09-08 08:54:53');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
