
DROP TABLE IF EXISTS `class_groups`;

CREATE TABLE `class_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `min_score` decimal(5,2) NOT NULL DEFAULT '0.00',
  `max_score` decimal(5,2) NOT NULL DEFAULT '100.00',
  `capacity` int NOT NULL DEFAULT '0',
  `priority` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_name` (`name`),
  KEY `idx_is_active` (`is_active`)
) 

LOCK TABLES `class_groups` WRITE;

INSERT INTO `class_groups` VALUES (7,'Sains','Kelas Sains',50.00,100.00,100,1,1,'2025-08-15 01:01:17','2025-08-15 01:06:41');

UNLOCK TABLES;


DROP TABLE IF EXISTS `class_statistics`;

SET @saved_cs_client     = @@character_set_client;

SET character_set_client = @saved_cs_client;


DROP TABLE IF EXISTS `marks`;

CREATE TABLE `marks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `mark` decimal(5,2) NOT NULL,
  `grade` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Semester 1',
  `academic_year` varchar(9) COLLATE utf8mb4_unicode_ci DEFAULT '2024-2025',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_student_subject` (`student_id`,`subject_id`,`semester`,`academic_year`),
  KEY `idx_student_id` (`student_id`),
  KEY `idx_subject_id` (`subject_id`),
  KEY `idx_semester` (`semester`),
  KEY `idx_academic_year` (`academic_year`),
  CONSTRAINT `marks_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `marks_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `marks_chk_1` CHECK (((`mark` >= 0) and (`mark` <= 100)))
) 

LOCK TABLES `marks` WRITE;

INSERT INTO `marks` VALUES (1,1,1,85.50,'A','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(2,1,2,78.00,'B+','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(3,1,3,92.00,'A+','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(4,2,1,76.50,'B','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(5,2,2,88.00,'A','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(6,2,3,82.00,'A-','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(7,3,1,91.00,'A+','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(8,3,2,85.50,'A','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(9,3,3,79.00,'B+','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(10,4,1,83.00,'A-','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(11,4,2,90.00,'A+','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(12,4,3,87.50,'A','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(13,5,1,75.00,'B','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(14,5,2,82.00,'A-','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(15,5,3,88.00,'A','Semester 1','2024-2025',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31');

UNLOCK TABLES;

DROP TABLE IF EXISTS `student_class_groups`;

CREATE TABLE `student_class_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `class_group_id` int NOT NULL,
  `enrolled_date` date NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_student_class` (`student_id`,`class_group_id`),
  KEY `idx_student_id` (`student_id`),
  KEY `idx_class_group_id` (`class_group_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `student_class_groups_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `student_class_groups_ibfk_2` FOREIGN KEY (`class_group_id`) REFERENCES `class_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
)

LOCK TABLES `student_class_groups` WRITE;

INSERT INTO `student_class_groups` VALUES (16,4,7,'2025-08-15',1,'2025-08-15 01:09:42','2025-08-15 02:25:32'),(17,1,7,'2025-08-15',1,'2025-08-15 01:09:42','2025-08-15 02:25:32'),(18,3,7,'2025-08-15',1,'2025-08-15 01:09:42','2025-08-15 02:25:32'),(19,2,7,'2025-08-15',1,'2025-08-15 01:09:42','2025-08-15 02:25:32'),(20,5,7,'2025-08-15',1,'2025-08-15 01:09:42','2025-08-15 02:25:32');

UNLOCK TABLES;

DROP TABLE IF EXISTS `student_marks_summary`;

SET @saved_cs_client     = @@character_set_client;

SET character_set_client = @saved_cs_client;


DROP TABLE IF EXISTS `students`;

CREATE TABLE `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('Male','Female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `race` enum('Malay','Chinese','Indian','Others') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`),
  KEY `idx_gender` (`gender`),
  KEY `idx_race` (`race`)
) 
LOCK TABLES `students` WRITE;

INSERT INTO `students` VALUES (1,'Ahmad bin Abdullah','Male','Malay','ahmad@example.com','0123456789',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(2,'Siti binti Mohamed','Female','Malay','siti@example.com','0123456790',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(3,'Chen Wei Ming','Male','Chinese','chen@example.com','0123456791',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(4,'Li Mei Ling','Female','Chinese','li@example.com','0123456792',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(5,'Raj Kumar','Male','Indian','raj@example.com','0123456793',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(6,'Priya Devi','Female','Indian','priya@example.com','0123456794',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(7,'John Smith','Male','Others','john@example.com','0123456795',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(8,'Sarah Johnson','Female','Others','sarah@example.com','0123456796',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(9,'Mohammed Ali','Male','Malay','mohammed@example.com','0123456797',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(10,'Fatimah binti Hassan','Female','Malay','fatimah@example.com','0123456798',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(11,'Tan Ah Kow','Male','Chinese','tan@example.com','0123456799',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(12,'Wong Mei Lin','Female','Chinese','wong@example.com','0123456800',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(13,'Arun Singh','Male','Indian','arun@example.com','0123456801',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(14,'Kavita Patel','Female','Indian','kavita@example.com','0123456802',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(15,'David Wilson','Male','Others','david@example.com','0123456803',NULL,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(16,'Haw Yuan Xiang','Male','Chinese',NULL,NULL,NULL,'2025-08-14 03:32:38','2025-08-14 03:32:38');

UNLOCK TABLES;


DROP TABLE IF EXISTS `subjects`;

CREATE TABLE `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `credits` int DEFAULT '1',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_name` (`name`),
  KEY `idx_subject_code` (`subject_code`),
  KEY `idx_is_active` (`is_active`)
) 

LOCK TABLES `subjects` WRITE;

INSERT INTO `subjects` VALUES (1,'Mathematics','MATH101','Basic Mathematics Course',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(2,'English','ENG101','English Language Course',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(3,'Science','SCI101','General Science Course',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(4,'History','HIS101','World History Course',2,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(5,'Geography','GEO101','Geography Course',2,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(6,'Computer Science','CS101','Introduction to Computer Science',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(7,'Physics','PHY101','Basic Physics Course',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31'),(8,'Chemistry','CHEM101','Basic Chemistry Course',3,1,'2025-08-14 03:14:31','2025-08-14 03:14:31');

UNLOCK TABLES;


DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','teacher','student') COLLATE utf8mb4_unicode_ci DEFAULT 'teacher',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
)

LOCK TABLES `users` WRITE;

INSERT INTO `users` VALUES (1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','2025-08-14 03:14:31','2025-08-14 03:14:31'),(2,'haw','$2y$10$jQNQgKF96bObCGatqF8p1eh7gobl56xuZKNN04IZGt.95a8A0dOU.','admin','2025-08-14 03:14:47','2025-08-14 03:14:47');

UNLOCK TABLES;
