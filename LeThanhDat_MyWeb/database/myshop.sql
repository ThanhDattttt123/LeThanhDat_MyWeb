-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: myshop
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
-- Tự tạo CSDL `myshop` nếu chưa có, Import trực tiếp từ trang chủ phpMyAdmin
--

CREATE DATABASE IF NOT EXISTS `myshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `myshop`;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Thương hiệu 1','thuong-hieu-1','Mô tả thương hiệu 1',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(2,'Thương hiệu 2','thuong-hieu-2','Mô tả thương hiệu 2',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(3,'Thương hiệu 3','thuong-hieu-3','Mô tả thương hiệu 3',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(4,'Thương hiệu 4','thuong-hieu-4','Mô tả thương hiệu 4',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(5,'Thương hiệu 5','thuong-hieu-5','Mô tả thương hiệu 5',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Danh mục 1','danh-muc-1','Mô tả danh mục 1',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(2,'Danh mục 2','danh-muc-2','Mô tả danh mục 2',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(3,'Danh mục 3','danh-muc-3','Mô tả danh mục 3',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(4,'Danh mục 4','danh-muc-4','Mô tả danh mục 4',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(5,'Danh mục 5','danh-muc-5','Mô tả danh mục 5',NULL,1,'2026-12-29 14:28:02','2026-12-29 14:28:02');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  KEY `fk_products_brand` (`brand_id`),
  CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,1,'SKU-01','Sản phẩm 01','san-pham-01',100000.00,NULL,10,NULL,'Mô tả sản phẩm 01',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(2,1,2,'SKU-02','Sản phẩm 02','san-pham-02',120000.00,99000.00,15,NULL,'Mô tả sản phẩm 02',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(3,1,3,'SKU-03','Sản phẩm 03','san-pham-03',150000.00,NULL,20,NULL,'Mô tả sản phẩm 03',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(4,1,4,'SKU-04','Sản phẩm 04','san-pham-04',180000.00,150000.00,12,NULL,'Mô tả sản phẩm 04',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(5,2,1,'SKU-05','Sản phẩm 05','san-pham-05',200000.00,NULL,8,NULL,'Mô tả sản phẩm 05',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(6,2,2,'SKU-06','Sản phẩm 06','san-pham-06',220000.00,NULL,14,NULL,'Mô tả sản phẩm 06',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(7,2,3,'SKU-07','Sản phẩm 07','san-pham-07',250000.00,210000.00,9,NULL,'Mô tả sản phẩm 07',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(8,2,5,'SKU-08','Sản phẩm 08','san-pham-08',280000.00,NULL,11,NULL,'Mô tả sản phẩm 08',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(9,3,1,'SKU-09','Sản phẩm 09','san-pham-09',300000.00,NULL,16,NULL,'Mô tả sản phẩm 09',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(10,3,2,'SKU-10','Sản phẩm 10','san-pham-010',320000.00,290000.00,7,NULL,'Mô tả sản phẩm 10',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(11,3,4,'SKU-11','Sản phẩm 11','san-pham-11',350000.00,NULL,13,NULL,'Mô tả sản phẩm 11',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(12,3,5,'SKU-12','Sản phẩm 12','san-pham-12',380000.00,NULL,18,NULL,'Mô tả sản phẩm 12',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(13,4,1,'SKU-13','Sản phẩm 13','san-pham-13',400000.00,360000.00,6,NULL,'Mô tả sản phẩm 13',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(14,4,2,'SKU-14','Sản phẩm 14','san-pham-14',420000.00,NULL,19,NULL,'Mô tả sản phẩm 14',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(15,4,3,'SKU-15','Sản phẩm 15','san-pham-15',450000.00,NULL,10,NULL,'Mô tả sản phẩm 15',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(16,4,5,'SKU-16','Sản phẩm 16','san-pham-16',480000.00,430000.00,5,NULL,'Mô tả sản phẩm 16',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(17,5,1,'SKU-17','Sản phẩm 17','san-pham-17',500000.00,NULL,22,NULL,'Mô tả sản phẩm 17',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(18,5,2,'SKU-18','Sản phẩm 18','san-pham-18',520000.00,NULL,14,NULL,'Mô tả sản phẩm 18',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(19,5,3,'SKU-19','Sản phẩm 19','san-pham-19',550000.00,490000.00,9,NULL,'Mô tả sản phẩm 19',0,1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(20,5,4,'SKU-20','Sản phẩm 20','san-pham-20',600000.00,NULL,12,NULL,'Mô tả sản phẩm 20',1,1,'2026-12-29 14:28:02','2026-12-29 14:28:02');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị viên','admin','admin@dento.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','0900000001','TP. Hồ Chí Minh',NULL,'admin',1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(2,'Nhân viên kho','staff','staff@dento.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','0900000002','TP. Hồ Chí Minh',NULL,'staff',1,'2026-12-29 14:28:02','2026-12-29 14:28:02'),(3,'Khách hàng mẫu','customer','customer@dento.local','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','0900000003','TP. Hồ Chí Minh',NULL,'customer',1,'2026-12-29 14:28:02','2026-12-29 14:28:02');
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

-- Dump completed on 2026-12-29 15:21:54
