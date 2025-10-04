/*
SQLyog Ultimate v10.00 Beta1
MySQL - 5.5.5-10.4.11-MariaDB : Database - online_kid_zone
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`online_kid_zone` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;

USE `online_kid_zone`;

/*Table structure for table `admin_login` */

DROP TABLE IF EXISTS `admin_login`;

CREATE TABLE `admin_login` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_email` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `admin_password` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `admin_login` */

insert  into `admin_login`(`admin_id`,`admin_email`,`admin_password`) values (1,'admin@gmail.com','1122');

/*Table structure for table `brand` */

DROP TABLE IF EXISTS `brand`;

CREATE TABLE `brand` (
  `b_id` int(11) NOT NULL AUTO_INCREMENT,
  `b_name` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`b_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `brand` */

insert  into `brand`(`b_id`,`b_name`) values (1,'Farlan Brand'),(2,'Avent'),(3,'phillips'),(4,'Sharma');

/*Table structure for table `cart` */

DROP TABLE IF EXISTS `cart`;

CREATE TABLE `cart` (
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(11) COLLATE utf8_unicode_ci DEFAULT NULL,
  `qty` varchar(11) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`p_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`p_id`) REFERENCES `new_products` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `cart` */

/*Table structure for table `categories` */

DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `c_name` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `categories` */

insert  into `categories`(`c_id`,`c_name`) values (4,'Accesories Products'),(5,'Footware Product'),(6,'Health and Care'),(8,'jon\'s');

/*Table structure for table `customer_orders` */

DROP TABLE IF EXISTS `customer_orders`;

CREATE TABLE `customer_orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(100) DEFAULT NULL,
  `invoice_no` int(11) DEFAULT NULL,
  `due_imount` int(100) DEFAULT NULL,
  `total_products` int(100) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `order_status` int(100) DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `customer_orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `customer_orders` */

insert  into `customer_orders`(`order_id`,`customer_id`,`invoice_no`,`due_imount`,`total_products`,`order_date`,`order_status`) values (37,7,1387270720,200,1,'2022-05-19',0),(38,7,1499678571,500,1,'2022-05-19',0),(39,7,472119430,4100,1,'2022-05-19',0),(40,7,1132059710,200,1,'2022-05-19',0),(41,7,1332343141,3199,1,'2022-05-19',0),(42,7,2003622830,12300,1,'2022-05-19',0),(43,7,1273601773,200,1,'2022-05-19',0),(44,7,1220902353,200,1,'2022-05-20',0),(45,7,1507793195,16400,1,'2022-05-20',0),(46,7,805394042,1400,1,'2022-05-20',0),(47,7,2135785866,11400,1,'2022-05-20',0),(48,7,1102345273,2500,1,'2022-05-20',0),(49,7,72378657,500,1,'2022-05-20',0),(50,8,183503494,200,1,'2022-05-20',0),(51,8,1335349279,500,1,'2022-05-20',0),(52,7,160911524,2400,1,'2022-05-20',0),(53,7,1760979609,5000,1,'2022-05-24',0);

/*Table structure for table `employees` */

DROP TABLE IF EXISTS `employees`;

CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contact` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customer_ip` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `employees` */

insert  into `employees`(`id`,`name`,`contact`,`address`,`email`,`password`,`image`,`customer_ip`) values (7,'said','023423','kalam','saidrahman714@gmail.com','1122','58375863_113447783191576_677632688395386880_o.jpg','::1'),(8,'riazwan','03322438200','Kalam','riazwan@gmail.com','admin','IMG_20200809_112500.jpg','::1');

/*Table structure for table `new_products` */

DROP TABLE IF EXISTS `new_products`;

CREATE TABLE `new_products` (
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `p_title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_price` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_categories` int(11) DEFAULT NULL,
  `p_brand` int(11) DEFAULT NULL,
  `p_image_01` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_image_02` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_image_03` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `P_status` int(11) DEFAULT 0,
  PRIMARY KEY (`p_id`),
  KEY `p_categories` (`p_categories`),
  KEY `p_brand` (`p_brand`),
  CONSTRAINT `new_products_ibfk_1` FOREIGN KEY (`p_categories`) REFERENCES `categories` (`c_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `new_products_ibfk_2` FOREIGN KEY (`p_brand`) REFERENCES `brand` (`b_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `new_products` */

insert  into `new_products`(`p_id`,`p_title`,`p_price`,`p_description`,`p_categories`,`p_brand`,`p_image_01`,`p_image_02`,`p_image_03`,`P_status`) values (3,'Shoes ok','4100','Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc',5,3,'IMG_20200809_111616.jpg','me.jpg','IMG_20200809_112037.jpg',1),(4,'cloths','3199','Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc',4,2,'IMG_20200809_112555.jpg','IMG_20200727_221909.jpg','IMG_20200809_111915.jpg',0),(5,'hair band','200','Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc',4,3,'client_2.jpg','eva-blue-1xgnRBvF_UI-unsplash.jpg','google_image.jpg',0),(7,'chappel','3800','Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc',5,4,'04) footware.png','05) footware.png','07) footware.jpeg',0),(8,'cups','500','Where does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc',6,1,'01) cup.jpeg','02) cup.jpg','03) cup.jpg',0),(9,'Camera','5000','Cannon Camera with best price limited product first come first serve',4,3,'camera 01.jpg','camera 02.jpg','camera 03.jpg',0),(10,'Headphone','1500','Limited Addition Headphones For Pubg Users',4,2,'headphone 01.jpg','headphone 02.jpg','headphone 03.jpg',0),(11,'Lotion','800','3 in 1 pack lotion with appropriate price',6,4,'lotion 01.jpg','lotion 02.jpg','lotion 03.jpg',0),(12,'Huawei watch band 6','10000','Best Brand New watch ',5,1,'watch 01.jpg','watch 02.jpg','watch 03.jpg',0);

/*Table structure for table `pending_orders` */

DROP TABLE IF EXISTS `pending_orders`;

CREATE TABLE `pending_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `invoice_no` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(100) DEFAULT NULL,
  `order_status` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `paid_amount` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `pending_orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pending_orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `new_products` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `pending_orders` */

insert  into `pending_orders`(`id`,`customer_id`,`invoice_no`,`product_id`,`qty`,`order_status`,`paid_amount`) values (47,7,1387270720,5,1,'pending',NULL),(48,7,1499678571,8,1,'Accepted',NULL),(49,7,472119430,3,1,'Accepted',NULL),(50,7,1132059710,5,1,'Reject',NULL),(51,7,1332343141,4,1,'Reject',NULL),(52,7,2003622830,3,3,'Reject',NULL),(54,7,1220902353,5,1,'Reject',NULL),(55,7,1507793195,3,4,'Reject',NULL),(56,7,805394042,5,7,'Reject',NULL),(57,7,2135785866,7,3,'Reject',NULL),(58,7,1102345273,8,5,'Reject',NULL),(59,7,72378657,8,1,'Reject',NULL),(60,8,183503494,5,1,'Reject',NULL),(61,8,1335349279,8,1,'Reject',NULL),(62,7,160911524,5,12,'Reject',NULL),(63,7,1760979609,9,1,'Reject',NULL);

/*Table structure for table `product_quantity` */

DROP TABLE IF EXISTS `product_quantity`;

CREATE TABLE `product_quantity` (
  `quantity_id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `confirm_order` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`quantity_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_quantity_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `new_products` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `product_quantity` */

/*Table structure for table `product_rating` */

DROP TABLE IF EXISTS `product_rating`;

CREATE TABLE `product_rating` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_rating` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `product_rating` */

insert  into `product_rating`(`id`,`product_id`,`user_id`,`product_rating`) values (6,3,7,'Poor'),(7,8,7,'Good'),(8,4,7,'Good');

/*Table structure for table `slider` */

DROP TABLE IF EXISTS `slider`;

CREATE TABLE `slider` (
  `slider_id` int(11) NOT NULL AUTO_INCREMENT,
  `slider_title` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `slider_image` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`slider_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `slider` */

insert  into `slider`(`slider_id`,`slider_title`,`slider_image`) values (1,'This is simple slider image 01','001Resize.jpg'),(2,'This is simple slider image 02','002Resize.jpg'),(3,'This is simple slider image 03','003Resize.jpg'),(4,'Best Sea In The Entire World','best sea in the world.jpg'),(5,'This is simple slider image 04','solution.jpg');

/*Table structure for table `sub_categories` */

DROP TABLE IF EXISTS `sub_categories`;

CREATE TABLE `sub_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `sub_category_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `sub_categories` */

insert  into `sub_categories`(`id`,`category_id`,`sub_category_name`) values (5,4,'Chargers'),(7,6,'Juice02'),(8,8,'Laptops'),(10,6,'Dov Soap');

/*Table structure for table `vouchers_data` */

DROP TABLE IF EXISTS `vouchers_data`;

CREATE TABLE `vouchers_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bank_name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `account_no` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `branch_code` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `branch_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Nic_no` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Mobile_no` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `Name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `vouchers_data` */

insert  into `vouchers_data`(`id`,`bank_name`,`account_no`,`branch_code`,`branch_name`,`Nic_no`,`Mobile_no`,`Name`) values (1,'UBL','123123','4001','bank Square','15606234234','0234234234','said Rahman');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
