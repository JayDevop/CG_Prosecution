-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               9.1.0 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table revamp_common_admin.master_district
DROP TABLE IF EXISTS `master_district`;
CREATE TABLE IF NOT EXISTS `master_district` (
  `district_id` int NOT NULL,
  `district_lgd_code` int NOT NULL,
  `district_name_hi` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `district_name_en` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `division_id` int NOT NULL,
  PRIMARY KEY (`district_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table revamp_common_admin.master_district: ~33 rows (approximately)
INSERT INTO `master_district` (`district_id`, `district_lgd_code`, `district_name_hi`, `district_name_en`, `division_id`) VALUES
	(1, 646, 'बालोद', 'Balod', 2),
	(2, 644, 'बलौदाबाजार-भाटापारा', 'Balodabazar-Bhatapara', 1),
	(3, 649, 'बलरामपुर-रामानुजगंज', 'Balrampur-Ramanujganj', 4),
	(4, 374, 'बस्तर', 'Bastar', 5),
	(5, 650, 'बेमेतरा', 'Bemetara', 2),
	(6, 636, 'बीजापुर', 'Bijapur', 5),
	(7, 375, 'बिलासपुर', 'Bilaspur', 3),
	(8, 376, 'दक्षिण बस्तर दंतेवाड़ा', 'Dakshin Bastar Dantewada', 5),
	(9, 377, 'धमतरी', 'Dhamtari', 1),
	(10, 378, 'दुर्ग', 'Durg', 2),
	(11, 645, 'गरियाबंद', 'Gariyaband', 1),
	(12, 734, 'गौरेला-पेंड्रा-मरवाही', 'Gaurela-Pendra-Marwahi', 3),
	(13, 379, 'जांजगीर - चाम्पा', 'Janjgir-Champa', 3),
	(14, 380, 'जशपुर', 'Jashpur', 4),
	(15, 382, 'कबीरधाम', 'Kabeerdham', 2),
	(16, 759, 'खैरागढ़-छुईखदान-गंडई', 'Khairagarh-Chhuikhadan-Gandai', 2),
	(17, 643, 'कोंडागांव', 'Kondagaon', 5),
	(18, 383, 'कोरबा', 'Korba', 3),
	(19, 384, 'कोरिया', 'Korea', 4),
	(20, 385, 'महासमुंद', 'Mahasamund', 1),
	(21, 760, 'मनेन्द्रगढ़-चिरमिरी-भरतपुर(ऍम.सी.बी.)', 'Manendragarh-Chirmiri-Bharatpur(M C B)', 4),
	(22, 761, 'मोहला-मानपुर-अम्बागढ़ चौकी', 'Mohla-Manpur-Ambagarh Chouki', 2),
	(23, 647, 'मुंगेली', 'Mungeli', 3),
	(24, 637, 'नारायणपुर', 'Narayanpur', 5),
	(25, 386, 'रायगढ़', 'Raigarh', 3),
	(26, 387, 'रायपुर', 'Raipur', 1),
	(27, 388, 'राजनंदगांव', 'Rajnandgaon', 2),
	(28, 762, 'सक्ती', 'Sakti', 3),
	(29, 763, 'सारंगढ़-बिलाईगढ़', 'Sarangarh-Bilaigarh', 3),
	(30, 642, 'सुकमा', 'Sukma', 5),
	(31, 648, 'सूरजपुर', 'Surajpur', 4),
	(32, 389, 'सरगुजा', 'Surguja', 4),
	(33, 381, 'उत्तर बस्तर कांकेर', 'Uttar Bastar Kanker', 5);

-- Dumping structure for table revamp_common_admin.master_user_roles
DROP TABLE IF EXISTS `master_user_roles`;
CREATE TABLE IF NOT EXISTS `master_user_roles` (
  `user_role_id` int NOT NULL AUTO_INCREMENT,
  `user_role_name` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`user_role_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table revamp_common_admin.master_user_roles: ~1 rows (approximately)
INSERT INTO `master_user_roles` (`user_role_id`, `user_role_name`) VALUES
	(1, 'Admin');

-- Dumping structure for table revamp_common_admin.tbl_carouselslider
DROP TABLE IF EXISTS `tbl_carouselslider`;
CREATE TABLE IF NOT EXISTS `tbl_carouselslider` (
  `id` int NOT NULL AUTO_INCREMENT,
  `filepath` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description_e` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `description_h` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table revamp_common_admin.tbl_carouselslider: ~0 rows (approximately)

/* introduction (already bilingual; merge hindi.description into introductionhindi during data move) */
DROP TABLE IF EXISTS `tbl_introduction`;
CREATE TABLE `tbl_introduction` (
  `id` int(2) NOT NULL AUTO_INCREMENT,
  `heading_hindi` varchar(200) DEFAULT NULL,
  `heading_english` varchar(200) DEFAULT NULL,
  `introduction_hindi` varchar(10000) DEFAULT NULL,
  `introduction_english` varchar(5000) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping structure for table revamp_common_admin.tbl_image_gallery
DROP TABLE IF EXISTS `tbl_image_gallery`;
CREATE TABLE IF NOT EXISTS `tbl_image_gallery` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image_title` text COLLATE utf8mb4_general_ci NOT NULL,
  `original_file_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `uploaded_file_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_type` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_url` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_size` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT (now()),
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `is_active` (`is_active`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table revamp_common_admin.tbl_image_gallery: 0 rows
/*!40000 ALTER TABLE `tbl_image_gallery` DISABLE KEYS */;
/*!40000 ALTER TABLE `tbl_image_gallery` ENABLE KEYS */;

-- Dumping structure for table revamp_common_admin.tbl_users
DROP TABLE IF EXISTS `tbl_users`;
CREATE TABLE IF NOT EXISTS `tbl_users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_code` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remark` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `role_id` int DEFAULT NULL,
  `designation` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Officer designation ',
  `mobile` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `salt` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `district_id` int DEFAULT NULL,
  `is_password_change` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'N',
  `is_first_login` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'N',
  `first_login_datetime` datetime DEFAULT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_ip` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_datetime` datetime DEFAULT (now()),
  `updated_by` int DEFAULT NULL,
  `updated_datetime` datetime DEFAULT (now()) ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password_updated_at` datetime DEFAULT NULL,
  `password_valid_at` datetime DEFAULT NULL,
  `session_id` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`user_id`) USING BTREE,
  UNIQUE KEY `user_code` (`user_code`) USING BTREE,
  KEY `tbl_users_district_id_IDX` (`district_id`) USING BTREE,
  KEY `tbl_users_is_password_change_IDX` (`is_password_change`) USING BTREE,
  KEY `tbl_users_is_first_login_IDX` (`is_first_login`) USING BTREE,
  KEY `user_id` (`user_id`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table revamp_common_admin.tbl_users: ~1 rows (approximately)
INSERT INTO `tbl_users` (`user_id`, `user_code`, `remark`, `email`, `password`, `role_id`, `designation`, `mobile`, `salt`, `district_id`, `is_password_change`, `is_first_login`, `first_login_datetime`, `is_active`, `created_by`, `created_ip`, `created_datetime`, `updated_by`, `updated_datetime`, `updated_ip`, `password_updated_at`, `password_valid_at`, `session_id`) VALUES
	(1, 'Admin', 'Admin', 'cgadmin@gmail.com', 'cVQyWFhMUnZYY2ZKUUtQQmNHeHFIZz09OjqXSHa2AJSjquicNw7w87Gb', 1, 'Administrator', NULL, 'pvu8XM', NULL, 'Y', 'Y', '2025-09-19 11:41:04', 1, NULL, NULL, '2025-09-18 17:12:10', NULL, '2025-09-20 17:29:40', NULL, NULL, NULL, 'EoCghZIkqr8dKjQ38vSsyJK297ZxcDeuCGCRDkRC');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;



ALTER TABLE `tbl_image_gallery`
	ADD COLUMN `image_title_hi` TEXT NOT NULL AFTER `image_title`;


-- Dumping structure for table revamp_common_admin.tbl_rti_details
DROP TABLE IF EXISTS `tbl_rti_details`;
CREATE TABLE IF NOT EXISTS `tbl_rti_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `rti_type` enum('RD','RO') DEFAULT 'RD' COLLATE utf8mb4_general_ci NOT NULL COMMENT 'RD- RTI Details, RO - RTI Officer',
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title_hi` text DEFAULT NULL COLLATE utf8mb4_general_ci NOT NULL,
  `description_hindi` text DEFAULT NULL,
  `description_english` text DEFAULT NULL,
  `original_file_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `uploaded_file_name` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_type` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_url` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `file_size` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT (now()),
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `id` (`id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;


/* tbl_ticket_price (+ description_english, description_hindi) */
DROP TABLE IF EXISTS `tbl_ticket_price`;
CREATE TABLE `tbl_ticket_price` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `description` text CHARACTER SET utf8 DEFAULT NULL,
  `description_hindi` text DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT (now()),
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


/* youtube_videos_gallery */
DROP TABLE IF EXISTS `youtube_videos_gallery`;
CREATE TABLE `youtube_videos_gallery` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `video_name` varchar(255) DEFAULT NULL,
  `video_link` varchar(500) DEFAULT NULL,
  `status` bit(3) DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT (now()),
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* biodata_of_officer_curator */
DROP TABLE IF EXISTS `biodata_of_officer_curator`;
CREATE TABLE `biodata_of_officer_curator` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `image_name` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `image_path` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `file_name` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `file_path` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `fullname_english` varchar(500) CHARACTER SET utf8 DEFAULT NULL,
  `fullname_hindi` varchar(500) DEFAULT NULL,
  `designation` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `office` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `email` varchar(40) CHARACTER SET utf8 DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT (now()),
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* directors_message (already bilingual) */
DROP TABLE IF EXISTS `tbl_directors_message`;
CREATE TABLE `tbl_directors_message` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `heading_hindi` varchar(400) DEFAULT NULL,
  `heading_english` varchar(400) DEFAULT NULL,
  `message_hindi` TEXT DEFAULT NULL
  `message_english` text DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT (now()),
  `updated_by` int DEFAULT NULL,
  `updated_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* tbl_event_details */
DROP TABLE IF EXISTS tbl_event_details;
CREATE TABLE IF NOT EXISTS tbl_event_details (
  id int NOT NULL AUTO_INCREMENT,
  event_code varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  event_title_en varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  event_title_hi varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  event_description_en text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  event_description_hi text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  is_deleted tinyint(1) NOT NULL DEFAULT '0',
  fk_user_id int DEFAULT NULL,
  created_at datetime DEFAULT (now()),
  created_by int DEFAULT NULL,
  created_ip varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  updated_at datetime DEFAULT (now()) ON UPDATE CURRENT_TIMESTAMP,
  updated_by int DEFAULT NULL,
  updated_ip varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  deleted_at datetime DEFAULT NULL,
  deleted_by int DEFAULT NULL,
  PRIMARY KEY (id),
  KEY event_code (event_code),
  KEY fk_user_id (fk_user_id)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


/* tbl_file_uploads */
DROP TABLE IF EXISTS tbl_file_uploads;
CREATE TABLE IF NOT EXISTS tbl_file_uploads (
  id int NOT NULL AUTO_INCREMENT,
  module_type varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  fk_event_id int DEFAULT NULL,
  event_file_type varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  parent_table varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_name varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_path varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_size varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_type varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  created_at datetime DEFAULT (now()),
  created_by int DEFAULT NULL,
  created_ip varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  updated_at datetime DEFAULT (now()) ON UPDATE CURRENT_TIMESTAMP,
  updated_by int DEFAULT NULL,
  updated_ip varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  deleted_at datetime DEFAULT NULL,
  deleted_by int DEFAULT NULL,
  PRIMARY KEY (id),
  KEY fk_event_id (fk_event_id)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/* Notification */
DROP TABLE IF EXISTS tbl_notification;
CREATE TABLE IF NOT EXISTS tbl_notification (
  id int NOT NULL AUTO_INCREMENT,
  type int NOT NULL COMMENT 'master_notification_types.id',
  department_id int DEFAULT '0' COMMENT '0 for no department selected',
  title_en varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  title_hi varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  created_by int NOT NULL COMMENT 'user id',
  create_datetime datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_ip varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  is_deleted enum('Y','N') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'N',
  is_published enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'N',
  deleted_by int DEFAULT NULL,
  deleted_datetime datetime DEFAULT NULL,
  updated_by int DEFAULT NULL,
  updated_datetime datetime DEFAULT NULL,
  updated_ip varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


/* tbl_notification_details */
DROP TABLE IF EXISTS tbl_notification_details;
CREATE TABLE IF NOT EXISTS tbl_notification_details (
  id int NOT NULL AUTO_INCREMENT,
  notification_id int NOT NULL,
  heading_en varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  heading_hi varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  description_en text COLLATE utf8mb4_general_ci,
  description_hi text COLLATE utf8mb4_general_ci,
  upload_date datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  publish_date datetime DEFAULT NULL,
  is_published enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'N',
  url varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  files_and_docs varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_type varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  file_size int DEFAULT NULL,
  is_active enum('Y','N') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Y',
  approval_status enum('PENDING','APPROVED','REJECTED') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'PENDING',
  approved_rejected_by int DEFAULT NULL COMMENT 'user id',
  approved_rejected_datetime datetime DEFAULT NULL,
  created_by int NOT NULL,
  created_datetime datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_ip varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  updated_by int DEFAULT NULL,
  updated_datetime datetime DEFAULT NULL,
  updated_ip varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  is_deleted enum('Y','N') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'N',
  deleted_by int DEFAULT NULL,
  deleted_datetime datetime DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/* master_notification_types */
DROP TABLE IF EXISTS master_notification_types;
CREATE TABLE IF NOT EXISTS master_notification_types (
  id tinyint NOT NULL AUTO_INCREMENT,
  type_en varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  type_hi varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  is_active enum('Y','N') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table cip_maindb.master_notification_types: ~4 rows (approximately)
INSERT INTO master_notification_types (id, type_en, type_hi, is_active) VALUES
 (1, 'Notice', 'सूचना', 'Y'),
 (2, 'Tender', 'निविदा', 'Y'),
 (3, 'Recruitment', 'भर्ती', 'Y'),
 (4, 'Others', 'अन्य', 'Y');