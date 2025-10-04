/*
SQLyog Ultimate v10.00 Beta1
MySQL - 5.5.5-10.4.11-MariaDB : Database - cct
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`cct` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci */;

USE `cct`;

/*Table structure for table `admin_login` */

CREATE TABLE `admin_login` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_email` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `admin_password` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `admin_login` */

insert  into `admin_login`(`admin_id`,`admin_email`,`admin_password`) values (1,'admin@gmail.com','1122');

/*Table structure for table `brand` */

CREATE TABLE `brand` (
  `b_id` int(11) NOT NULL AUTO_INCREMENT,
  `b_name` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`b_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `brand` */

insert  into `brand`(`b_id`,`b_name`) values (1,'Farlan Brand'),(2,'Avent'),(3,'phillips'),(4,'jhonsons'),(6,'I care'),(7,'imported'),(8,'OTHERS'),(9,'Polo'),(10,'zara'),(11,'mothercare'),(12,'CARTERS'),(13,'jhonson\'s'),(14,'Ingenuity'),(15,'Mastela'),(16,'mama love'),(17,'Junior'),(18,'DISNEY'),(19,'D.Watcher');

/*Table structure for table `cart` */

CREATE TABLE `cart` (
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(11) COLLATE utf8_unicode_ci DEFAULT NULL,
  `qty` varchar(11) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`p_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`p_id`) REFERENCES `new_products` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=165 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `cart` */

insert  into `cart`(`p_id`,`ip_address`,`qty`) values (96,'::1',NULL);

/*Table structure for table `categories` */

CREATE TABLE `categories` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `c_name` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `categories` */

insert  into `categories`(`c_id`,`c_name`) values (4,'Health And Care'),(5,'Kids and Colthes'),(6,'FootWare'),(8,'New Borns Itmes'),(9,'TOYS '),(10,'Baby Gear');

/*Table structure for table `customer_orders` */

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
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `customer_orders` */

insert  into `customer_orders`(`order_id`,`customer_id`,`invoice_no`,`due_imount`,`total_products`,`order_date`,`order_status`) values (64,11,418685690,36,1,'2022-07-27',0),(66,11,124913258,5500,1,'2022-07-27',0),(67,11,16487774,890,1,'2022-08-01',0),(68,11,1622172295,2590,1,'2022-08-01',0),(69,11,1608467057,400,1,'2022-08-10',0),(70,11,1887677274,3000,1,'2022-08-10',0),(71,11,1792634707,1000,1,'2022-08-10',0),(72,13,754314979,800,1,'2022-08-16',0),(73,13,1672353139,990,1,'2022-08-16',0),(74,13,1493072380,3680,2,'2022-08-17',0),(75,13,1611187547,1690,1,'2022-08-17',0),(76,13,473079945,990,1,'2022-08-17',0),(77,14,155587461,4590,2,'2024-05-26',0);

/*Table structure for table `employees` */

CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contact` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `customer_ip` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` int(3) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `employees` */

insert  into `employees`(`id`,`name`,`contact`,`address`,`email`,`password`,`image`,`customer_ip`,`status`) values (11,'wali','03485429215','pakistan swat','user11@gmail.com','1122','6a.jpg','::1',1),(13,'atiq ur rahman','239840927','Amankot mingoira swat pakistan ','atiqrahman@gmail.com','1234','6a.jpg','::1',1),(14,'mahmood','0234234234','chatral','mahmood@gmail.com','1122','3d-lampa-rozetka-ideya-elektrichestvo-155370.jpeg','::1',1),(15,'Burton Hartman','66','Nisi tempora sint ex','wafibe@mailinator.com','Pa$$w0rd!',NULL,'::1',1);

/*Table structure for table `new_products` */

CREATE TABLE `new_products` (
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `p_title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_price` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_description` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_categories` int(11) DEFAULT NULL,
  `p_brand` int(11) DEFAULT NULL,
  `total_Quantity` int(200) DEFAULT NULL,
  `remaining_Quantity` int(200) DEFAULT NULL,
  `p_image_01` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_image_02` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `p_image_03` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sub_categorory_id` int(11) DEFAULT NULL,
  `P_status` int(11) DEFAULT 0,
  PRIMARY KEY (`p_id`),
  KEY `p_categories` (`p_categories`),
  KEY `p_brand` (`p_brand`),
  KEY `sub_categorory_id` (`sub_categorory_id`),
  CONSTRAINT `new_products_ibfk_1` FOREIGN KEY (`p_categories`) REFERENCES `categories` (`c_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `new_products_ibfk_2` FOREIGN KEY (`p_brand`) REFERENCES `brand` (`b_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `new_products_ibfk_3` FOREIGN KEY (`sub_categorory_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=165 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `new_products` */

insert  into `new_products`(`p_id`,`p_title`,`p_price`,`p_description`,`p_categories`,`p_brand`,`total_Quantity`,`remaining_Quantity`,`p_image_01`,`p_image_02`,`p_image_03`,`sub_categorory_id`,`P_status`) values (93,'AVENT FEDER (Natural)','2900','avent feadr  glass feder plastic feder ',4,2,190,189,'1660623957_avent.jpg','1660623957_avent.jpg','1660623957_avent.jpg',NULL,0),(94,'STOLLER ','18900',' stoller ',10,7,100,100,'1660624156_Baby-Stroller-Ca.jpg','1660624156_Baby-Stroller-Ca.jpg','1660624156_Baby-Stroller-Ca.jpg',NULL,0),(95,'ROMPERS','1690',' Rompers',5,10,100,100,'rompers2.jpg','1660662916_097b26b6bf.jpg','1660662916_097b26b6bf.jpg',NULL,0),(96,'ROMPERS','1690',' Rompers',5,10,100,98,'1660662917_097b26b6bf.jpg','1660662917_097b26b6bf.jpg','1660662917_097b26b6bf.jpg',NULL,0),(97,'Three pec suit (clothes)','6500','pent coat t shirt belt size 2 year to 10 year',5,10,150,150,'1660663086_2018me.jpg','1660663086_2018me.jpg','1660663086_2018me.jpg',NULL,0),(98,'GIRLS shoes','990','shoes size 0 to 18m ',6,9,100,100,'1660663393_shj2222.jpg','1660663393_shj2222.jpg','1660663393_shj2222.jpg',NULL,0),(99,'MOTHER CARE OIL','990','mother oil',4,11,100,100,'1660663499_download (4).jpg','1660663499_download (4).jpg','1660663499_download (4).jpg',NULL,0),(100,'BABY BLANKET','780','babay blanket color pink blue white',8,12,200,199,'1660663624_images (2).jpg','1660663624_e2ec3860eceb9a33ae71c375733dee97.jpg','1660663624_e2ec3860eceb9a33ae71c375733dee97.jpg',NULL,0),(101,'BABY SWADLE','690','BABY SWADLE USE FOR BABYY REPING SHEET',8,12,150,150,'1660663709_18-500x500.jpg','1660663709_18-500x500.jpg','1660663709_18-500x500.jpg',NULL,0),(102,'Baby Bouncers','6990','BABY Bouncers used for baby swing age 0 to 16month',10,11,100,100,'1660663880_2d7a5dc4102e9a52d136f517adf86795.jpg','1660663880_2d7a5dc4102e9a52d136f517adf86795.jpg','1660663880_2d7a5dc4102e9a52d136f517adf86795.jpg',NULL,0),(103,'AVENT FEDER CLASSIC','1890','AVENT FEDER CLASSIC feder white pink nd blue all size aviable',4,2,200,200,'1660664223_avent2.jpg','1660664223_avent2.jpg','1660664223_avent2.jpg',NULL,0),(104,'BABY BATH','690','baby bath ',4,4,100,100,'1660664289_.jpeg','1660664289_.jpeg','1660664289_.jpeg',NULL,0),(105,'BABY OIL','590','baby oil',4,4,200,200,'1660664349_71P57kuNpFL._AC_SL1500_.jpg','1660664349_71P57kuNpFL._AC_SL1500_.jpg','1660664349_71P57kuNpFL._AC_SL1500_.jpg',NULL,0),(106,'BABY CAR SEAT','9990','car set are used for baby ............................................................./',10,11,50,50,'1660664429__her.jpg','1660664429__her.jpg','1660664429__her.jpg',NULL,0),(107,'BABY STARTER SET ','2890','BABY starter set are many items like cap body suit suit romper blanket',8,12,200,200,'1660664531_5-Pcs-S550x676.jpg','1660664531_5-Pcs-S550x676.jpg','1660664531_5-Pcs-S550x676.jpg',NULL,0),(108,'BABY TOWEL','560','baby towel',8,12,190,190,'1660664639_download (9).jpg','1660664639_download (9).jpg','1660664639_download (9).jpg',NULL,0),(110,'GIRLS FANCY FROK','3490','baby fancy frok size 1 year to 6 year',5,6,60,60,'1660664837_Baby-Girl-Clothes.jpg_640x640.jpg','1660664837_Baby-Girl-Clothes.jpg_640x640.jpg','1660664837_Baby-Girl-Clothes.jpg_640x640.jpg',NULL,0),(111,'GIRLS COTON FROK','1390','GIRLS COTON FROK ALL SIZE AVIABLE IN THIS ITEMS 1 Y TO 7 YEAR ',5,6,129,129,'1660665711_b07500309vbqki.jpg','1660665711_b07500309vbqki.jpg','1660665711_b07500309vbqki.jpg',NULL,0),(112,'BABY REPING SHETT ','490','BABY REPING SHETT ALL COLOR AVIALBLE BLUE PINK WHITE ',8,16,190,190,'1660665826_download (10).jpg','1660665826_download (10).jpg','1660665826_download (10).jpg',NULL,0),(113,'BODY SUITES ','250','BODY SUITES SIZE 0 TO 2 YEAR ',8,6,500,500,'1660665953_bodys3.jpg','1660665953_bodys3.jpg','1660665953_bodys3.jpg',NULL,0),(114,'JOHNSONS POWDER','500','JOHNSONS POWDER',4,4,200,200,'1660666087_download (6).jpg','1660666087_download (6).jpg','1660666087_j.jpeg',NULL,0),(115,'ROMPERS','2190','BABY ROMPERS SIZE 0 TO 18 M',5,6,100,100,'1660666187_babysuot.jpg','1660666187_babysuot.jpg','1660666187_babysuot.jpg',NULL,0),(116,'TOWEL','690','BABY TOWELS',8,11,150,150,'1660666259_34af7aca199.jpg','1660666259_34af7aca199.jpg','1660666259_34af7aca199.jpg',NULL,0),(117,'Baby Bouncers','6900','BABY BOUNCER',10,15,200,200,'1660666340_68ffd6e0d302c2a38f5909034eda20c7.jpg','1660666340_68ffd6e0d302c2a38f5909034eda20c7.jpg','1660666340_68ffd6e0d302c2a38f5909034eda20c7.jpg',NULL,0),(118,'BABY SUIT','3200','BABY SUIT  SIZE 18 M TO 36 MONTH WITH CAP ',5,6,100,100,'1660666438_bb4.jpg','1660666438_bb4.jpg','1660666438_bb4.jpg',NULL,0),(119,'BABY WALKER','8900','BABY WALKER',10,17,100,100,'1660666496_23.png','1660666496_23.png','1660666496_23.png',NULL,0),(120,'STOLLER ','12900','BABY STOLLER',10,17,150,150,'1660666633_be.jpg','1660666633_be.jpg','1660666633_be.jpg',NULL,0),(121,'JOHNSONS WIPES','290','WIPES',4,4,200,200,'1660666738_download (8).jpg','1660666738_download (8).jpg','1660666738_download (8).jpg',NULL,0),(122,'BABY SWADLE','890','BABY SWADLE ',8,12,200,200,'1660666844_b7da29382e2ed68c137333f970cad081.jpg','1660666844_b7da29382e2ed68c137333f970cad081.jpg','1660666844_b7da29382e2ed68c137333f970cad081.jpg',NULL,0),(123,'Reping sheet','790','REPING SHEET',8,11,300,300,'1660666940_download (11).jpg','1660666940_download (11).jpg','1660666940_download (11).jpg',NULL,0),(124,'ELECTRIC SWINGS','35900','THIS IS BABY SWING SIZE 0 TO 2 YEAR BABY ., THIS SWING is comportable nd electric swing ',10,14,200,200,'1660667085_81jpJW5zB8L._SL1500_1-ec20010e57d44e339a43b051c099631b.jpg','1660667085_81jpJW5zB8L._SL1500_1-ec20010e57d44e339a43b051c099631b.jpg','1660667085_81jpJW5zB8L._SL1500_1-ec20010e57d44e339a43b051c099631b.jpg',NULL,0),(125,'bodysuites','350','baby body suit size 0 to 2 year ',8,7,290,290,'1660667160_8458720dd93c3b2fd08b1ae25679bf3c.jpg','1660667160_8458720dd93c3b2fd08b1ae25679bf3c.jpg','1660667160_8458720dd93c3b2fd08b1ae25679bf3c.jpg',NULL,0),(126,'BABY SUIT','1890','baby suit size 0 to 24 m',5,11,200,200,'1660667271_bby3.jpg','1660667271_bby3.jpg','1660667271_bby3.jpg',NULL,0),(127,'DOLLS','890','baby dolls',9,18,100,100,'1660667356_010.jpg','1660667356_010.jpg','1660667356_010.jpg',NULL,0),(128,'ROMPERS','790','Rompers size  0 to 24 m',5,9,200,200,'1660667485_bodys3.jpeg','1660667485_bodys3.jpeg','1660667485_bodys3.jpeg',NULL,0),(129,'ELECTRIC CAR ','45000','this is electric car used for baby age 2 year to 10 year . 4 bettry ',9,14,100,100,'1660667613_download (1).jfif','1660667613_download (1).jfif','1660667613_download (1).jfif',NULL,0),(130,'ELECTRIC SWINGS','12900','electric swing',10,17,150,150,'1660667679_14828473.jpg','1660667679_14828473.jpg','1660667679_14828473.jpg',NULL,0),(131,'DOLLS','990','doll',9,7,100,100,'1660667746_download (9).jfif','1660667746_download (9).jfif','1660667746_download (9).jfif',NULL,0),(132,'BABY BED','38900','this is baby bed ',10,11,90,90,'1660667814_Baby-R.jpg','1660667814_Baby-R.jpg','1660667814_Baby-R.jpg',NULL,0),(133,'BABY SUITE','1900','baby suites this suit is for boy size o to 3 yeer',5,6,278,278,'1660667965_Category-Layout-2.0-03.jpg','1660667965_Category-Layout-2.0-03.jpg','1660667965_Category-Layout-2.0-03.jpg',NULL,0),(135,'BABY FEDER','390','feder ',4,8,200,200,'1660682380_Evenflo-Regular-125ml-Pink.jpg','1660682380_Evenflo-Regular-125ml-Pink.jpg','1660682380_Evenflo-Regular-125ml-Pink.jpg',NULL,0),(136,'BABY RETIAL SET','190','BABY RETIAL SET',8,4,300,300,'1660682445_71T-bHkhcDL._AC_SL1500_.jpg','1660682445_71T-bHkhcDL._AC_SL1500_.jpg','1660682445_71T-bHkhcDL._AC_SL1500_.jpg',NULL,0),(137,'BABY FRUIT SOTTHER','290','BABY FRUIT SOTTHER',4,12,300,300,'1660682518_61Ly1YghhnL._SL1000_.jpg','1660682518_61Ly1YghhnL._SL1000_.jpg','1660682518_61Ly1YghhnL._SL1000_.jpg',NULL,0),(138,'CAR','190','CAR',9,7,200,200,'1660682586_download (3).jfif','1660682586_download (3).jfif','1660682586_download (3).jfif',NULL,0),(139,'GIRLS COTON FROK','1990','GIRLS COTON FROK SIZE 1 Y TO 6 Y\'',5,10,150,150,'1660682690_images (1).jpg','1660682690_images (1).jpg','1660682690_images (1).jpg',NULL,0),(140,'BABY SWADLE','2490','BABY SWADLE',8,9,300,300,'1660682767_81q19etNMwL.jpg','1660682767_81q19etNMwL.jpg','1660682767_81q19etNMwL.jpg',NULL,0),(141,'STUFF TOYS','990','stuff toy',9,8,190,190,'1660682861_iii.jpg','1660682861_iii.jpg','1660682861_iii.jpg',NULL,0),(142,'BOYS KURTA','2390','Boy kurta ',5,10,300,300,'1660682944_6a.jpg','1660682944_6a.jpg','1660682944_6a.jpg',NULL,0),(143,'BABY BED','28900','baby bed',10,11,190,190,'1660683023_i.jpg','1660683023_i.jpg','1660683023_i.jpg',NULL,0),(144,'GIRLS FANCY FROK','3490','BABY SWADLE SIZE 1 YER TO 4Y',5,6,500,500,'1660683207_orn-baby-girls.jpg','1660683207_orn-baby-girls.jpg','1660683207_orn-baby-girls.jpg',NULL,0),(145,'TARNASS FEDER','790','TRMAS FEDER',4,4,400,400,'1660683298_pink-baby-feeder-plastic.jpg','1660683298_pink-baby-feeder-plastic.jpg','1660683298_pink-baby-feeder-plastic.jpg',NULL,0),(146,'BABY WARMWER','7900','BABY WARMWER',4,12,300,300,'1660683390_images (4).jpg','1660683390_images (4).jpg','1660683390_images (4).jpg',NULL,0),(147,'FRUIT SOTHEER','300','FRUIT SOTHEER',4,4,300,300,'1660683521_images (6).jpg','1660683521_images (6).jpg','1660683521_images (6).jpg',NULL,0),(148,'GIRLS SHOES','1290','GIRLS SHOES',6,9,200,200,'1660683590_shsqqqqqq.jpg','1660683590_shsqqqqqq.jpg','1660683590_shsqqqqqq.jpg',NULL,0),(149,'CAR SEAT','11900','CAR SET',10,17,300,300,'1660683652_download (8).jfif','1660683652_download (8).jfif','1660683652_download (8).jfif',NULL,0),(150,'ROMPERS','990','ROMPERS',5,6,200,200,'1660683750_rompers.jpg','1660683750_rompers.jpg','1660683750_rompers.jpg',NULL,0),(151,'BABY WALKER','4690','BABY WALKER',10,17,300,300,'1660683874_waf.png','1660683874_waf.png','1660683874_waf.png',NULL,0),(152,'SOTHEER','390','SOTHER',4,18,3333,3333,'1660683968_QQQ.jpg_640x640.jpg','1660683968_QQQ.jpg_640x640.jpg','1660683968_QQQ.jpg_640x640.jpg',NULL,0),(153,'BABY WARMWER','2090','BABY WARMWER',4,17,200,200,'1660684073_download (13).jpg','1660684073_download (13).jpg','1660684073_download (13).jpg',NULL,0),(154,'FRUIT SOTHEER','350','FRUIT SOTHEER',4,18,2222,2222,'1660684141_images (5).jpg','1660684141_images (5).jpg','1660684141_images (5).jpg',NULL,0),(155,'BOYSHOES','990','SHOES',6,9,200,200,'1660684248_shoes.png','1660684248_shoes29.jpg','1660684248_shoes.png',52,0),(159,'Black Shoes','400','best shoes for kids',6,9,100,100,'1660748765_57486716_105340164002338_1488249740507217920_n.jpg','1660748765_58375863_113447783191576_677632688395386880_o.jpg','1660748765_58379564_113755843160770_7573139709312892928_o.jpg',78,0),(160,'Goldern Shoes','700','best Golden Shoes For Girls',6,8,100,100,'1660748841_67943253_144496150086739_3656277926480969728_n.jpg','1660748841_71108765_151823306020690_6280133108998078464_n.jpg','1660748841_75252999_158977815305239_1221052665312575488_o.jpg',78,0),(161,'Girls chappal','600','Chappel for girls black and white color',6,7,50,50,'1660752659_59540703_116347796234908_8190562101589180416_o.jpg','1660752659_Screenshot_20200809_112719.jpg','1660752659_received_2469084693329228.jpeg',78,0),(162,'pink Girl shoes','300','best girls shoes ',6,10,50,50,'1660800411_IMG_20150211_163332.jpg','1660800411_IMG_20200809_111616.jpg','1660800411_IMG_20210409_181719.jpg',78,0),(163,'boys yellow shoes','800','best boys shoes',6,4,100,100,'1660800568_IMG_20210711_194801.jpg','1660800568_received_2437273449661708.jpeg','1660800568_received_1786659314802442.jpeg',52,0),(164,'t-shirt','300','best white t-shirt ',9,15,100,100,'1717359520_01).png','1717359520_02) white.jpg','1717359520_04) Green.jpg',72,0);

/*Table structure for table `pending_orders` */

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
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `pending_orders` */

insert  into `pending_orders`(`id`,`customer_id`,`invoice_no`,`product_id`,`qty`,`order_status`,`paid_amount`) values (86,13,1493072380,93,1,'Accepted',NULL),(87,13,1493072380,100,1,'Accepted',NULL),(88,13,1611187547,95,1,'pending',NULL),(90,14,155587461,93,1,'pending',NULL),(91,14,155587461,96,1,'Accepted',NULL);

/*Table structure for table `product_quantity` */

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

CREATE TABLE `slider` (
  `slider_id` int(11) NOT NULL AUTO_INCREMENT,
  `slider_title` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `slider_image` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`slider_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `slider` */

insert  into `slider`(`slider_id`,`slider_title`,`slider_image`) values (6,'OnLineKidsZone','WhatsM.jpeg'),(7,'OnLineKidsZone','WhatsAAM.jpeg'),(8,'OnLineKidsZone','W121232.jpeg');

/*Table structure for table `sub_categories` */

CREATE TABLE `sub_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `sub_category_name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `sub_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`c_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `sub_categories` */

insert  into `sub_categories`(`id`,`category_id`,`sub_category_name`) values (51,5,'Boys colthes'),(52,6,'boys shoes'),(54,4,'BABY OIL'),(55,4,' BATHING'),(56,8,'Swaaddles & wrap'),(57,8,'Blankets'),(58,8,' BABY TOWELS'),(59,8,'Baby Starter Sets'),(60,9,'DoLLS'),(61,9,'Eectric car'),(62,10,'Baby walkers'),(63,10,'STROLLER'),(64,10,'Bedding'),(65,10,'Baby Bouncers'),(66,10,'ELECTRIC SWING'),(67,5,'Girls Fancy Frok'),(68,5,'Girls Coton Frok'),(69,5,'Rompers '),(70,4,'FRUIT SOTHEER'),(71,4,'BABY WARMER'),(72,4,'SOTHEER'),(73,9,'StufFF TOYS'),(74,4,'Feeding'),(75,5,'BOY KURTA'),(76,8,'Reping sheets'),(77,9,'Car'),(78,6,'Girls shoes'),(79,4,'Fuite Suter 2');

/*Table structure for table `vouchers_data` */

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

/*Data for the table `vouchers_data` */

insert  into `vouchers_data`(`id`,`bank_name`,`account_no`,`branch_code`,`branch_name`,`Nic_no`,`Mobile_no`,`Name`) values (2,'UBL','156977654532','0091','SWAT','1570723345446','03485429215','ATIQ UR RAHMAN');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
