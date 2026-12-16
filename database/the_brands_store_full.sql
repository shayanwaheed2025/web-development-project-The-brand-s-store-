-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: the_brands_store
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
-- Current Database: `the_brands_store`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `the_brands_store` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `the_brands_store`;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','manager') NOT NULL DEFAULT 'super_admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'Atelier Director','admin@thebrandsstore.com','$2y$10$Nkb4L9eNTrDWlBmYJ/1RvuBUfpkPWRhjz7xqZcaXemfRRXv04eao2','super_admin',1,'2026-12-16 17:53:05','2026-12-16 17:35:49','2026-12-16 17:53:05');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `session_id` varchar(128) NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `variant_id` int(11) unsigned NOT NULL,
  `quantity` int(11) unsigned NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_variant_id_foreign` (`variant_id`),
  KEY `session_id` (`session_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `cart_items_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) unsigned DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Men\'s Clothing','mens-clothing','Tailored menswear crafted from natural wool, linen, and heavyweight cotton.',NULL,1,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(2,NULL,'Women\'s Clothing','womens-clothing','Refined womenswear silhouettes balancing structure and fluid drape.',NULL,2,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(3,NULL,'T-Shirts','t-shirts','Supima and organic heavyweight jersey essentials.',NULL,3,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(4,NULL,'Shirts','shirts','Crisp linen, poplin, and silk button-down shirting.',NULL,4,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(5,NULL,'Jeans','jeans','Selvedge and vintage-wash architectural denim.',NULL,5,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(6,NULL,'Trousers','trousers','Pleated tailored wool and Italian cotton-twill trousers.',NULL,6,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(7,NULL,'Hoodies','hoodies','Structured loop-back French terry sweatshirts and hoodies.',NULL,7,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(8,NULL,'Jackets','jackets','Double-breasted overcoats, boucle jackets, and seasonal outerwear.',NULL,8,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(9,NULL,'Accessories','accessories','Full-grain Italian leather goods and finishing accents.',NULL,9,1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaint_responses`
--

DROP TABLE IF EXISTS `complaint_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaint_responses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) unsigned NOT NULL,
  `admin_id` int(11) unsigned DEFAULT NULL,
  `sender_type` enum('admin','customer') NOT NULL DEFAULT 'admin',
  `message` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_responses_admin_id_foreign` (`admin_id`),
  KEY `complaint_id` (`complaint_id`),
  CONSTRAINT `complaint_responses_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaint_responses_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaint_responses`
--

