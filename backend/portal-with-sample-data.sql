/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.23-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: 127.0.0.1    Database: portal
-- ------------------------------------------------------
-- Server version	10.6.23-MariaDB-0ubuntu0.22.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `announcement`
--

DROP TABLE IF EXISTS `announcement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `body` longtext NOT NULL,
  `published_at` datetime NOT NULL,
  `hackathon_id` int(11) NOT NULL,
  `author_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_4DB9D91C996D90CF` (`hackathon_id`),
  KEY `IDX_4DB9D91CF675F31B` (`author_id`),
  CONSTRAINT `FK_4DB9D91C996D90CF` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathon` (`id`),
  CONSTRAINT `FK_4DB9D91CF675F31B` FOREIGN KEY (`author_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcement`
--

LOCK TABLES `announcement` WRITE;
/*!40000 ALTER TABLE `announcement` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcement` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `application`
--

DROP TABLE IF EXISTS `application`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `application` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(16) NOT NULL,
  `school` varchar(128) NOT NULL,
  `major` varchar(128) NOT NULL,
  `attended_before` tinyint(4) NOT NULL,
  `looking_for_team` tinyint(4) DEFAULT NULL,
  `agreed_to_terms_at` datetime NOT NULL,
  `terms_version` varchar(32) NOT NULL,
  `submitted_at` datetime NOT NULL,
  `checked_in_at` datetime DEFAULT NULL,
  `waiver_signed_at` datetime DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `hackathon_id` int(11) NOT NULL,
  `resume_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_application_user_hackathon` (`user_id`,`hackathon_id`),
  KEY `IDX_A45BDDC1A76ED395` (`user_id`),
  KEY `IDX_A45BDDC1996D90CF` (`hackathon_id`),
  KEY `IDX_A45BDDC1D262AF09` (`resume_id`),
  KEY `idx_application_hackathon_status` (`hackathon_id`,`status`),
  CONSTRAINT `FK_A45BDDC1996D90CF` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathon` (`id`),
  CONSTRAINT `FK_A45BDDC1A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_A45BDDC1D262AF09` FOREIGN KEY (`resume_id`) REFERENCES `file` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `application`
--

LOCK TABLES `application` WRITE;
/*!40000 ALTER TABLE `application` DISABLE KEYS */;
INSERT INTO `application` VALUES (1,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,1,1,NULL);
INSERT INTO `application` VALUES (2,'submitted','University of Nevada, Las Vegas','Computer Engineering',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,2,1,NULL);
INSERT INTO `application` VALUES (3,'submitted','University of Nevada, Las Vegas','Electrical Engineering',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,3,1,NULL);
INSERT INTO `application` VALUES (4,'submitted','University of Nevada, Las Vegas','Mechanical Engineering',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,4,1,NULL);
INSERT INTO `application` VALUES (5,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,5,1,NULL);
INSERT INTO `application` VALUES (6,'submitted','University of Nevada, Las Vegas','Information Systems',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,6,1,NULL);
INSERT INTO `application` VALUES (7,'submitted','University of Nevada, Las Vegas','Mathematics',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,7,1,NULL);
INSERT INTO `application` VALUES (8,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,8,1,NULL);
INSERT INTO `application` VALUES (9,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,9,1,NULL);
INSERT INTO `application` VALUES (10,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,10,1,NULL);
INSERT INTO `application` VALUES (11,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,11,1,NULL);
INSERT INTO `application` VALUES (12,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,12,1,NULL);
INSERT INTO `application` VALUES (13,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,13,1,NULL);
INSERT INTO `application` VALUES (14,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,14,1,NULL);
INSERT INTO `application` VALUES (15,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,15,1,NULL);
INSERT INTO `application` VALUES (16,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,16,1,NULL);
INSERT INTO `application` VALUES (17,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,17,1,NULL);
INSERT INTO `application` VALUES (18,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,18,1,NULL);
INSERT INTO `application` VALUES (19,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,19,1,NULL);
INSERT INTO `application` VALUES (20,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,20,1,NULL);
INSERT INTO `application` VALUES (21,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,21,1,NULL);
INSERT INTO `application` VALUES (22,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,22,1,NULL);
INSERT INTO `application` VALUES (23,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,23,1,NULL);
INSERT INTO `application` VALUES (24,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,24,1,NULL);
INSERT INTO `application` VALUES (25,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,25,1,NULL);
INSERT INTO `application` VALUES (26,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,26,1,NULL);
INSERT INTO `application` VALUES (27,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,27,1,NULL);
INSERT INTO `application` VALUES (28,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,28,1,NULL);
INSERT INTO `application` VALUES (29,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,29,1,NULL);
INSERT INTO `application` VALUES (30,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,30,1,NULL);
INSERT INTO `application` VALUES (31,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,31,1,NULL);
INSERT INTO `application` VALUES (32,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,32,1,NULL);
INSERT INTO `application` VALUES (33,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,33,1,NULL);
INSERT INTO `application` VALUES (34,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,34,1,NULL);
INSERT INTO `application` VALUES (35,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,35,1,NULL);
INSERT INTO `application` VALUES (36,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,36,1,NULL);
INSERT INTO `application` VALUES (37,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,37,1,NULL);
INSERT INTO `application` VALUES (38,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,38,1,NULL);
INSERT INTO `application` VALUES (39,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,39,1,NULL);
INSERT INTO `application` VALUES (40,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,40,1,NULL);
INSERT INTO `application` VALUES (41,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,41,1,NULL);
INSERT INTO `application` VALUES (42,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,42,1,NULL);
INSERT INTO `application` VALUES (43,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,43,1,NULL);
INSERT INTO `application` VALUES (44,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,44,1,NULL);
INSERT INTO `application` VALUES (45,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,45,1,NULL);
INSERT INTO `application` VALUES (46,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,46,1,NULL);
INSERT INTO `application` VALUES (47,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,47,1,NULL);
INSERT INTO `application` VALUES (48,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,48,1,NULL);
INSERT INTO `application` VALUES (49,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,49,1,NULL);
INSERT INTO `application` VALUES (50,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,50,1,NULL);
INSERT INTO `application` VALUES (51,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,51,1,NULL);
INSERT INTO `application` VALUES (52,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,52,1,NULL);
INSERT INTO `application` VALUES (53,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,53,1,NULL);
INSERT INTO `application` VALUES (54,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,54,1,NULL);
INSERT INTO `application` VALUES (55,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,55,1,NULL);
INSERT INTO `application` VALUES (56,'submitted','University of Nevada, Las Vegas','Computer Science',1,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,56,1,NULL);
INSERT INTO `application` VALUES (57,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,57,1,NULL);
INSERT INTO `application` VALUES (58,'submitted','University of Nevada, Las Vegas','Computer Science',0,NULL,'2026-11-09 04:14:04','2026-11-07','2026-11-09 04:14:04',NULL,NULL,58,1,NULL);
/*!40000 ALTER TABLE `application` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action` varchar(64) NOT NULL,
  `subject_type` varchar(32) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `actor_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_F6E1C0F510DAF24A` (`actor_id`),
  KEY `idx_audit_log_created_at` (`created_at`),
  CONSTRAINT `FK_F6E1C0F510DAF24A` FOREIGN KEY (`actor_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_log`
--

LOCK TABLES `audit_log` WRITE;
/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20261109030843','2026-11-09 04:14:02',1703);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `file`
--

DROP TABLE IF EXISTS `file`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `file` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kind` varchar(16) NOT NULL,
  `stored_name` varchar(64) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `size` int(11) NOT NULL,
  `uploaded_at` datetime NOT NULL,
  `owner_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_8C9F36101185AF6A` (`stored_name`),
  KEY `IDX_8C9F36107E3C61F9` (`owner_id`),
  CONSTRAINT `FK_8C9F36107E3C61F9` FOREIGN KEY (`owner_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `file`
--

LOCK TABLES `file` WRITE;
/*!40000 ALTER TABLE `file` DISABLE KEYS */;
/*!40000 ALTER TABLE `file` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hackathon`
--

DROP TABLE IF EXISTS `hackathon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `hackathon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `registration_opens_at` datetime NOT NULL,
  `registration_closes_at` datetime NOT NULL,
  `max_team_size` int(11) NOT NULL,
  `capacity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_hackathon_starts_at` (`starts_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hackathon`
--

LOCK TABLES `hackathon` WRITE;
/*!40000 ALTER TABLE `hackathon` DISABLE KEYS */;
INSERT INTO `hackathon` VALUES (1,'RebelHacks 2027','2027-02-20 17:00:00','2027-02-22 02:00:00','2026-11-23 20:00:00','2027-02-20 07:59:00',5,300);
/*!40000 ALTER TABLE `hackathon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_item`
--

DROP TABLE IF EXISTS `schedule_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime DEFAULT NULL,
  `location` varchar(128) DEFAULT NULL,
  `hackathon_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_FF530545996D90CF` (`hackathon_id`),
  KEY `idx_schedule_item_hackathon_starts_at` (`hackathon_id`,`starts_at`),
  CONSTRAINT `FK_FF530545996D90CF` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathon` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_item`
--

LOCK TABLES `schedule_item` WRITE;
/*!40000 ALTER TABLE `schedule_item` DISABLE KEYS */;
INSERT INTO `schedule_item` VALUES (1,'Check-in','2027-02-20 17:00:00','2027-02-20 18:00:00','SEB Auditorium',1);
INSERT INTO `schedule_item` VALUES (2,'Opening ceremony','2027-02-20 18:00:00','2027-02-20 19:00:00','SEB Auditorium',1);
INSERT INTO `schedule_item` VALUES (3,'Hacking starts','2027-02-20 19:00:00',NULL,NULL,1);
INSERT INTO `schedule_item` VALUES (4,'Lunch','2027-02-20 20:30:00','2027-02-20 21:30:00',NULL,1);
INSERT INTO `schedule_item` VALUES (5,'Dinner','2027-02-21 02:30:00','2027-02-21 03:30:00',NULL,1);
INSERT INTO `schedule_item` VALUES (6,'Breakfast','2027-02-21 16:00:00','2027-02-21 17:00:00',NULL,1);
INSERT INTO `schedule_item` VALUES (7,'Hacking ends','2027-02-21 19:00:00',NULL,NULL,1);
INSERT INTO `schedule_item` VALUES (8,'Judging','2027-02-21 19:30:00','2027-02-21 22:30:00',NULL,1);
INSERT INTO `schedule_item` VALUES (9,'Closing ceremony','2027-02-22 00:30:00','2027-02-22 01:30:00','SEB Auditorium',1);
/*!40000 ALTER TABLE `schedule_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `submission`
--

DROP TABLE IF EXISTS `submission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `submission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_name` varchar(80) DEFAULT NULL,
  `description` varchar(1500) DEFAULT NULL,
  `tech` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `devpost_url` varchar(255) DEFAULT NULL,
  `updated_at` datetime NOT NULL,
  `team_id` int(11) NOT NULL,
  `updated_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_DB055AF3296CD8AE` (`team_id`),
  KEY `IDX_DB055AF3896DBBDE` (`updated_by_id`),
  CONSTRAINT `FK_DB055AF3296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_DB055AF3896DBBDE` FOREIGN KEY (`updated_by_id`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `submission`
--

LOCK TABLES `submission` WRITE;
/*!40000 ALTER TABLE `submission` DISABLE KEYS */;
/*!40000 ALTER TABLE `submission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team`
--

DROP TABLE IF EXISTS `team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(48) NOT NULL,
  `invite_code` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `hackathon_id` int(11) NOT NULL,
  `leader_id` int(11) DEFAULT NULL,
  `track_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_C4E0A61F6F21F112` (`invite_code`),
  UNIQUE KEY `uniq_team_hackathon_name` (`hackathon_id`,`name`),
  UNIQUE KEY `UNIQ_C4E0A61F73154ED4` (`leader_id`),
  KEY `IDX_C4E0A61F996D90CF` (`hackathon_id`),
  KEY `IDX_C4E0A61F5ED23C43` (`track_id`),
  KEY `idx_team_hackathon_track` (`hackathon_id`,`track_id`),
  CONSTRAINT `FK_C4E0A61F5ED23C43` FOREIGN KEY (`track_id`) REFERENCES `track` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C4E0A61F73154ED4` FOREIGN KEY (`leader_id`) REFERENCES `team_member` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_C4E0A61F996D90CF` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathon` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team`
--

LOCK TABLES `team` WRITE;
/*!40000 ALTER TABLE `team` DISABLE KEYS */;
INSERT INTO `team` VALUES (1,'ZZ Test Team 01','960aef9ea37e85a9','2026-11-09 04:14:04',1,1,1);
INSERT INTO `team` VALUES (2,'ZZ Test Team 02','868303bf2f766338','2026-11-09 04:14:04',1,3,3);
INSERT INTO `team` VALUES (3,'ZZ Test Team 03','f5750f3278b8329d','2026-11-09 04:14:04',1,5,4);
INSERT INTO `team` VALUES (4,'ZZ Test Team 04','84b59c4faeaa4f94','2026-11-09 04:14:04',1,7,2);
INSERT INTO `team` VALUES (5,'ZZ Test Team 05','c43f1c04639ff76b','2026-11-09 04:14:04',1,9,1);
INSERT INTO `team` VALUES (6,'ZZ Test Team 06','947bd767de932952','2026-11-09 04:14:04',1,11,3);
INSERT INTO `team` VALUES (7,'ZZ Test Team 07','584639699b58f21b','2026-11-09 04:14:04',1,13,4);
INSERT INTO `team` VALUES (8,'ZZ Test Team 08','ac6f7c4810477b7c','2026-11-09 04:14:04',1,15,2);
INSERT INTO `team` VALUES (9,'ZZ Test Team 09','9fce6271b716fecc','2026-11-09 04:14:04',1,17,1);
INSERT INTO `team` VALUES (10,'ZZ Test Team 10','25b6e12aace3213e','2026-11-09 04:14:04',1,19,3);
INSERT INTO `team` VALUES (11,'ZZ Test Team 11','368c06b94046a5fd','2026-11-09 04:14:04',1,21,4);
INSERT INTO `team` VALUES (12,'ZZ Test Team 12','acb8053df9b0429c','2026-11-09 04:14:04',1,23,1);
INSERT INTO `team` VALUES (13,'ZZ Test Team 13','745891156a94a931','2026-11-09 04:14:04',1,25,1);
INSERT INTO `team` VALUES (14,'ZZ Test Team 14','bbb1c862aab582a6','2026-11-09 04:14:04',1,27,3);
INSERT INTO `team` VALUES (15,'ZZ Test Team 15','69ca1b598b413250','2026-11-09 04:14:04',1,29,4);
INSERT INTO `team` VALUES (16,'ZZ Test Team 16','42bbd646d67b1834','2026-11-09 04:14:04',1,31,2);
INSERT INTO `team` VALUES (17,'ZZ Test Team 17','a7bafa219413ff1e','2026-11-09 04:14:04',1,33,1);
INSERT INTO `team` VALUES (18,'ZZ Test Team 18','fc20d16820d3659c','2026-11-09 04:14:04',1,35,3);
INSERT INTO `team` VALUES (19,'ZZ Test Team 19','18cb6be1bfcd2374','2026-11-09 04:14:04',1,37,4);
INSERT INTO `team` VALUES (20,'ZZ Test Team 20','091f278c6e3cbc02','2026-11-09 04:14:04',1,39,2);
INSERT INTO `team` VALUES (21,'ZZ Test Team 21','ee3eee2a2cb18743','2026-11-09 04:14:04',1,41,1);
INSERT INTO `team` VALUES (22,'ZZ Test Team 22','2d8ebbe485001335','2026-11-09 04:14:04',1,43,3);
INSERT INTO `team` VALUES (23,'ZZ Test Team 23','048c71ff02d4c77e','2026-11-09 04:14:04',1,45,4);
INSERT INTO `team` VALUES (24,'ZZ Test Team 24','dc949646295a9725','2026-11-09 04:14:04',1,47,1);
INSERT INTO `team` VALUES (25,'ZZ Test Team 25','81e593b0a5c32c4e','2026-11-09 04:14:04',1,49,1);
/*!40000 ALTER TABLE `team` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_invite`
--

DROP TABLE IF EXISTS `team_invite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_invite` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(16) NOT NULL,
  `created_at` datetime NOT NULL,
  `responded_at` datetime DEFAULT NULL,
  `team_id` int(11) NOT NULL,
  `invitee_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_team_invite_team_invitee` (`team_id`,`invitee_id`),
  KEY `IDX_B1F9570E296CD8AE` (`team_id`),
  KEY `IDX_B1F9570E7A512022` (`invitee_id`),
  CONSTRAINT `FK_B1F9570E296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_B1F9570E7A512022` FOREIGN KEY (`invitee_id`) REFERENCES `application` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_invite`
--

LOCK TABLES `team_invite` WRITE;
/*!40000 ALTER TABLE `team_invite` DISABLE KEYS */;
/*!40000 ALTER TABLE `team_invite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_member`
--

DROP TABLE IF EXISTS `team_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `joined_at` datetime NOT NULL,
  `team_id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_6FFBDA13E030ACD` (`application_id`),
  KEY `IDX_6FFBDA1296CD8AE` (`team_id`),
  CONSTRAINT `FK_6FFBDA1296CD8AE` FOREIGN KEY (`team_id`) REFERENCES `team` (`id`),
  CONSTRAINT `FK_6FFBDA13E030ACD` FOREIGN KEY (`application_id`) REFERENCES `application` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_member`
--

LOCK TABLES `team_member` WRITE;
/*!40000 ALTER TABLE `team_member` DISABLE KEYS */;
INSERT INTO `team_member` VALUES (1,'2026-11-09 04:14:04',1,9);
INSERT INTO `team_member` VALUES (2,'2026-11-09 04:14:04',1,10);
INSERT INTO `team_member` VALUES (3,'2026-11-09 04:14:04',2,11);
INSERT INTO `team_member` VALUES (4,'2026-11-09 04:14:04',2,12);
INSERT INTO `team_member` VALUES (5,'2026-11-09 04:14:04',3,13);
INSERT INTO `team_member` VALUES (6,'2026-11-09 04:14:04',3,14);
INSERT INTO `team_member` VALUES (7,'2026-11-09 04:14:04',4,15);
INSERT INTO `team_member` VALUES (8,'2026-11-09 04:14:04',4,16);
INSERT INTO `team_member` VALUES (9,'2026-11-09 04:14:04',5,17);
INSERT INTO `team_member` VALUES (10,'2026-11-09 04:14:04',5,18);
INSERT INTO `team_member` VALUES (11,'2026-11-09 04:14:04',6,19);
INSERT INTO `team_member` VALUES (12,'2026-11-09 04:14:04',6,20);
INSERT INTO `team_member` VALUES (13,'2026-11-09 04:14:04',7,21);
INSERT INTO `team_member` VALUES (14,'2026-11-09 04:14:04',7,22);
INSERT INTO `team_member` VALUES (15,'2026-11-09 04:14:04',8,23);
INSERT INTO `team_member` VALUES (16,'2026-11-09 04:14:04',8,24);
INSERT INTO `team_member` VALUES (17,'2026-11-09 04:14:04',9,25);
INSERT INTO `team_member` VALUES (18,'2026-11-09 04:14:04',9,26);
INSERT INTO `team_member` VALUES (19,'2026-11-09 04:14:04',10,27);
INSERT INTO `team_member` VALUES (20,'2026-11-09 04:14:04',10,28);
INSERT INTO `team_member` VALUES (21,'2026-11-09 04:14:04',11,29);
INSERT INTO `team_member` VALUES (22,'2026-11-09 04:14:04',11,30);
INSERT INTO `team_member` VALUES (23,'2026-11-09 04:14:04',12,31);
INSERT INTO `team_member` VALUES (24,'2026-11-09 04:14:04',12,32);
INSERT INTO `team_member` VALUES (25,'2026-11-09 04:14:04',13,33);
INSERT INTO `team_member` VALUES (26,'2026-11-09 04:14:04',13,34);
INSERT INTO `team_member` VALUES (27,'2026-11-09 04:14:04',14,35);
INSERT INTO `team_member` VALUES (28,'2026-11-09 04:14:04',14,36);
INSERT INTO `team_member` VALUES (29,'2026-11-09 04:14:04',15,37);
INSERT INTO `team_member` VALUES (30,'2026-11-09 04:14:04',15,38);
INSERT INTO `team_member` VALUES (31,'2026-11-09 04:14:04',16,39);
INSERT INTO `team_member` VALUES (32,'2026-11-09 04:14:04',16,40);
INSERT INTO `team_member` VALUES (33,'2026-11-09 04:14:04',17,41);
INSERT INTO `team_member` VALUES (34,'2026-11-09 04:14:04',17,42);
INSERT INTO `team_member` VALUES (35,'2026-11-09 04:14:04',18,43);
INSERT INTO `team_member` VALUES (36,'2026-11-09 04:14:04',18,44);
INSERT INTO `team_member` VALUES (37,'2026-11-09 04:14:04',19,45);
INSERT INTO `team_member` VALUES (38,'2026-11-09 04:14:04',19,46);
INSERT INTO `team_member` VALUES (39,'2026-11-09 04:14:04',20,47);
INSERT INTO `team_member` VALUES (40,'2026-11-09 04:14:04',20,48);
INSERT INTO `team_member` VALUES (41,'2026-11-09 04:14:04',21,49);
INSERT INTO `team_member` VALUES (42,'2026-11-09 04:14:04',21,50);
INSERT INTO `team_member` VALUES (43,'2026-11-09 04:14:04',22,51);
INSERT INTO `team_member` VALUES (44,'2026-11-09 04:14:04',22,52);
INSERT INTO `team_member` VALUES (45,'2026-11-09 04:14:04',23,53);
INSERT INTO `team_member` VALUES (46,'2026-11-09 04:14:04',23,54);
INSERT INTO `team_member` VALUES (47,'2026-11-09 04:14:04',24,55);
INSERT INTO `team_member` VALUES (48,'2026-11-09 04:14:04',24,56);
INSERT INTO `team_member` VALUES (49,'2026-11-09 04:14:04',25,57);
INSERT INTO `team_member` VALUES (50,'2026-11-09 04:14:04',25,58);
/*!40000 ALTER TABLE `team_member` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `track`
--

DROP TABLE IF EXISTS `track`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `track` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `beginners_only` tinyint(4) NOT NULL DEFAULT 0,
  `hackathon_id` int(11) NOT NULL,
  `fallback_track_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_track_hackathon_name` (`hackathon_id`,`name`),
  KEY `IDX_D6E3F8A6996D90CF` (`hackathon_id`),
  KEY `IDX_D6E3F8A68086D2EF` (`fallback_track_id`),
  CONSTRAINT `FK_D6E3F8A68086D2EF` FOREIGN KEY (`fallback_track_id`) REFERENCES `track` (`id`) ON DELETE SET NULL,
  CONSTRAINT `FK_D6E3F8A6996D90CF` FOREIGN KEY (`hackathon_id`) REFERENCES `hackathon` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `track`
--

LOCK TABLES `track` WRITE;
/*!40000 ALTER TABLE `track` DISABLE KEYS */;
INSERT INTO `track` VALUES (1,'Example Track 1',NULL,0,1,NULL);
INSERT INTO `track` VALUES (2,'Beginner','For participants attending their first RebelHacks event',1,1,1);
INSERT INTO `track` VALUES (3,'Example Track 2',NULL,0,1,NULL);
INSERT INTO `track` VALUES (4,'Example Track 3',NULL,0,1,NULL);
/*!40000 ALTER TABLE `track` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(180) NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) NOT NULL,
  `is_verified` tinyint(4) NOT NULL,
  `first_name` varchar(128) NOT NULL,
  `last_name` varchar(128) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'ava@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Ava','Nguyen','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (2,'liam@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Liam','Chen','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (3,'mateo@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Mateo','Rivera','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (4,'jordan@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Jordan','Lee','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (5,'sofia@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Sofia','Patel','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (6,'noah@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Noah','Brooks','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (7,'eva@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Eva','Flores','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (8,'alex@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Alex','Kim','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (9,'zz.team.01.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 01','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (10,'zz.team.01.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 01','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (11,'zz.team.02.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 02','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (12,'zz.team.02.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 02','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (13,'zz.team.03.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 03','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (14,'zz.team.03.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 03','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (15,'zz.team.04.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 04','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (16,'zz.team.04.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 04','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (17,'zz.team.05.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 05','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (18,'zz.team.05.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 05','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (19,'zz.team.06.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 06','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (20,'zz.team.06.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 06','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (21,'zz.team.07.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 07','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (22,'zz.team.07.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 07','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (23,'zz.team.08.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 08','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (24,'zz.team.08.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 08','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (25,'zz.team.09.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 09','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (26,'zz.team.09.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 09','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (27,'zz.team.10.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 10','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (28,'zz.team.10.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 10','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (29,'zz.team.11.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 11','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (30,'zz.team.11.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 11','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (31,'zz.team.12.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 12','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (32,'zz.team.12.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 12','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (33,'zz.team.13.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 13','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (34,'zz.team.13.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 13','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (35,'zz.team.14.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 14','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (36,'zz.team.14.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 14','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (37,'zz.team.15.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 15','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (38,'zz.team.15.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 15','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (39,'zz.team.16.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 16','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (40,'zz.team.16.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 16','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (41,'zz.team.17.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 17','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (42,'zz.team.17.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 17','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (43,'zz.team.18.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 18','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (44,'zz.team.18.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 18','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (45,'zz.team.19.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 19','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (46,'zz.team.19.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 19','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (47,'zz.team.20.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 20','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (48,'zz.team.20.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 20','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (49,'zz.team.21.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 21','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (50,'zz.team.21.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 21','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (51,'zz.team.22.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 22','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (52,'zz.team.22.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 22','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (53,'zz.team.23.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 23','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (54,'zz.team.23.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 23','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (55,'zz.team.24.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 24','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (56,'zz.team.24.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 24','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (57,'zz.team.25.lead@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 25','Lead','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (58,'zz.team.25.member@demo.com','[]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'ZZ Team 25','Member','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (59,'judge1@demo.com','[\"ROLE_JUDGE\"]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Judge','One','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (60,'judge2@demo.com','[\"ROLE_JUDGE\"]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Judge','Two','2026-11-09 04:14:04');
INSERT INTO `user` VALUES (61,'judge3@demo.com','[\"ROLE_JUDGE\"]','$2y$13$hXd/vsjyaj5TQzhB10W3rO4YVQpsU8ajQEKonOjiSTXHPJ2Kxs2Oq',1,'Judge','Three','2026-11-09 04:14:04');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
