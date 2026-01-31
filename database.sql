/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: deposit_tracker
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `deposits`
--

DROP TABLE IF EXISTS `deposits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','returned','lost') DEFAULT 'pending',
  `is_empty` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `origin` enum('purchase','found') DEFAULT 'purchase',
  `purchase_date` date DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deposits`
--

LOCK TABLES `deposits` WRITE;
/*!40000 ALTER TABLE `deposits` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `deposits` VALUES
(1,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(2,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(3,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(4,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(5,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(6,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(7,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(8,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(9,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(10,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(11,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(12,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(13,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(14,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(15,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(16,'Plastic Bottle',0.50,'returned',0,'2026-01-25 21:44:07','found','2025-12-29','2026-01-25 23:08:41'),
(17,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(18,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(19,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(20,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(21,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(22,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(23,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(24,'Plastic Bottle',0.50,'returned',1,'2026-01-25 21:44:07','found','2025-12-29','2026-01-28 22:57:12'),
(61,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(62,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(63,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(64,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(65,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(66,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(67,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(68,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(69,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(70,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-28 22:57:12'),
(71,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-31 20:54:27'),
(72,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:06:50','purchase','2026-01-15','2026-01-31 20:54:27'),
(73,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:07:12','purchase','2026-01-17','2026-01-31 20:54:27'),
(74,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:07:12','purchase','2026-01-17','2026-01-31 20:54:27'),
(75,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:07:12','purchase','2026-01-17','2026-01-31 20:54:27'),
(76,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:07:12','purchase','2026-01-17','2026-01-31 20:54:27'),
(77,'Plastic Bottle',0.50,'returned',1,'2026-01-25 22:07:12','purchase','2026-01-17','2026-01-31 20:54:27'),
(78,'Plastic Bottle',0.50,'pending',1,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(79,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(80,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(81,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(82,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(83,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(84,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:12','purchase','2026-01-17',NULL),
(85,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(86,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(87,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(88,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(89,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(90,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(91,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(92,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(93,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(94,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(95,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL),
(96,'Plastic Bottle',0.50,'pending',0,'2026-01-25 22:07:25','purchase','2026-01-22',NULL);
/*!40000 ALTER TABLE `deposits` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `item_types`
--

DROP TABLE IF EXISTS `item_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `item_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_key` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_types`
--

LOCK TABLES `item_types` WRITE;
/*!40000 ALTER TABLE `item_types` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `item_types` VALUES
(1,'Plastic Bottle',0.50,'plastic'),
(2,'Glass Bottle',1.00,'glass'),
(3,'Metal Can',0.50,'can');
/*!40000 ALTER TABLE `item_types` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-01-31 23:36:31