LOCK TABLES `complaint_responses` WRITE;
/*!40000 ALTER TABLE `complaint_responses` DISABLE KEYS */;
INSERT INTO `complaint_responses` VALUES (1,1,1,'admin','Hello Daniel, we have reserved size M in Natural Ivory for you and sent a prepaid return exchange label to your email.','2026-12-14 17:35:50');
/*!40000 ALTER TABLE `complaint_responses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_number` varchar(40) NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `order_number` varchar(40) DEFAULT NULL,
  `category` varchar(80) NOT NULL,
  `contact_name` varchar(120) NOT NULL,
  `contact_email` varchar(191) NOT NULL,
  `contact_phone` varchar(30) NOT NULL,
  `description` text NOT NULL,
  `status` enum('Open','In Progress','Resolved','Closed') NOT NULL DEFAULT 'Open',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_number` (`ticket_number`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  CONSTRAINT `complaints_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'CMP-2026-1001',2,'TBS-20261206-0105','Sizing/Fit','Daniel Mercer','daniel.mercer@example.com','+1 646 555 0182','I would like to exchange my Linen Shirt size L for size M if available.','In Progress','2026-12-13 17:35:50','2026-12-14 17:35:50');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `subject` varchar(180) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(60) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'SUMMER20','20% off orders over $75 during Summer Clearance','percentage',20.00,75.00,100.00,500,12,'2026-12-01 17:35:50','2027-03-16 17:35:50',1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(2,'WELCOME15','$15 welcome credit on orders $100+','fixed',15.00,100.00,NULL,1000,5,'2026-10-17 17:35:50','2027-12-16 17:35:50',1,'2026-12-16 17:35:49','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_addresses`
--

DROP TABLE IF EXISTS `customer_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_addresses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `label` varchar(60) NOT NULL DEFAULT 'Home',
  `recipient_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(30) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `customer_addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_addresses`
--

LOCK TABLES `customer_addresses` WRITE;
/*!40000 ALTER TABLE `customer_addresses` DISABLE KEYS */;
INSERT INTO `customer_addresses` VALUES (1,1,'Home','Claire Bennett','+1 212 555 0148','78 Crosby Street, Apt 4B','New York','10012',1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(2,2,'Studio','Daniel Mercer','+1 646 555 0182','215 Wythe Avenue, Suite 2','Brooklyn','11249',1,'2026-12-16 17:35:49','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `customer_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Claire Bennett','claire.bennett@example.com','+1 212 555 0148','$2y$10$IL4kK3Rkl/6TopxmjTaHNe8PQDjZvGFlEXV.OEv/1VhVDN1OYHK6C',1,'2026-09-12 17:35:50','2026-12-16 17:35:49'),(2,'Daniel Mercer','daniel.mercer@example.com','+1 646 555 0182','$2y$10$uvQk//psCHu6GtDGqC.N0OWdutLw0wL/WA7G2gi7JFuI9fjEHxyAO',1,'2026-11-01 17:35:50','2026-12-16 17:35:49'),(3,'Sophia Laurent','sophia.laurent@example.com','+1 310 555 0199','$2y$10$FrjGFrVJJJ3CHQKtVGhrn.oHqtZkG4U9oGTDeUl2dhUbA4edWb.O6',1,'2026-12-02 17:35:50','2026-12-16 17:35:49'),(4,'E2E Test Shopper','e2e_tester_1797443542@example.com','+1 555 010 9999','$2y$10$sOcgcAVQGQt838UZ4GwpF.zW4GZqZbU9ks9CI7HHl3XLxoeEX8CRS',1,'2026-12-16 17:52:23','2026-12-16 17:52:23');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-01-01-000001','App\\Database\\Migrations\\CreateUsersAndAddressesTables','default','App',1797442473,1),(2,'2026-01-01-000002','App\\Database\\Migrations\\CreateCatalogTables','default','App',1797442473,1),(3,'2026-01-01-000003','App\\Database\\Migrations\\CreatePromotionsAndCouponsTables','default','App',1797442473,1),(4,'2026-01-01-000004','App\\Database\\Migrations\\CreateOrdersAndCartTables','default','App',1797442473,1),(5,'2026-01-01-000005','App\\Database\\Migrations\\CreateEngagementAndSupportTables','default','App',1797442474,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) NOT NULL,
  `status` enum('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  `subscribed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES (1,'claire.bennett@example.com','subscribed','2026-12-16 17:35:49'),(2,'editorial@fashionpress.example','subscribed','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned DEFAULT NULL,
  `variant_id` int(11) unsigned DEFAULT NULL,
  `product_name` varchar(180) NOT NULL,
  `size` varchar(20) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `quantity` int(11) unsigned NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_variant_id_foreign` (`variant_id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,1,'Obsidian Cashmere-Wool Overcoat','S','Obsidian Black',1,340.00,0.00,340.00,'2026-08-18 17:35:50'),(2,1,2,5,'Champagne Mulberry Silk Blouse','XS','Champagne Ivory',1,129.00,0.00,129.00,'2026-08-18 17:35:50'),(3,2,4,13,'Atelier Japanese Selvedge Jeans','30','Deep Indigo',1,185.00,0.00,185.00,'2026-10-02 17:35:50'),(4,2,3,9,'Mercer 280gsm Heavyweight Tee','S','Slate Charcoal',2,34.00,0.00,68.00,'2026-10-02 17:35:50'),(5,3,6,21,'Pleated Camel Tailored Trousers','XS','Warm Camel',1,175.00,0.00,175.00,'2026-11-08 17:35:50'),(6,3,8,29,'Cropped Ivory Boucle Jacket','XS','Ivory Cream',1,245.00,0.00,245.00,'2026-11-08 17:35:50'),(7,4,12,45,'Atelier Full-Grain Leather Tote','One Size','Cognac Tan',1,210.00,0.00,210.00,'2026-11-27 17:35:50'),(8,4,9,33,'Espresso Ribbed Supima Tee','XS','Espresso',2,29.00,0.00,58.00,'2026-11-27 17:35:50'),(9,5,11,41,'Italian Twill Stone Chinos','30','Olive Stone',1,98.00,0.00,98.00,'2026-12-06 17:35:50'),(10,5,5,17,'Ivory Riviera Linen Shirt','S','Natural Ivory',2,60.00,0.00,120.00,'2026-12-06 17:35:50'),(11,6,7,25,'Structured Oatmeal French Terry Hoodie','S','Heather Oatmeal',2,95.00,0.00,190.00,'2026-12-12 17:35:50'),(12,7,10,37,'High-Rise Vintage Wide Jeans','26','Vintage Blue',1,160.00,0.00,160.00,'2026-12-14 17:35:50'),(13,7,2,5,'Champagne Mulberry Silk Blouse','XS','Champagne Ivory',1,129.00,0.00,129.00,'2026-12-14 17:35:50'),(14,8,1,1,'Obsidian Cashmere-Wool Overcoat','S','Obsidian Black',1,340.00,0.00,340.00,'2026-12-15 17:35:50');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(40) NOT NULL,
  `idempotency_key` varchar(100) NOT NULL,
  `customer_id` int(11) unsigned DEFAULT NULL,
  `coupon_id` int(11) unsigned DEFAULT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_email` varchar(191) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(30) NOT NULL,
  `payment_method` enum('cod','online') NOT NULL DEFAULT 'cod',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `order_status` enum('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `subtotal` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  UNIQUE KEY `idempotency_key` (`idempotency_key`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `customer_id` (`customer_id`),
  KEY `order_status` (`order_status`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'TBS-20260818-0101','seed-101-5158487aca4ca825724960610e1b1802',1,NULL,'Claire Bennett','claire.bennett@example.com','+1 212 555 0148','78 Crosby Street, Suite 4B','New York','10012','cod','paid','Delivered',469.00,0.00,0.00,469.00,NULL,'2026-08-18 17:35:50','2026-08-18 17:35:50'),(2,'TBS-20261002-0102','seed-102-0268f334d9af7e644522eee77804875a',2,NULL,'Daniel Mercer','daniel.mercer@example.com','+1 646 555 0182','78 Crosby Street, Suite 4B','New York','10012','cod','paid','Delivered',253.00,0.00,0.00,253.00,NULL,'2026-10-02 17:35:50','2026-10-02 17:35:50'),(3,'TBS-20261108-0103','seed-103-e2442e4b8cf6bcec0ab5693f9602bc75',1,NULL,'Claire Bennett','claire.bennett@example.com','+1 212 555 0148','78 Crosby Street, Suite 4B','New York','10012','cod','paid','Delivered',420.00,0.00,0.00,420.00,NULL,'2026-11-08 17:35:50','2026-11-08 17:35:50'),(4,'TBS-20261127-0104','seed-104-cfdff5eb3366932c908cd161bb731beb',3,NULL,'Sophia Laurent','sophia.laurent@example.com','+1 310 555 0199','78 Crosby Street, Suite 4B','New York','10012','cod','paid','Delivered',268.00,0.00,0.00,268.00,NULL,'2026-11-27 17:35:50','2026-11-27 17:35:50'),(5,'TBS-20261206-0105','seed-105-ac4eb55f47fd3abe3fb315e766b39122',2,NULL,'Daniel Mercer','daniel.mercer@example.com','+1 646 555 0182','78 Crosby Street, Suite 4B','New York','10012','cod','unpaid','Shipped',218.00,0.00,0.00,218.00,NULL,'2026-12-06 17:35:50','2026-12-06 17:35:50'),(6,'TBS-20261212-0106','seed-106-c8095ae3f459187097bfb2a4310221e8',1,NULL,'Claire Bennett','claire.bennett@example.com','+1 212 555 0148','78 Crosby Street, Suite 4B','New York','10012','cod','unpaid','Processing',190.00,0.00,0.00,190.00,NULL,'2026-12-12 17:35:50','2026-12-12 17:35:50'),(7,'TBS-20261214-0107','seed-107-f6f0ef8f044e4d6f48b5853af7a43a53',3,NULL,'Sophia Laurent','sophia.laurent@example.com','+1 310 555 0199','78 Crosby Street, Suite 4B','New York','10012','cod','unpaid','Confirmed',289.00,0.00,0.00,289.00,NULL,'2026-12-14 17:35:50','2026-12-14 17:35:50'),(8,'TBS-20261215-0108','seed-108-547f2c67330ca08503cca13b8fad6e9a',2,NULL,'Daniel Mercer','daniel.mercer@example.com','+1 646 555 0182','78 Crosby Street, Suite 4B','New York','10012','cod','unpaid','Pending',340.00,0.00,0.00,340.00,NULL,'2026-12-15 17:35:50','2026-12-15 17:35:50');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `gateway` varchar(40) NOT NULL DEFAULT 'cod',
  `transaction_ref` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `payload_json` text DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'cod','COD-TBS-20260818-0101',469.00,'completed',NULL,'2026-08-18 17:35:50','2026-08-18 17:35:50','2026-08-18 17:35:50'),(2,2,'cod','COD-TBS-20261002-0102',253.00,'completed',NULL,'2026-10-02 17:35:50','2026-10-02 17:35:50','2026-10-02 17:35:50'),(3,3,'cod','COD-TBS-20261108-0103',420.00,'completed',NULL,'2026-11-08 17:35:50','2026-11-08 17:35:50','2026-11-08 17:35:50'),(4,4,'cod','COD-TBS-20261127-0104',268.00,'completed',NULL,'2026-11-27 17:35:50','2026-11-27 17:35:50','2026-11-27 17:35:50'),(5,5,'cod','COD-TBS-20261206-0105',218.00,'pending',NULL,NULL,'2026-12-06 17:35:50','2026-12-06 17:35:50'),(6,6,'cod','COD-TBS-20261212-0106',190.00,'pending',NULL,NULL,'2026-12-12 17:35:50','2026-12-12 17:35:50'),(7,7,'cod','COD-TBS-20261214-0107',289.00,'pending',NULL,NULL,'2026-12-14 17:35:50','2026-12-14 17:35:50'),(8,8,'cod','COD-TBS-20261215-0108',340.00,'pending',NULL,NULL,'2026-12-15 17:35:50','2026-12-15 17:35:50');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(180) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'uploads/products/obsidian-overcoat.jpg','Obsidian Cashmere-Wool Overcoat',1,1,'2026-12-16 17:35:49'),(2,2,'uploads/products/silk-blouse.jpg','Champagne Mulberry Silk Blouse',1,1,'2026-12-16 17:35:49'),(3,3,'uploads/products/heavyweight-tee.jpg','Mercer 280gsm Heavyweight Tee',1,1,'2026-12-16 17:35:49'),(4,4,'uploads/products/selvedge-jeans.jpg','Atelier Japanese Selvedge Jeans',1,1,'2026-12-16 17:35:49'),(5,5,'uploads/products/linen-shirt.jpg','Ivory Riviera Linen Shirt',1,1,'2026-12-16 17:35:49'),(6,6,'uploads/products/pleated-trousers.svg','Pleated Camel Tailored Trousers',1,1,'2026-12-16 17:35:49'),(7,7,'uploads/products/cotton-hoodie.jpg','Structured Oatmeal French Terry Hoodie',1,1,'2026-12-16 17:35:49'),(8,8,'uploads/products/boucle-jacket.jpg','Cropped Ivory Boucle Jacket',1,1,'2026-12-16 17:35:49'),(9,9,'uploads/products/women-supima-tee.jpg','Espresso Ribbed Supima Tee',1,1,'2026-12-16 17:35:49'),(10,10,'uploads/products/wide-leg-jeans.jpg','High-Rise Vintage Wide Jeans',1,1,'2026-12-16 17:35:49'),(11,11,'uploads/products/chino-trousers.jpg','Italian Twill Stone Chinos',1,1,'2026-12-16 17:35:49'),(12,12,'uploads/products/leather-tote.jpg','Atelier Full-Grain Leather Tote',1,1,'2026-12-16 17:35:49');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variants` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `size` varchar(20) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `color_hex` varchar(7) NOT NULL DEFAULT '#141416',
  `sku` varchar(100) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 5,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `product_id_size_color_name` (`product_id`,`size`,`color_name`),
  KEY `size` (`size`),
  KEY `stock_qty` (`stock_qty`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'S','Obsidian Black','#141416','TBS-OW-001-S-1',12,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(2,1,'M','Obsidian Black','#141416','TBS-OW-001-M-2',18,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(3,1,'L','Obsidian Black','#141416','TBS-OW-001-L-3',10,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(4,1,'XL','Charcoal','#3A3A40','TBS-OW-001-XL-4',4,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(5,2,'XS','Champagne Ivory','#F3EDE2','TBS-WS-002-XS-1',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(6,2,'S','Champagne Ivory','#F3EDE2','TBS-WS-002-S-2',20,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(7,2,'M','Champagne Ivory','#F3EDE2','TBS-WS-002-M-3',16,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(8,2,'L','Warm Sand','#D6C5AE','TBS-WS-002-L-4',8,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(9,3,'S','Slate Charcoal','#3B3D42','TBS-MT-003-S-1',25,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(10,3,'M','Slate Charcoal','#3B3D42','TBS-MT-003-M-2',30,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(11,3,'L','Slate Charcoal','#3B3D42','TBS-MT-003-L-3',22,5,1,'2026-12-16 17:35:49','2026-12-16 17:53:06'),(12,3,'M','Optic Ivory','#F6F4EF','TBS-MT-003-M-4',19,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(13,4,'30','Deep Indigo','#1F2A44','TBS-MJ-004-30-1',15,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(14,4,'32','Deep Indigo','#1F2A44','TBS-MJ-004-32-2',20,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(15,4,'34','Deep Indigo','#1F2A44','TBS-MJ-004-34-3',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(16,4,'36','Deep Indigo','#1F2A44','TBS-MJ-004-36-4',3,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(17,5,'S','Natural Ivory','#F5F1E8','TBS-MS-005-S-1',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(18,5,'M','Natural Ivory','#F5F1E8','TBS-MS-005-M-2',24,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(19,5,'L','Natural Ivory','#F5F1E8','TBS-MS-005-L-3',18,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(20,5,'XL','Warm Stone','#C9BFA9','TBS-MS-005-XL-4',11,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(21,6,'XS','Warm Camel','#B89773','TBS-WT-006-XS-1',10,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(22,6,'S','Warm Camel','#B89773','TBS-WT-006-S-2',16,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(23,6,'M','Warm Camel','#B89773','TBS-WT-006-M-3',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(24,6,'L','Obsidian','#141416','TBS-WT-006-L-4',9,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(25,7,'S','Heather Oatmeal','#D8CFC2','TBS-UH-007-S-1',17,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(26,7,'M','Heather Oatmeal','#D8CFC2','TBS-UH-007-M-2',22,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(27,7,'L','Heather Oatmeal','#D8CFC2','TBS-UH-007-L-3',19,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(28,7,'XL','Obsidian Black','#141416','TBS-UH-007-XL-4',12,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(29,8,'XS','Ivory Cream','#F4EFE6','TBS-WJ-008-XS-1',8,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(30,8,'S','Ivory Cream','#F4EFE6','TBS-WJ-008-S-2',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(31,8,'M','Ivory Cream','#F4EFE6','TBS-WJ-008-M-3',11,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(32,8,'L','Ivory Cream','#F4EFE6','TBS-WJ-008-L-4',4,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(33,9,'XS','Espresso','#43302A','TBS-WT-009-XS-1',20,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(34,9,'S','Espresso','#43302A','TBS-WT-009-S-2',24,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(35,9,'M','Espresso','#43302A','TBS-WT-009-M-3',18,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(36,9,'L','Ivory','#F6F4EF','TBS-WT-009-L-4',15,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(37,10,'26','Vintage Blue','#7C98B3','TBS-WJ-010-26-1',14,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(38,10,'28','Vintage Blue','#7C98B3','TBS-WJ-010-28-2',19,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(39,10,'30','Vintage Blue','#7C98B3','TBS-WJ-010-30-3',16,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(40,10,'32','Vintage Blue','#7C98B3','TBS-WJ-010-32-4',10,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(41,11,'30','Olive Stone','#7A7967','TBS-MT-011-30-1',15,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(42,11,'32','Olive Stone','#7A7967','TBS-MT-011-32-2',21,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(43,11,'34','Olive Stone','#7A7967','TBS-MT-011-34-3',17,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(44,11,'36','Obsidian','#141416','TBS-MT-011-36-4',12,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(45,12,'One Size','Cognac Tan','#8B5A3C','TBS-AC-012-ONESIZE-1',11,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(46,12,'One Size','Obsidian Black','#141416','TBS-AC-012-ONESIZE-2',9,5,1,'2026-12-16 17:35:49','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) unsigned NOT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `sku_prefix` varchar(50) NOT NULL,
  `gender_segment` enum('men','women','unisex') NOT NULL DEFAULT 'unisex',
  `short_desc` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_new_arrival` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sales_count` int(11) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `is_active_is_featured` (`is_active`,`is_featured`),
  KEY `is_active_sales_count` (`is_active`,`sales_count`),
  KEY `gender_segment` (`gender_segment`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,8,'Obsidian Cashmere-Wool Overcoat','obsidian-cashmere-wool-overcoat','TBS-OW-001','men','Double-breasted Italian virgin wool and cashmere overcoat with peak lapels.','Cut in a sharp architectural silhouette from a heavyweight 620gsm Italian virgin wool-cashmere blend, the Obsidian Overcoat delivers effortless warmth and structure. Finished with horn buttons, cupro lining, and interior welt pockets.',340.00,NULL,1,1,1,42,'2026-11-16 17:35:50','2026-12-16 17:35:49'),(2,4,'Champagne Mulberry Silk Blouse','champagne-mulberry-silk-blouse','TBS-WS-002','women','Fluid 19-momme mulberry silk button-down with concealed placket.','Woven from pure 19-momme mulberry silk with a gentle matte luster, this blouse drapes cleanly from shoulder to cuff. Designed with mother-of-pearl buttons and a softly curved hem for effortless tucking.',165.00,129.00,1,1,1,58,'2026-11-18 17:35:50','2026-12-16 17:35:49'),(3,3,'Mercer 280gsm Heavyweight Tee','mercer-heavyweight-tee','TBS-MT-003','men','Combed organic cotton jersey with dense ribbed collar.','Engineered from 280gsm combed organic cotton, the Mercer Tee holds a crisp boxy drape wash after wash. Ideal for standalone summer wear or refined layering.',58.00,34.00,1,0,1,93,'2026-11-20 17:35:50','2026-12-16 17:53:06'),(4,5,'Atelier Japanese Selvedge Jeans','atelier-japanese-selvedge-jeans','TBS-MJ-004','men','13.5oz raw indigo selvedge denim in a tailored straight cut.','Loomed on vintage shuttle looms in Okayama, our signature 13.5oz selvedge denim molds to the wearer over time while maintaining clean tailored lines.',185.00,NULL,1,0,1,74,'2026-11-22 17:35:50','2026-12-16 17:35:49'),(5,4,'Ivory Riviera Linen Shirt','ivory-riviera-linen-shirt','TBS-MS-005','men','Breathable Normandy flax linen tailored for warm-weather ease.','Spun from sustainably harvested Normandy flax and garment-washed for immediate softness, this linen shirt transitions effortlessly from daytime tailoring to evening dining.',120.00,60.00,0,0,1,63,'2026-11-24 17:35:50','2026-12-16 17:35:49'),(6,6,'Pleated Camel Tailored Trousers','pleated-camel-tailored-trousers','TBS-WT-006','women','High-waisted double-pleat wide trousers in fluid wool-crepe.','Designed with deep front pleats and an elongated wide leg, these high-waisted trousers flatter the silhouette while offering all-day movement.',175.00,NULL,1,1,1,51,'2026-11-26 17:35:50','2026-12-16 17:35:49'),(7,7,'Structured Oatmeal French Terry Hoodie','structured-oatmeal-hoodie','TBS-UH-007','unisex','480gsm brushed loopback fleece with double-lined architectural hood.','Crafted from 480gsm organic French terry, this elevated unisex hoodie eliminates drawstring clutter in favor of clean paneling and a structured double-layered hood.',135.00,95.00,1,1,1,88,'2026-11-28 17:35:50','2026-12-16 17:35:49'),(8,8,'Cropped Ivory Boucle Jacket','cropped-ivory-boucle-jacket','TBS-WJ-008','women','Textured cotton-wool boucle jacket with brushed champagne hardware.','Tailored in textured ivory boucle tweed with bespoke brushed gold buttons and crisp patch pockets. Pairs effortlessly with denim or tailored trousers.',245.00,NULL,1,1,1,37,'2026-11-30 17:35:50','2026-12-16 17:35:49'),(9,3,'Espresso Ribbed Supima Tee','espresso-ribbed-supima-tee','TBS-WT-009','women','Fine-gauge micro-ribbed Supima cotton jersey in a sculpted fit.','Knit from extra-long-staple Supima cotton with subtle elastane recovery, this sculpted everyday tee keeps its clean neckline and soft sheen.',52.00,29.00,0,0,1,69,'2026-12-02 17:35:50','2026-12-16 17:35:49'),(10,5,'High-Rise Vintage Wide Jeans','high-rise-vintage-wide-jeans','TBS-WJ-010','women','12oz organic rigid denim with an effortless vintage wash.','Cut high on the waist with an elongated wide leg and low-impact mineral wash for soft drape and vintage character.',160.00,NULL,0,1,1,45,'2026-12-04 17:35:50','2026-12-16 17:35:49'),(11,6,'Italian Twill Stone Chinos','italian-twill-stone-chinos','TBS-MT-011','men','Slim-straight tailored chinos in brushed cotton-gabardine.','Tailored with hidden interior waist construction and clean side-entry pockets from fine Italian cotton twill.',140.00,98.00,0,0,1,79,'2026-12-06 17:35:50','2026-12-16 17:35:49'),(12,9,'Atelier Full-Grain Leather Tote','atelier-full-grain-leather-tote','TBS-AC-012','unisex','Vegetable-tanned Italian calfskin tote with padded 16\" sleeve.','Hand-finished in Florence from full-grain vegetable-tanned leather with reinforced rolled handles, brushed brass feet, and an interior zip compartment.',295.00,210.00,1,1,1,54,'2026-12-08 17:35:50','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promotions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `badge_text` varchar(80) DEFAULT NULL,
  `cta_text` varchar(60) NOT NULL DEFAULT 'Shop Now',
  `cta_url` varchar(255) NOT NULL DEFAULT '/shop?sale=1',
  `banner_image` varchar(255) DEFAULT NULL,
  `placement` enum('hero','clearance_sale','mid_page') NOT NULL DEFAULT 'clearance_sale',
  `discount_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `placement_is_active` (`placement`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'Architectural Tailoring. Effortless Form.','Discover The Brand\'s Store signature seasonal wardrobe crafted from natural Italian wools, mulberry silk, and organic heavyweight cotton.','NEW SEASON COLLECTION','Explore Collection','/shop','uploads/banners/hero-campaign.jpg','hero',0.00,'2026-11-16 17:35:50','2027-06-14 17:35:50',1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49'),(2,'SUMMER CLEARANCE SALE – UP TO 50% OFF','Enjoy curated markdowns across Normandy linen shirts, heavyweight tees, French terry hoodies, and signature leather goods.','LIMITED SEASONAL EVENT','Shop Clearance Sale','/shop?sale=1','uploads/banners/summer-clearance.jpg','clearance_sale',50.00,'2026-12-01 17:35:50','2027-03-16 17:35:50',1,1,'2026-12-16 17:35:49','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned NOT NULL,
  `rating` tinyint(1) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `comment` text NOT NULL,
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id_customer_id_order_id` (`product_id`,`customer_id`,`order_id`),
  KEY `reviews_customer_id_foreign` (`customer_id`),
  KEY `reviews_order_id_foreign` (`order_id`),
  KEY `product_id_status` (`product_id`,`status`),
  CONSTRAINT `reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,1,1,5,'Impeccable drape and warmth','The wool-cashmere weight feels genuinely substantial and the shoulder line sits like bespoke tailoring. Easily my favorite winter piece.',1,'approved','2026-12-11 17:35:50','2026-12-16 17:35:49'),(2,2,1,1,5,'Effortless luxury silk','Beautiful subtle sheen without looking shiny. Pairs seamlessly with tailored trousers for work and denim on weekends.',1,'approved','2026-12-11 17:35:50','2026-12-16 17:35:49'),(3,4,2,2,5,'True selvedge craftsmanship','Heavyweight denim that softened after two wears while keeping a crisp straight leg. Worth every dollar.',1,'approved','2026-12-11 17:35:50','2026-12-16 17:35:49'),(4,12,3,4,5,'Structured everyday carryall','Fits my 16-inch laptop with room to spare and still stands upright on its brass feet. Rich leather aroma.',1,'approved','2026-12-11 17:35:50','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_movements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `variant_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned DEFAULT NULL,
  `admin_id` int(11) unsigned DEFAULT NULL,
  `change_qty` int(11) NOT NULL,
  `reason` enum('initial_stock','order_placed','order_cancelled','manual_adjustment') NOT NULL DEFAULT 'manual_adjustment',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_admin_id_foreign` (`admin_id`),
  KEY `variant_id` (`variant_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `stock_movements_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `stock_movements_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `stock_movements_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,1,NULL,1,12,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(2,2,NULL,1,18,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(3,3,NULL,1,10,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(4,4,NULL,1,4,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(5,5,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(6,6,NULL,1,20,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(7,7,NULL,1,16,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(8,8,NULL,1,8,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(9,9,NULL,1,25,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(10,10,NULL,1,30,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(11,11,NULL,1,22,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(12,12,NULL,1,19,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(13,13,NULL,1,15,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(14,14,NULL,1,20,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(15,15,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(16,16,NULL,1,3,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(17,17,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(18,18,NULL,1,24,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(19,19,NULL,1,18,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(20,20,NULL,1,11,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(21,21,NULL,1,10,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(22,22,NULL,1,16,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(23,23,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(24,24,NULL,1,9,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(25,25,NULL,1,17,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(26,26,NULL,1,22,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(27,27,NULL,1,19,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(28,28,NULL,1,12,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(29,29,NULL,1,8,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(30,30,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(31,31,NULL,1,11,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(32,32,NULL,1,4,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(33,33,NULL,1,20,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(34,34,NULL,1,24,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(35,35,NULL,1,18,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(36,36,NULL,1,15,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(37,37,NULL,1,14,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(38,38,NULL,1,19,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(39,39,NULL,1,16,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(40,40,NULL,1,10,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(41,41,NULL,1,15,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(42,42,NULL,1,21,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(43,43,NULL,1,17,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(44,44,NULL,1,12,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(45,45,NULL,1,11,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49'),(46,46,NULL,1,9,'initial_stock','Initial catalog inventory','2026-12-16 17:35:49');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'the_brands_store'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-16 22:53:53
