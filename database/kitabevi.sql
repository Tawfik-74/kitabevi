-- =============================================================
--  Kitabevi - Online Kitap Mağazası
--  Veritabanı dışa aktarımı (mysqldump, MariaDB 10.4 / XAMPP)
--
--  Site girişi : admin / 1234
--  MySQL kullanıcısı : admin / 1234 (dosyanın sonunda oluşturulur)
--
--  İçe aktarma: phpMyAdmin > İçe Aktar > bu dosya
--  veya: mysql -u root < kitabevi.sql
-- =============================================================

-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: kitabevi
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `kitabevi`
--

/*!40000 DROP DATABASE IF EXISTS `kitabevi`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `kitabevi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci */;

USE `kitabevi`;

--
-- Table structure for table `book_translations`
--

DROP TABLE IF EXISTS `book_translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `book_translations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `book_id` int(11) NOT NULL,
  `lang` char(2) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_book_lang` (`book_id`,`lang`),
  CONSTRAINT `book_translations_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_translations`
--

LOCK TABLES `book_translations` WRITE;
/*!40000 ALTER TABLE `book_translations` DISABLE KEYS */;
INSERT INTO `book_translations` (`id`, `book_id`, `lang`, `title`, `description`) VALUES (1,1,'tr','Kürk Mantolu Madonna','Raif Efendi ile Maria Puder\'in Berlin\'de geçen hüzünlü aşk hikâyesi.'),(2,1,'en','Madonna in a Fur Coat','The bittersweet love story of Raif Efendi and Maria Puder in 1920s Berlin.'),(3,2,'tr','Saatleri Ayarlama Enstitüsü','Doğu ile Batı arasında kalan bir toplumun ironik ve eğlenceli hikâyesi.'),(4,2,'en','The Time Regulation Institute','An ironic and funny story of a society caught between East and West.'),(5,3,'tr','İnce Memed','Çukurova\'da ağalara karşı başkaldıran İnce Memed\'in destansı hikâyesi.'),(6,3,'en','Memed, My Hawk','The epic story of Memed, who rebels against the landlords of Çukurova.'),(7,4,'tr','Çalıkuşu','Feride\'nin Anadolu\'da öğretmenlik yaptığı yıllar ve hayat mücadelesi.'),(8,4,'en','The Wren','Feride\'s years as a teacher in Anatolia and her struggle with life.'),(9,5,'tr','Kozmos','Evrenin, yıldızların ve insanlığın bilim yolculuğunun anlatıldığı klasik eser.'),(10,5,'en','Cosmos','A classic about the universe, the stars and humanity\'s journey of science.'),(11,6,'tr','Zamanın Kısa Tarihi','Büyük Patlama, kara delikler ve zamanın doğası üzerine popüler bilim kitabı.'),(12,6,'en','A Brief History of Time','A popular science book about the Big Bang, black holes and the nature of time.'),(13,7,'tr','Sapiens','İnsan türünün kısa bir tarihi: avcı-toplayıcılardan günümüze.'),(14,7,'en','Sapiens','A brief history of humankind, from hunter-gatherers to today.'),(15,8,'tr','Küçük Prens','Küçük bir gezegenden gelen prensin dostluk ve sevgi üzerine hikâyesi.'),(16,8,'en','The Little Prince','The story of a prince from a tiny planet, about friendship and love.'),(17,9,'tr','Pinokyo','Tahta kukla Pinokyo\'nun gerçek bir çocuk olma macerası.'),(18,9,'en','Pinocchio','The adventure of a wooden puppet who wants to become a real boy.'),(19,10,'tr','Charlie\'nin Çikolata Fabrikası','Charlie\'nin Willy Wonka\'nın gizemli fabrikasındaki eğlenceli macerası.'),(20,10,'en','Charlie and the Chocolate Factory','Charlie\'s fun adventure inside Willy Wonka\'s mysterious factory.'),(21,11,'tr','Nutuk','Kurtuluş Savaşı ve Cumhuriyet\'in kuruluşunun Atatürk tarafından anlatımı.'),(22,11,'en','The Great Speech (Nutuk)','Atatürk\'s own account of the War of Independence and the founding of the Republic.'),(23,12,'tr','İstanbul: Hatıralar ve Şehir','Yazarın çocukluğu üzerinden İstanbul\'un hüzünlü portresi.'),(24,12,'en','Istanbul: Memories and the City','A melancholic portrait of Istanbul through the author\'s childhood.');
/*!40000 ALTER TABLE `book_translations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `author` varchar(100) NOT NULL,
  `category` varchar(30) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `old_price` decimal(8,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `publish_date` date NOT NULL,
  `cover` varchar(255) NOT NULL,
  `author_link` varchar(255) NOT NULL,
  `publisher` varchar(100) NOT NULL,
  `publisher_address` varchar(255) NOT NULL,
  `publisher_phone` varchar(20) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` (`id`, `author`, `category`, `price`, `old_price`, `stock`, `publish_date`, `cover`, `author_link`, `publisher`, `publisher_address`, `publisher_phone`, `created_at`) VALUES (1,'Sabahattin Ali','novel',120.00,150.00,25,'2023-03-15','assets/images/books/book-1.jpg','https://en.wikipedia.org/wiki/Sabahattin_Ali','Mavi Kalem Yayınevi','Bağdat Cad. No:12, Kadıköy / İstanbul','0216 555 10 10','2026-12-21 06:31:50'),(2,'Ahmet Hamdi Tanpınar','novel',165.00,NULL,12,'2022-09-01','assets/images/books/book-2.jpg','https://en.wikipedia.org/wiki/Ahmet_Hamdi_Tanp%C4%B1nar','Galata Sayfa Yayınları','İstiklal Cad. No:45, Beyoğlu / İstanbul','0212 555 20 20','2026-12-21 06:31:50'),(3,'Yaşar Kemal','novel',210.00,240.00,8,'2021-11-20','assets/images/books/book-3.jpg','https://en.wikipedia.org/wiki/Ya%C5%9Far_Kemal','Lale Kitap','Atatürk Bulvarı No:88, Çankaya / Ankara','0312 555 30 30','2026-12-21 06:31:50'),(4,'Reşat Nuri Güntekin','novel',135.00,NULL,18,'2023-01-10','assets/images/books/book-4.jpg','https://en.wikipedia.org/wiki/Re%C5%9Fat_Nuri_G%C3%BCntekin','Mavi Kalem Yayınevi','Bağdat Cad. No:12, Kadıköy / İstanbul','0216 555 10 10','2026-12-21 06:31:50'),(5,'Carl Sagan','science',250.00,290.00,10,'2022-05-05','assets/images/books/book-5.jpg','https://en.wikipedia.org/wiki/Carl_Sagan','Kuzey Yıldızı Yayınları','Alsancak Mah. No:7, Konak / İzmir','0232 555 40 40','2026-12-21 06:31:50'),(6,'Stephen Hawking','science',185.00,NULL,14,'2021-08-18','assets/images/books/book-6.jpg','https://en.wikipedia.org/wiki/Stephen_Hawking','Kuzey Yıldızı Yayınları','Alsancak Mah. No:7, Konak / İzmir','0232 555 40 40','2026-12-21 06:31:50'),(7,'Yuval Noah Harari','science',275.00,320.00,20,'2023-06-30','assets/images/books/book-7.jpg','https://en.wikipedia.org/wiki/Yuval_Noah_Harari','Galata Sayfa Yayınları','İstiklal Cad. No:45, Beyoğlu / İstanbul','0212 555 20 20','2026-12-21 06:31:50'),(8,'Antoine de Saint-Exupéry','children',75.00,95.00,40,'2023-04-23','assets/images/books/book-8.jpg','https://en.wikipedia.org/wiki/Antoine_de_Saint-Exup%C3%A9ry','Lale Kitap','Atatürk Bulvarı No:88, Çankaya / Ankara','0312 555 30 30','2026-12-21 06:31:50'),(9,'Carlo Collodi','children',65.00,NULL,30,'2022-02-14','assets/images/books/book-9.jpg','https://en.wikipedia.org/wiki/Carlo_Collodi','Mavi Kalem Yayınevi','Bağdat Cad. No:12, Kadıköy / İstanbul','0216 555 10 10','2026-12-21 06:31:50'),(10,'Roald Dahl','children',90.00,110.00,22,'2023-09-12','assets/images/books/book-10.jpg','https://en.wikipedia.org/wiki/Roald_Dahl','Lale Kitap','Atatürk Bulvarı No:88, Çankaya / Ankara','0312 555 30 30','2026-12-21 06:31:50'),(11,'Mustafa Kemal Atatürk','history',195.00,NULL,16,'2023-10-29','assets/images/books/book-11.jpg','https://en.wikipedia.org/wiki/Mustafa_Kemal_Atat%C3%BCrk','Galata Sayfa Yayınları','İstiklal Cad. No:45, Beyoğlu / İstanbul','0212 555 20 20','2026-12-21 06:31:50'),(12,'Orhan Pamuk','history',220.00,260.00,9,'2022-12-01','assets/images/books/book-12.jpg','https://en.wikipedia.org/wiki/Orhan_Pamuk','Kuzey Yıldızı Yayınları','Alsancak Mah. No:7, Konak / İzmir','0232 555 40 40','2026-12-21 06:31:50');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(30) NOT NULL,
  `contact_method` varchar(10) NOT NULL,
  `newsletter` tinyint(1) NOT NULL DEFAULT 0,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'member',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `role`, `created_at`) VALUES (1,'admin','$2y$10$f5tbnpFdBrKRsb31Fx9DyerFBajafGGMQc9RiaeJtltBGZLTmgseS','Site Admin','admin@kitabevi.test','admin','2026-12-21 06:31:50');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'kitabevi'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed

-- -------------------------------------------------------------
--  MySQL kullanıcısı: admin / 1234 (yalnızca kitabevi veritabanı)
-- -------------------------------------------------------------
CREATE USER IF NOT EXISTS 'admin'@'localhost' IDENTIFIED BY '1234';
CREATE USER IF NOT EXISTS 'admin'@'127.0.0.1' IDENTIFIED BY '1234';
GRANT ALL PRIVILEGES ON kitabevi.* TO 'admin'@'localhost';
GRANT ALL PRIVILEGES ON kitabevi.* TO 'admin'@'127.0.0.1';
FLUSH PRIVILEGES;
