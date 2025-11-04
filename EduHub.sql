-- MySQL dump 10.13  Distrib 8.0.41, for macos15 (x86_64)
--
-- Host: 127.0.0.1    Database: eduhub
-- ------------------------------------------------------
-- Server version	8.0.33

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificates_certificate_number_unique` (`certificate_number`),
  KEY `certificates_course_id_foreign` (`course_id`),
  KEY `certificates_user_id_course_id_index` (`user_id`,`course_id`),
  CONSTRAINT `certificates_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
/*!40000 ALTER TABLE `certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `instructor_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `duration_hours` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`),
  KEY `courses_instructor_id_foreign` (`instructor_id`),
  KEY `courses_category_index` (`category`),
  KEY `courses_difficulty_level_index` (`difficulty_level`),
  KEY `courses_status_index` (`status`),
  KEY `courses_created_at_index` (`created_at`),
  CONSTRAINT `courses_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,2,'Laravel Complete Guide','laravel-complete-guide','Learn Laravel from scratch to advanced level','Web Development','intermediate','published',40,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(2,2,'React Modern Development','react-modern-development','Build modern web apps with React and hooks','Frontend','beginner','published',30,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(3,3,'Python for Data Science','python-for-data-science','Master data analysis and visualization with Python','Data Science','intermediate','published',50,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(4,3,'Machine Learning Basics','machine-learning-basics','Introduction to ML algorithms and applications','Artificial Intelligence','advanced','draft',60,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL);
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enrollments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `course_id` bigint unsigned NOT NULL,
  `pricing_plan_id` bigint unsigned DEFAULT NULL,
  `price_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` timestamp NULL DEFAULT NULL,
  `progress_percentage` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_user_id_course_id_unique` (`user_id`,`course_id`),
  KEY `enrollments_user_id_index` (`user_id`),
  KEY `enrollments_course_id_index` (`course_id`),
  KEY `enrollments_payment_status_index` (`payment_status`),
  KEY `enrollments_is_active_index` (`is_active`),
  KEY `enrollments_pricing_plan_id_foreign` (`pricing_plan_id`),
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_pricing_plan_id_foreign` FOREIGN KEY (`pricing_plan_id`) REFERENCES `pricing_plans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollments`
--

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lessons`
--

DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lessons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `prerequisite_lesson_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lessons_course_id_index` (`course_id`),
  KEY `lessons_type_index` (`type`),
  KEY `lessons_is_published_index` (`is_published`),
  KEY `lessons_prerequisite_lesson_id_foreign` (`prerequisite_lesson_id`),
  KEY `lessons_course_id_order_index` (`course_id`,`order`),
  CONSTRAINT `lessons_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lessons_prerequisite_lesson_id_foreign` FOREIGN KEY (`prerequisite_lesson_id`) REFERENCES `lessons` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lessons`
--

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;
INSERT INTO `lessons` VALUES (1,1,1,NULL,'Introduction to Laravel','Overview of Laravel framework','video','Laravel is a powerful PHP framework','https://youtube.com/watch?v=example1',1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(2,1,2,1,'Laravel Routing','Understanding Laravel routing system','video','Routes define how your app responds to requests','https://youtube.com/watch?v=example2',1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(3,1,3,2,'Eloquent ORM','Working with Eloquent models','text','Eloquent makes database operations easy and intuitive',NULL,1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(4,2,1,NULL,'React Fundamentals','Learn React basics','video','React is a JavaScript library for building UIs','https://youtube.com/watch?v=example3',1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(5,2,2,4,'React Hooks','Master useState and useEffect','video','Hooks let you use state in functional components','https://youtube.com/watch?v=example4',1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(6,3,1,NULL,'Python Basics','Python syntax and data types','text','Python is easy to learn and powerful',NULL,1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(7,3,2,6,'Pandas Library','Data manipulation with Pandas','video','Pandas makes data analysis simple','https://youtube.com/watch?v=example5',1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL),(8,3,3,7,'Data Visualization Quiz','Test your knowledge','quiz','Quiz about matplotlib and seaborn',NULL,1,'2025-11-04 04:34:44','2025-11-04 04:34:44',NULL);
/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_reset_tokens_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2019_12_14_000001_create_personal_access_tokens_table',1),(5,'2025_11_02_223054_create_courses_table',1),(6,'2025_11_02_223143_create_lessons_table',1),(7,'2025_11_02_223217_create_enrollments_table',1),(8,'2025_11_02_223606_create_progress_table',1),(9,'2025_11_02_223758_create_pricing_plans_table',1),(10,'2025_11_04_020433_add_pricing_plan_fields_to_enrollments_table',1),(11,'2025_11_04_053129_create_certificates_table',1),(12,'2025_11_04_061429_add_order_and_prerequisite_to_lessons_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pricing_plans`
--

DROP TABLE IF EXISTS `pricing_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pricing_plans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EGP',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pricing_plans_course_id_index` (`course_id`),
  KEY `pricing_plans_type_index` (`type`),
  KEY `pricing_plans_is_active_index` (`is_active`),
  KEY `pricing_plans_course_id_is_active_index` (`course_id`,`is_active`),
  CONSTRAINT `pricing_plans_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pricing_plans`
--

LOCK TABLES `pricing_plans` WRITE;
/*!40000 ALTER TABLE `pricing_plans` DISABLE KEYS */;
INSERT INTO `pricing_plans` VALUES (1,1,'Standard Access','one_time',299.00,199.00,'USD',1,'2025-11-04 04:34:44','2026-05-04 03:34:44','2025-11-04 04:34:44','2025-11-04 04:34:44'),(2,2,'Full Course','one_time',199.00,149.00,'USD',1,'2025-11-04 04:34:44','2026-02-04 04:34:44','2025-11-04 04:34:44','2025-11-04 04:34:44'),(3,3,'Monthly Subscription','subscription',49.00,NULL,'USD',1,'2025-11-04 04:34:44',NULL,'2025-11-04 04:34:44','2025-11-04 04:34:44'),(4,3,'Lifetime Access','one_time',399.00,299.00,'USD',1,'2025-11-04 04:34:44',NULL,'2025-11-04 04:34:44','2025-11-04 04:34:44');
/*!40000 ALTER TABLE `pricing_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `progress`
--

DROP TABLE IF EXISTS `progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `progress` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `lesson_id` bigint unsigned NOT NULL,
  `enrollment_id` bigint unsigned NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT '0',
  `quiz_score` int DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `progress_user_id_lesson_id_unique` (`user_id`,`lesson_id`),
  KEY `progress_user_id_index` (`user_id`),
  KEY `progress_lesson_id_index` (`lesson_id`),
  KEY `progress_enrollment_id_index` (`enrollment_id`),
  KEY `progress_is_completed_index` (`is_completed`),
  KEY `progress_user_id_is_completed_index` (`user_id`,`is_completed`),
  CONSTRAINT `progress_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `progress_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `progress_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `progress`
--

LOCK TABLES `progress` WRITE;
/*!40000 ALTER TABLE `progress` DISABLE KEYS */;
/*!40000 ALTER TABLE `progress` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@eduhub.com',NULL,'$2y$12$zKl0VY.z1nA89kEsSHRKheE4KgwMtaOFbdkSqyxcSYW068Qyx4gqa','admin','01012345678',1,NULL,'2025-11-04 04:34:39','2025-11-04 04:34:39'),(2,'instructor 1','instructor1@eduhub.com',NULL,'$2y$12$Ii1FOKJRmq4lFPyiQznzHuWXLRHHOOPbZSbrB.D5FadZB87IfxzCe','instructor','01098765432',1,NULL,'2025-11-04 04:34:40','2025-11-04 04:34:40'),(3,'instructor 2','instructor2@eduhub.com',NULL,'$2y$12$LchtNng6mdPEJFBfEUhW/On/8hHQtFQQeGmT6H7M8CmBZci/eWZaK','instructor','01123456789',1,NULL,'2025-11-04 04:34:40','2025-11-04 04:34:40'),(4,'Jaron Nitzsche IV','rodrigo70@example.org',NULL,'$2y$12$k4zCZkZvG2wYpf.o25o.f.XlI.orY5IezI26x5V6VpybRqG57ABtC','student','01022362183',0,NULL,'2025-11-04 04:34:40','2025-11-04 04:34:40'),(5,'Mrs. Rhianna Douglas I','mcglynn.theron@example.com',NULL,'$2y$12$OKIvcFeXdpF4bUsD3LL9Jub.pG/u3jOUcuwmJWXX8tl2DbFw7SpJm','student','01043338093',0,NULL,'2025-11-04 04:34:40','2025-11-04 04:34:40'),(6,'Jayda Schumm II','enrico65@example.net',NULL,'$2y$12$1IfwX.OrUPuE9TbFpIQISOFwbrezrq/qq4iOlKa.mnpNZDHndU3UG','student','01024651075',1,NULL,'2025-11-04 04:34:40','2025-11-04 04:34:40'),(7,'Jannie Ward DVM','koch.derrick@example.net',NULL,'$2y$12$4hLZOOY9ticzNSnRTMiRfuyrLGp3Iit9JXvZ/8J1VpWV8bEqkz7Uy','student','01076607461',0,NULL,'2025-11-04 04:34:41','2025-11-04 04:34:41'),(8,'Garnett Rodriguez II','brooke.schmidt@example.com',NULL,'$2y$12$Ol38XtJW/9PdbWtg4KIBsO93f7yWFhdPkRGfx1ijBj1ieeiVSDzb.','student','01077952649',1,NULL,'2025-11-04 04:34:41','2025-11-04 04:34:41'),(9,'Catharine Hills','theodora93@example.com',NULL,'$2y$12$k1r.vIlWBlmE9oItLs9UL.9WxoGd.oXkM6/uUNChxMwyXeZ7/uqlO','student','01033595803',0,NULL,'2025-11-04 04:34:41','2025-11-04 04:34:41'),(10,'Ms. Carmella Daniel I','davis.leann@example.net',NULL,'$2y$12$rlm3g./gGOL/l9VM4gIKT.EoZWHql.mzI7sC/OfgUxIPqXZgAGiby','student','01054381190',1,NULL,'2025-11-04 04:34:41','2025-11-04 04:34:41'),(11,'Abraham Powlowski','karina.ullrich@example.com',NULL,'$2y$12$qpevHrsrehcmacOd.SfQ5u/VNe53QstnG.eDixm7lGZMs9u4dPv66','student','01052772805',1,NULL,'2025-11-04 04:34:41','2025-11-04 04:34:41'),(12,'Hayley Cassin II','jeremy91@example.com',NULL,'$2y$12$w2JM7majRwmLC9nfz1pXjeW1Ni0OVdHzNBJJqubdB3T99EPfhUbky','student','01045244347',1,NULL,'2025-11-04 04:34:42','2025-11-04 04:34:42'),(13,'Christy Franecki PhD','mireya.stoltenberg@example.net',NULL,'$2y$12$TrKKI5HVXFERPmypCfcsgubpnzSGi6Hmy349jFcQ4jkacMXoNyBmu','student','01030424087',0,NULL,'2025-11-04 04:34:42','2025-11-04 04:34:42'),(14,'Miss Kiara Harber','kristian45@example.net',NULL,'$2y$12$kuSm4hC8xLPTBKPB1haIbOelzFpIpWDZHt7kRvqjvdYO2WUK7eByi','student','01092288805',0,NULL,'2025-11-04 04:34:42','2025-11-04 04:34:42'),(15,'Jovanny Wiza IV','uriah.hills@example.net',NULL,'$2y$12$Ve3AuhCal9MN83gj32ISIOcpLy1ZIR4MX2HjZqQnTvkTJMpeU4QgG','student','01031897923',0,NULL,'2025-11-04 04:34:42','2025-11-04 04:34:42'),(16,'Clementina Klocko','jasper72@example.org',NULL,'$2y$12$pXFxKzlctgHLhY4ChSVK3ORfU99kvItcYRi0L8KO756E4QAsUAaOq','student','01026604959',1,NULL,'2025-11-04 04:34:42','2025-11-04 04:34:42'),(17,'Prof. Julio Fritsch DVM','dana73@example.net',NULL,'$2y$12$c.3rOJBsX3dLeG6Weg/G6Oe6HITBS3jsRMxI.f4GR14n3c5H4jgp2','student','01066566390',1,NULL,'2025-11-04 04:34:43','2025-11-04 04:34:43'),(18,'Prof. Ulises Bernier DDS','hardy58@example.org',NULL,'$2y$12$zV/umcoWZvPoBc80wJDc..PswNPkpWHwvBZ.82ISPAYbHkIusO17a','student','01089358249',1,NULL,'2025-11-04 04:34:43','2025-11-04 04:34:43'),(19,'Maynard Bernhard DVM','gjacobs@example.org',NULL,'$2y$12$dy1o6luG4e4axIyyTsNR0u9NXNUU4sgMQClk5OFtizIRSQq8u2hJK','student','01013836515',0,NULL,'2025-11-04 04:34:43','2025-11-04 04:34:43'),(20,'Donavon Muller V','gutkowski.rogelio@example.com',NULL,'$2y$12$tD/c6rORJoiz2ky6g.nyxeMjVPqe645Nm6Vs/wammHdkbG1Z.oeGe','student','01071594833',1,NULL,'2025-11-04 04:34:43','2025-11-04 04:34:43'),(21,'Sidney O\'Conner','rosalia.bechtelar@example.com',NULL,'$2y$12$IUFEliSpPV2sTvqzBHcTBOdlbuZlcMNVKgzGB3CWjWlL4BFPjTPle','student','01094252389',0,NULL,'2025-11-04 04:34:43','2025-11-04 04:34:43'),(22,'Braulio Carroll','brody60@example.net',NULL,'$2y$12$kYcfqgXmF0GvCDYWDMNbCeNIxH5QRA3oJ6HMfXWGjkZfw84gpMV3O','student','01069977753',1,NULL,'2025-11-04 04:34:44','2025-11-04 04:34:44'),(23,'Dr. Alec Stark','kody03@example.com',NULL,'$2y$12$PCa2yoCS2cKjpTV0ZLW/6enyTpQk95iB7vQ/PhSGFR8JcLYsuw55G','student','01097576397',0,NULL,'2025-11-04 04:34:44','2025-11-04 04:34:44');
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

-- Dump completed on 2025-11-04  8:35:57
