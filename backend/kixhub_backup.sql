-- MySQL dump 10.13  Distrib 8.0.46, for macos15 (arm64)
--
-- Host: localhost    Database: kixhub_db
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `sizes` varchar(255) DEFAULT '7.5, 8, 9.5, 10, 11',
  `condicion` varchar(30) DEFAULT 'New',
  `categoria` varchar(50) DEFAULT 'Sneakers',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (1,'Air Jordan 4 Retro Metallic Gold','Sneakers Jordan 4 edicion Metallic Gold',180.00,'Air-Jordan-4-Retro-Metallic-Gold-Womens-Product copy.webp.jpeg','7.5, 8, 9.5, 10, 11','New','Sneakers'),(2,'Labubu','Figura de coleccion Labubu',200.00,'20250418_172540_542866____single-box_the-monsters-big-into-energy-series-vinyl-plush-pendant-blind-box_plush_details_popmart-us_____1200x1200_4c901caf-8d86-4500-a4ac-7ec442cbba0b copy.jpg.webp','One Size','New','Sneakers'),(3,'Nike Dunk Low White Black','Zapatillas clasicas Dunk Low en colorway White Black',100.00,'dq8426-132_phsrh000-1000.png.webp','7.5, 8, 9.5, 10, 11','New','Sneakers'),(4,'Travis Scott X FC Barcelona Jersey','Camiseta de futbol edicion especial Travis Scott x FC Barcelona',150.00,'Travis-Scott-x-Nike-x-FC-Barcelona-Retro-2000-01-Home-Skeleton-Jersey-Multicolor.jpg.avif','Small, Medium, Large, X Large, XX Large','New','Sneakers'),(5,'Crocs Lightning Mcqueen','Zuecos Crocs edicion especial Rayo McQueen',120.00,'Mcqueen.avif','7.5, 8, 9.5, 10, 11','New','Sneakers'),(6,'New Balance triple black','Zapatillas urbanas New Balance en color Triple Black',195.00,'NB BLACK.avif','7.5, 8, 9.5, 10, 11','New','Sneakers'),(7,'Gymshark Onyx V5','Camiseta de compresion Gymshark Onyx V5',80.00,'ONYX.avif','7.5, 8, 9.5, 10, 11','New','Sneakers'),(8,'Supreme Hoodie','Sudadera clasica Supreme con logo frontal',150.00,'Supreme-Box-Logo-Hooded-Sweatshirt-FW25-Blue-Product.jpg.avif','S, M, L, XL, XXL','New','Sneakers'),(9,'Timberlands','Botas clasicas Timberland en color Wheat',220.00,'TIMBS.avif','7.5, 8, 9.5, 10, 11','New','Sneakers'),(10,'Air Force','Zapatillas clasicas Nike Air Force 1 en color blanco',69.00,'AIRFORCE.avif','7, 8, 9, 10.5, 11','New','Sneakers'),(11,'Jordan 4 Black Cat','Sneakers Jordan 4 en el icónico colorway Black Cat',500.00,'BLACKCAT.avif','7, 8, 9, 11, 12','New','Sneakers'),(12,'Panda Dunk low','Zapatillas Nike Dunk Low Panda blanco y negro',60.00,'PANDA.avif','8, 9, 9.5, 10, 10.5','New','Sneakers'),(13,'Jordan 4 White Cement','Zapatillas Jordan 4 Retro en colorway White Cement',300.00,'WHITECEMENT.avif','6, 8.5, 9, 11, 13','New','Sneakers'),(14,'Purple Black Jeans','Pantalones jeans desgastados estilo Purple',140.00,'Purple-Brand-Black-Oil-Spill-Jean-Black-Product.jpg.avif','S, M, L, XL, XXL','New','Sneakers'),(15,'Sp5der Bright Green Hoodie','Sudadera urbana Sp5der en color verde brillante',200.00,'Sp5der-Punk-V2-Rhinestone-Hoodie-Bright-Green.jpg.avif','S, M, L, XL, XXL','New','Sneakers'),(16,'Barcelona X Travis Scott Retro Jersey','Jersey retro edicion especial Barcelona x Travis Scott',150.00,'fc-barcelona-x-travis-scott-limited-edition-away-kit-footballprestigecom-2025-premium-quality-156413 copy.jpg.webp','S, M, L, XL, XXL','New','Sneakers'),(17,'YoungLA X Batman Black Compression Tee','Camiseta de compresion YoungLA edicion Batman',60.00,'YoungLA-x-Batman-Compression-Tee-Black.jpg.avif','S, M, L, XL, XXL','New','Sneakers'),(18,'Barcelona X Travis Scott Hoodie','Sudadera con capucha Barcelona x Travis Scott',180.00,'Travis-Scott-x-Nike-x-FC-Barcelona-Spray-Logo-Hoodie-Black-Product.jpg.avif','S, M, L, XL, XXL','New','Sneakers'),(19,'Chrome Hearts Glasses','Gafas de lujo Chrome Hearts con marco transparente',5000.00,'Chrome-Hearts-Smoke-Show-Eyeglasses-Crystal-Crystal.jpg.avif','One Size','New','Sneakers'),(20,'Supreme Camo Beanie','Gorro tejido Supreme con estampado de camuflaje',69.00,'SP BEANIE.avif','One Size','New','Sneakers'),(21,'Supreme digital camera','Camara digital retro edicion Supreme',150.00,'SP CAMARA.avif','One Size','New','Sneakers'),(22,'Rolex Submariner',NULL,15000.00,'rolex submariner.webp','7.5, 8, 9.5, 10, 11','New','Sneakers'),(23,'PlayStation 5','Second hand PlayStation 5 console',400.00,'Ps5.jpg','One Size','Second Hand','Electronics'),(24,'Yeezy Red October','Second hand Yeezy Red October sneakers',350.00,'red octobers.jpeg','10.5','Second Hand','Sneakers'),(25,'Valentino Vendetta','Second hand Valentino Vendetta',250.00,'valentino.jpeg','One Size','Second Hand','Accessories'),(26,'Nike Mind 001','Second hand Nike Mind 001 sneakers',150.00,'nike mind 001.jpg','10.5','Second Hand','Sneakers'),(27,'iPhone 17 Pro Max','Second hand iPhone 17 Pro Max',900.00,'Iphone 17.jpg','One Size','Second Hand','Electronics');
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,NULL,'admin@kixhub.com','$2y$12$1WKI46hV5A4mkiEag1Epc.07J2Fd7dVWvaxSW5DRx0QsH0XBlPIHC');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07  0:21:33
