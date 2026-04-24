-- MySQL dump 10.13  Distrib 8.0.44, for macos14.8 (x86_64)
--
-- Host: localhost    Database: eabsen
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `attendance_scans`
--

DROP TABLE IF EXISTS `attendance_scans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_scans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(19) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Hadir','Sakit','Izin','Alpha') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Hadir',
  `waktu_absen` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `latitude` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitude` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `distance` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nis` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_scans`
--

LOCK TABLES `attendance_scans` WRITE;
/*!40000 ALTER TABLE `attendance_scans` DISABLE KEYS */;
INSERT INTO `attendance_scans` VALUES (1,'ABS-034181DKS','1333','X DKV 2','Syiffa Putri Sabilah','Hadir','2025-12-03 14:53:29','2025-12-03 14:53:38','2025-12-03 14:53:38','-6.1985466114368','106.92545738071','47.205504437036'),(2,'ABS-034181DKS','1333','X DKV 2','Syiffa Putri Sabilah','Hadir','2025-12-03 14:55:22','2025-12-03 21:55:30','2025-12-03 21:55:30','-6.1985466114368','106.92545738071','47.205504437036'),(3,'3','1338','X ANM 1','Anaya Ali Putri','Hadir','2025-12-03 15:01:11','2025-12-03 22:02:40','2025-12-03 22:02:40','-6.1985466114368','106.92545738071','47.205504437036'),(4,'ABS-888618HTW','1333','X DKV 2','Syiffa Putri Sabilah','Hadir','2025-12-03 15:11:43','2025-12-03 22:11:51','2025-12-03 22:11:51','-6.1985466114368','106.92545738071','47.205504437036');
/*!40000 ALTER TABLE `attendance_scans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_sessions`
--

DROP TABLE IF EXISTS `attendance_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` timestamp NOT NULL,
  `end_time` timestamp NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_sessions_code_unique` (`code`),
  KEY `attendance_sessions_created_by_foreign` (`created_by`),
  CONSTRAINT `attendance_sessions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_sessions`
--

LOCK TABLES `attendance_sessions` WRITE;
/*!40000 ALTER TABLE `attendance_sessions` DISABLE KEYS */;
INSERT INTO `attendance_sessions` VALUES (1,'ABS-0273650GY','http://localhost:3000/siswa/scan?code=ABS-0273650GY','2025-12-02 21:39:00','2025-12-03 15:09:00',10,'2025-12-03 14:40:27','2025-12-03 14:40:27'),(2,'ABS-034181DKS','http://localhost:3000/siswa/scan?code=ABS-034181DKS','2025-12-02 21:40:00','2025-12-03 15:10:00',10,'2025-12-03 14:40:34','2025-12-03 14:40:34'),(3,'ABS-246378Q8I','http://localhost:3000/siswa/scan?code=ABS-246378Q8I','2025-12-02 22:00:00','2025-12-03 15:30:00',10,'2025-12-03 22:00:46','2025-12-03 22:00:46'),(4,'ABS-888618HTW','http://localhost:3000/siswa/scan?code=ABS-888618HTW','2025-12-02 22:11:00','2025-12-03 15:41:00',10,'2025-12-03 22:11:28','2025-12-03 22:11:28'),(5,'ABS-1503250DR','http://localhost:3000/siswa/scan?code=ABS-1503250DR','2025-12-02 22:15:00','2025-12-03 15:45:00',10,'2025-12-03 22:15:50','2025-12-03 22:15:50'),(6,'ABS-5056906AR','http://localhost:3000/siswa?code=ABS-5056906AR','2025-12-02 22:21:00','2025-12-03 15:51:00',10,'2025-12-03 22:21:45','2025-12-03 22:21:45');
/*!40000 ALTER TABLE `attendance_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_11_24_130954_create_personal_access_tokens_table',1),(5,'2025_11_24_170649_add_roles_to_users_table',1),(6,'2025_11_24_180237_create_permission_tables',1),(7,'2025_11_27_162507_create_students_table',1),(8,'2025_11_27_163258_create_attendance_sessions_table',1),(9,'2025_11_27_163259_create_attendance_scans_table',1),(10,'2025_11_29_015724_create_qr_sessions_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES ('hisyam@gmail.com','$2y$12$yIeVx8j..pTIk6kyVIqOuuz4pBd5ksfwgd9EgqRaUJ.H3wFfQi/M.','2025-12-02 09:12:00');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES (1,'App\\Models\\User',1,'operator-token','174f7a300cc083a995b806e9d037c052572c7cf37eefe394b3549ae6d7d9b5c9','[\"*\"]',NULL,NULL,'2025-12-01 17:30:18','2025-12-01 17:30:18'),(2,'App\\Models\\User',1,'operator-token','e55f324e4e85076a379c8111c3ba4ee7e50abacfdc571c5281bcd2820a55d39f','[\"*\"]',NULL,NULL,'2025-12-02 00:57:02','2025-12-02 00:57:02'),(3,'App\\Models\\User',1,'operator-token','0bec185e13d5ce142c3286f8befecb08640a9fd0be6d91267ecf5af402bffa20','[\"*\"]',NULL,NULL,'2025-12-02 05:52:54','2025-12-02 05:52:54'),(4,'App\\Models\\User',1,'operator-token','c5b85588da4b1966da922865336703957386197c0eb8bc61444fa3f85317dc17','[\"*\"]',NULL,NULL,'2025-12-02 08:34:50','2025-12-02 08:34:50'),(5,'App\\Models\\User',4,'walas-token','9f8b965b9d4adaa58a9f032cb2d78da07a82a71ecc6d02933eb3cc105b0afc04','[\"*\"]',NULL,NULL,'2025-12-02 08:37:48','2025-12-02 08:37:48'),(6,'App\\Models\\User',4,'walas-token','1a5eedc23e41434141f2da965112938eebb0a0fdb131b031518b9b9482875931','[\"*\"]',NULL,NULL,'2025-12-02 08:38:35','2025-12-02 08:38:35'),(7,'App\\Models\\User',1,'operator-token','af2a67d180fb6dd6a006a35d88a4495fc5c4ea23c57f5650889101e60cdae347','[\"*\"]',NULL,NULL,'2025-12-03 11:00:54','2025-12-03 11:00:54'),(8,'App\\Models\\User',1,'operator-token','cc3ca4f77cc4ea1f1bbaa9f0a4703b6ea2d1cd6035fdcd688dbfac4564127023','[\"*\"]',NULL,NULL,'2025-12-03 11:20:32','2025-12-03 11:20:32'),(9,'App\\Models\\User',1,'operator-token','b2107e24c025470ba6293799847eb7e82fd792dbe4cd1f07b9438854587108b3','[\"*\"]',NULL,NULL,'2025-12-03 12:02:14','2025-12-03 12:02:14'),(10,'App\\Models\\User',1,'operator-token','574a8fad97f176e0a07ecae3831dd26bdb0b2d2d35d85ea4b3f0babbe659c029','[\"*\"]',NULL,NULL,'2025-12-03 12:53:26','2025-12-03 12:53:26');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qr_sessions`
--

DROP TABLE IF EXISTS `qr_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `qr_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int NOT NULL DEFAULT '300',
  `expiry_time` timestamp NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `generated_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `qr_sessions_code_unique` (`code`),
  KEY `qr_sessions_generated_by_foreign` (`generated_by`),
  CONSTRAINT `qr_sessions_generated_by_foreign` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qr_sessions`
--

LOCK TABLES `qr_sessions` WRITE;
/*!40000 ALTER TABLE `qr_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `qr_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('92TmysLBIqw7CngWTt1LtLArc77GmPmVR2Hs8zlx',NULL,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGg3aVZPaEJONnFTSmxUVkdDSWFjZnZSVm5jOUhLcWNuM2dOUElBTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9hcGkuZWFic2VuLnRlc3QvYXBpL3NjYW4vc3R1ZGVudHMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1764793384),('B05sVAd2Kh1PGIJ0KSRM3sNbT4Ln5hEXayJ5U32I',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXFSaGFnbGRZS1BGMVlEMkdaZTFVcVQwaks4azlidGMyUVBwS3dPdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvc2Nhbi9jbGFzc2VzIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1764700531),('DFPg5oPBJcozuFHFzr0mSikyyTwXNfBlAMzJKJ9l',NULL,'127.0.0.1','Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTVZ1TmhjMjBveU5nYnZWeHE4SHFpS0pEemNHYVBhYldCbzh6dTRLQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvc2Nhbi9jbGFzc2VzIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1764661436),('NUNWGHPwIEDpqZpUqm4kBrWDVhIt1SHDFPdqcgDv',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOUdIcm16MTFoTDViSDUxQmdKaGJCT21ha3E2TmNEajhIT0RDeWVnRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hcGkvc2Nhbi9jbGFzc2VzIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1764686434),('SU22AzclpvKYV8aNE2fci46Nb6qJioGXJ9NdVTXb',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUWFaOWNLdDkyZVpyV2g1WHRqT2ZIU21nRFZzS205UU9mTWFVZGdwcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9hcGkuZWFic2VuLnRlc3QvYXBpL3NjYW4vc3R1ZGVudHMiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1764788072);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_nis_unique` (`nis`)
) ENGINE=InnoDB AUTO_INCREMENT=427 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (214,'X RPL 1','1192','Assyifa Odellia Ratnajati','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(215,'X RPL 1','1193','Auryn Rabbani Badzlin','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(216,'X RPL 1','1194','Choirunnisa','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(217,'X RPL 1','195','Deden Kali Saputra','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(218,'X RPL 1','1196','Dira Dwiyana Hayati','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(219,'X RPL 1','1197','Fahri Ali Ramadhan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(220,'X RPL 1','1198','Faishal Hisyam Abdillah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(221,'X RPL 1','1199','Fazri Al Malik Ramadan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(222,'X RPL 1','1200','Hanan Fayruz','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(223,'X RPL 1','1201','Hilal Aesar Aulayain','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(224,'X RPL 1','1202','Inggit Kusuma Dewi','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(225,'X RPL 1','1203','Jimmy Fadillah Pratama','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(226,'X RPL 1','1204','Keyza Aurakha Refansyah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(227,'X RPL 1','1205','Kezia Gabrielle Lopulalan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(228,'X RPL 1','1206','Khumaira Maysa Az-Zahraa','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(229,'X RPL 1','1207','Laquisha Lalita Hasanuddin','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(230,'X RPL 1','1208','Luna Sekarwati','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(231,'X RPL 1','1209','Lutfi Putra Mujiono','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(232,'X RPL 1','1210','Mexcy Alfriza Arianto','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(233,'X RPL 1','1211','Muhammad Aidil','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(234,'X RPL 1','1212','Muhammad Girsan Al Firdiarno','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(235,'X RPL 1','1213','Mutia Sani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(236,'X RPL 1','1214','Nayla Fania','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(237,'X RPL 1','1215','Novia Rahmafani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(238,'X RPL 1','1216','Nur Aisyah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(239,'X RPL 1','1217','Nuraini Febiriani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(240,'X RPL 1','1218','Panji Prasetio','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(241,'X RPL 1','1219','Putri Raisha','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(242,'X RPL 1','1220','Rachel Prada Widyanata','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(243,'X RPL 1','1221','Raffi Rasyid Rizqi','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(244,'X RPL 1','1222','Ristu Widiyasari','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(245,'X RPL 1','1223','Said Muhammad Fathurrahman Alif','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(246,'X RPL 1','1224','Shieren Setia Ningrum','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(247,'X RPL 1','1225','Siti Aisyah Salsabila','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(248,'X RPL 1','1226','Vidhie Musyaffa Zakhir','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(249,'X RPL 1','1227','Zidanul Irham','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(250,'X RPL 2','1228','Akbar Wijaya','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(251,'X RPL 2','1229','Alfian Aziz Afrizal','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(252,'X RPL 2','1230','Alifia Junianty','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(253,'X RPL 2','1231','Alma Nurul Azkiya','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(254,'X RPL 2','1232','Badar Fathullah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(255,'X RPL 2','1233','Cantika Putri Kanaya','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(256,'X RPL 2','1234','Dhenia Natalia Shalju','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(257,'X RPL 2','1235','Dinda Azahra','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(258,'X RPL 2','1236','Fabian Fatir Ramadhan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(259,'X RPL 2','1237','Faizah Keisha Felianzah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(260,'X RPL 2','1238','Fajar Tri Nugroho','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(261,'X RPL 2','1239','Fakhri Arya Dzaki','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(262,'X RPL 2','1240','Ima Shabira','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(263,'X RPL 2','1241','Kral Magnus Assajid Faisal','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(264,'X RPL 2','1242','Leni Oktaviani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(265,'X RPL 2','1243','Luthfi Mubarok','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(266,'X RPL 2','1244','Mitha Nurfitri','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(267,'X RPL 2','1245','Muhammad Akbar Hafiz Zain','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(268,'X RPL 2','1246','Muhammad Akmal Faishal','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(269,'X RPL 2','1247','Muhammad Favian Gunawan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(270,'X RPL 2','1248','Muhammad Irbah Taqiy','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(271,'X RPL 2','1249','Muhammad Raffa Arfiansyah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(272,'X RPL 2','1250','Nadilla Safira','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(273,'X RPL 2','1251','Nadin Putri Raihani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(274,'X RPL 2','1252','Nadirah Aprilia Putri','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(275,'X RPL 2','1253','Naurah Syava','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(276,'X RPL 2','1254','Nikita Puspita Dewi','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(277,'X RPL 2','1255','Putri Anastasia','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(278,'X RPL 2','1256','Rafriel Raditya Widodo','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(279,'X RPL 2','1257','Rasya Naufal Hidayat','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(280,'X RPL 2','1258','Reifan Syahputra Ramadhan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(281,'X RPL 2','1259','Rifqi Ariansyah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(282,'X RPL 2','1260','Siti Rosidah','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(283,'X RPL 2','1261','Syifa Aulia','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(284,'X RPL 2','1262','Zahra Citra Karina Hasani','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(285,'X RPL 2','1263','Zivanna Zahidan','RPL','2025-12-03 11:48:39','2025-12-03 11:48:39'),(286,'X DKV 1','1264','Achmad Nur Wahab','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(287,'X DKV 1','1265','Alika Nur Zahiyah','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(288,'X DKV 1','1266','Amanda Sasikirana','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(289,'X DKV 1','1267','Andaru Farid Riansyah Prasetyo','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(290,'X DKV 1','1268','Anggun Zaskia Nuraeni','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(291,'X DKV 1','1269','Anisa Apriliana','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(292,'X DKV 1','1270','Azzahra Nur Athaya','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(293,'X DKV 1','1271','Beryl Syawaludin Rusdianto','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(294,'X DKV 1','1272','Cahya Annisa','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(295,'X DKV 1','1273','Citra Kasih','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(296,'X DKV 1','1274','Clara Panggabean','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(297,'X DKV 1','1275','Desmiar Sagita Nababan','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(298,'X DKV 1','1276','Dini Akhrianti Almukharomi','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(299,'X DKV 1','1277','Fathiyya Khairunnisa','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(300,'X DKV 1','1278','Galih Aji Syahputra','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(301,'X DKV 1','1279','Genta Bayu Herlino','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(302,'X DKV 1','1280','Gressia Sintiawati','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(303,'X DKV 1','1281','Hafizh Rifqi Amrulloh','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(304,'X DKV 1','1282','Halimah Assadiyah','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(305,'X DKV 1','1283','Imelda Citra','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(306,'X DKV 1','1284','Indira Dwi Silviana','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(307,'X DKV 1','1285','Kalyca Kalstum Maheswari','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(308,'X DKV 1','1286','Maharani Putri Aprilia','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(309,'X DKV 1','1287','Maritsa Afiyah Hasna','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(310,'X DKV 1','1288','Muhammad Frithzi Hamdan','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(311,'X DKV 1','1289','Najla Naurah Hasan','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(312,'X DKV 1','1290','Nazwa Nashiroh Maharani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(313,'X DKV 1','1291','Puspita Yana','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(314,'X DKV 1','1292','Putri Mardotilah','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(315,'X DKV 1','1293','Radhitya Firdaus','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(316,'X DKV 1','1294','Raissa Inayah Putri','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(317,'X DKV 1','1295','Rizky Raditya Saputra','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(318,'X DKV 1','1296','Salsabila Rahadatul Aisy','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(319,'X DKV 1','1297','Sandra Aurelia Mahardika A. I.','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(320,'X DKV 1','1298','Tasya Ceasaria Firti','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(321,'X DKV 1','1299','Tasya Oktia Fitriani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(322,'X DKV 2','1300','Afifah Asy Syaima','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(323,'X DKV 2','1301','Ahmad Ahzani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(324,'X DKV 2','1302','Alifa Arya','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(325,'X DKV 2','1303','Allisa Asfarina Kirani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(326,'X DKV 2','1304','Arkanatha Mutia','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(327,'X DKV 2','1305','Aura Sekar Arum','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(328,'X DKV 2','1306','Ayra Putri Yurisa','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(329,'X DKV 2','1307','Bunga Aulia','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(330,'X DKV 2','1308','Dewi Ilma Maulana','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(331,'X DKV 2','1309','Eisyah Rahmadani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(332,'X DKV 2','1310','Fadhil Decha Fausta','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(333,'X DKV 2','1311','Fitri Wijayanti','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(334,'X DKV 2','1312','Haura Zahrani Riantika','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(335,'X DKV 2','1313','Intan Oktaviani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(336,'X DKV 2','1314','Kayla Putri Kartini','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(337,'X DKV 2','1315','Keisya Putri Azira','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(338,'X DKV 2','1316','Keyneivha Al Syatia Allona','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(339,'X DKV 2','1317','Laura Oktavia','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(340,'X DKV 2','1318','Lydia Dwi Supandi','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(341,'X DKV 2','1319','Maulana Ihram Esa Putra','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(342,'X DKV 2','1320','Muhamad Fitrarizky','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(343,'X DKV 2','1321','Muhammad Dwi Fajri','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(344,'X DKV 2','1322','Muhammad Fachri Darmadi','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(345,'X DKV 2','1323','Muhammad Fazli Akbar','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(346,'X DKV 2','1324','Muhammad Rizky','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(347,'X DKV 2','1325','Nabila Fauziah','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(348,'X DKV 2','1326','Nabila Nufaisa','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(349,'X DKV 2','1327','Oktavhia Amalia Eka Putri','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(350,'X DKV 2','1328','Puspita Yeni Rahman','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(351,'X DKV 2','1329','Ratna Putri Kayfa','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(352,'X DKV 2','1330','Resi Suci Santoso','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(353,'X DKV 2','1331','Salsabila Yulia Fitria','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(354,'X DKV 2','1332','Syafira Aulia Ramadhani','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(355,'X DKV 2','1333','Syiffa Putri Sabilah','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(356,'X DKV 2','1334','Winda Yulia Putri','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(357,'X DKV 2','1335','Windy Komala Sari','DKV','2025-12-03 11:48:39','2025-12-03 11:48:39'),(358,'X ANM 1','1336','Alkeysha Syafa Regina Putri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(359,'X ANM 1','1337','Alma Alika Putri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(360,'X ANM 1','1338','Anaya Ali Putri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(361,'X ANM 1','1339','Apta Luna Cyntia','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(362,'X ANM 1','1340','Aurell Dwi Ramadhani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(363,'X ANM 1','1341','Bagas Al Kahfi Widiyanto','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(364,'X ANM 1','1342','Bagus Satrio','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(365,'X ANM 1','1343','Bilqis Nurul Badriya','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(366,'X ANM 1','1344','Chika Salsabilah','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(367,'X ANM 1','1345','Citra Gusprianti','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(368,'X ANM 1','1346','Crysan Ersa Amanda','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(369,'X ANM 1','1347','Daniel Setyawan','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(370,'X ANM 1','1348','Dinda Widianingsih','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(371,'X ANM 1','1349','Fatimah Nurul Inayah','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(372,'X ANM 1','1350','Fitria Cholizah','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(373,'X ANM 1','1351','Hafaztha Maulana Abnenda','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(374,'X ANM 1','1352','Hanisah Lusiana','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(375,'X ANM 1','1355','Intan Tri Octavia','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(376,'X ANM 1','1356','Kanaya Fatha Al Naja','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(377,'X ANM 1','1357','Marsya Harsyahira','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(378,'X ANM 1','1359','Muhammad Arifin Ilham','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(379,'X ANM 1','1360','Muhammad Fairusy Fuadi','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(380,'X ANM 1','1361','Muhammad Luthfi Al Rifqi','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(381,'X ANM 1','1362','Qois Ribhi','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(382,'X ANM 1','1363','Rafiq Al Gharaffah','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(383,'X ANM 1','1364','Rama Raditya','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(384,'X ANM 1','1365','Ratu Isabel Dwi Mardiana','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(385,'X ANM 1','1366','Rina Aulia','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(386,'X ANM 1','1367','Riska Maulidya','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(387,'X ANM 1','1368','Rizki Langit Ramadhan','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(388,'X ANM 1','1369','Saskia Amelia Safitri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(389,'X ANM 1','1370','Vira Safitri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(390,'X ANM 1','1371','Zulaikha Intania Putri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(391,'X ANM 2','1372','Ahmad Aldino','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(392,'X ANM 2','1373','Ahmad Rifai','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(393,'X ANM 2','1374','Alfiah Zahrasyita','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(394,'X ANM 2','1375','Alief Hidayatulloh','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(395,'X ANM 2','1376','Alina Yasin','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(396,'X ANM 2','1377','Alisa Rizqina','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(397,'X ANM 2','1378','Aluna Keysha Salsabiela','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(398,'X ANM 2','1379','Alwi Wizar','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(399,'X ANM 2','1380','Astuti Apriyani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(400,'X ANM 2','1381','Avrilia Putri Munandar','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(401,'X ANM 2','1382','Azria Mutiara Samudra','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(402,'X ANM 2','1383','Binta Zaynatun Nafiesah Ulin Nuha','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(403,'X ANM 2','1384','Bintang Prayata Wibowo','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(404,'X ANM 2','1385','Chansa Tasqiah Ramadhan','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(405,'X ANM 2','1386','Chelsea Maharani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(406,'X ANM 2','1387','Dilva Al Romilza','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(407,'X ANM 2','1388','Elysia Putri','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(408,'X ANM 2','1389','Ester Lavina Octaviani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(409,'X ANM 2','1390','Fawwaz Izzat','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(410,'X ANM 2','1391','Levi Trapsilia Defkinanda','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(411,'X ANM 2','1392','Lia Maulidiyah','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(412,'X ANM 2','1393','M. Noval Abdillah Irsyam','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(413,'X ANM 2','1394','Maulana Reyhan Darise','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(414,'X ANM 2','1395','Mishell','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(415,'X ANM 2','1396','Muhammad Rayyan Firdaus','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(416,'X ANM 2','1397','Muhammad Syahril Mulato','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(417,'X ANM 2','1398','Muhammad Zada Fugliara','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(418,'X ANM 2','1399','Muhammad Ziaul Kautsar','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(419,'X ANM 2','1400','Nacha Yana Octaf Yati','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(420,'X ANM 2','1401','Nidya Cahaya Saputra','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(421,'X ANM 2','1402','Raihan Ramadani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(422,'X ANM 2','1403','Renatha Jaliyanti','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(423,'X ANM 2','1404','Salmah Hamdani','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(424,'X ANM 2','1405','Talita Nadif Nurkhairi','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(425,'X ANM 2','1406','Vira Julianti','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39'),(426,'X ANM 2','1407','Zahra Haruka Albasith','ANM','2025-12-03 11:48:39','2025-12-03 11:48:39');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `roles` json DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Hisyam Sayyid Alzam','hisyam1years@gmail.com','[\"operator\"]','2025-12-01 17:27:36','$2y$12$cTyoQF8oGJnMnIvME07Bvu74Xptvu.45x.ijIWcui7c2U4pW3CQTW','wjGw7ztzl2','2025-12-01 17:27:36','2025-12-03 11:20:16'),(2,'Hendra Detha Pratama','hendra@gmail.com','[\"operator\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','1CJtHl1uzb','2025-12-01 17:27:36','2025-12-01 17:27:36'),(3,'Nesya Ainurosi','nesya@gmail.com','[\"operator\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','3JFhHwd4OP','2025-12-01 17:27:36','2025-12-01 17:27:36'),(4,'Fanny Indriyani Cantik','fanny@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','lgWD2758nK','2025-12-01 17:27:36','2025-12-02 08:38:14'),(5,'Foony Krisnawulan Prihatini','foony@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','N1MbZsXKqr','2025-12-01 17:27:36','2025-12-01 17:27:36'),(6,'Khairul Arifin','khairul@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','pkFcFVljhJ','2025-12-01 17:27:36','2025-12-01 17:27:36'),(7,'Anggi Laras Pratiwi','anggi@gmail.com','[\"guru_piket\", \"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','0P8YEcuG89','2025-12-01 17:27:36','2025-12-02 08:26:04'),(8,'Qisthina Arsi Febriani','qisti@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','g0GVsxXG6m','2025-12-01 17:27:36','2025-12-01 17:27:36'),(9,'Arif Rahmadi','rahmadi@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','j9voF43TG5','2025-12-01 17:27:36','2025-12-01 17:27:36'),(10,'Miftahul Zannah','miftah@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','Ryqv19TIyR','2025-12-01 17:27:36','2025-12-01 17:27:36'),(11,'Muhammad Usman','usman@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','obKukdbmm6','2025-12-01 17:27:36','2025-12-01 17:27:36'),(12,'Nurina Kartika Ayu','nurina@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','A5NA6HDU0i','2025-12-01 17:27:36','2025-12-01 17:27:36'),(13,'Dalilah','dalilah@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','DYg9kl57sd','2025-12-01 17:27:36','2025-12-01 17:27:36'),(14,'Dwiadi Eliyanto','dwiadi@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','u7hVg6Xv1M','2025-12-01 17:27:36','2025-12-01 17:27:36'),(15,'Maidya Nengsih','maidya@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','IbdALfYlFC','2025-12-01 17:27:36','2025-12-01 17:27:36'),(16,'Samuel Wicaksana','samuel@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','DsjmalwzYe','2025-12-01 17:27:36','2025-12-01 17:27:36'),(17,'Faradillah Aryani','faradillah@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','zng2UNxOEt','2025-12-01 17:27:36','2025-12-01 17:27:36'),(18,'Dwi Yuniastuti','dwi@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','NQ26YucGda','2025-12-01 17:27:36','2025-12-01 17:27:36'),(19,'Mexi Noviyanti','mexi@gmail.com','[\"walas\", \"guru_piket\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','PwkpezrCqe','2025-12-01 17:27:36','2025-12-01 17:27:36'),(20,'Azizah Khoiro Nissah','azizah@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','Kr3XjmhMtL','2025-12-01 17:27:36','2025-12-01 17:27:36'),(21,'Nurhayatul Fadilla','fadilla@gmail.com','[\"walas\"]','2025-12-01 17:27:36','$2y$12$YvMugxD6A/7QRHGtEvI8eucHqaNW3Zr5RnuYseblOYDWDu.3FCPve','zXl3s9nioK','2025-12-01 17:27:36','2025-12-01 17:27:36');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-04  5:25:59
