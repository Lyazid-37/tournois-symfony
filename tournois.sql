-- MySQL dump 10.13  Distrib 8.4.7, for Win64 (x86_64)
--
-- Host: localhost    Database: tournois
-- ------------------------------------------------------
-- Server version	8.4.7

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
-- Table structure for table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messenger_messages` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messenger_messages`
--

LOCK TABLES `messenger_messages` WRITE;
/*!40000 ALTER TABLE `messenger_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messenger_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registration`
--

DROP TABLE IF EXISTS `registration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `registration_date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `player_id` int NOT NULL,
  `tournament_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_62A8A7A799E6F5DF` (`player_id`),
  KEY `IDX_62A8A7A733D1A3E7` (`tournament_id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registration`
--

LOCK TABLES `registration` WRITE;
/*!40000 ALTER TABLE `registration` DISABLE KEYS */;
INSERT INTO `registration` VALUES (11,'2026-04-27','confirmée',35,7),(12,'2026-04-27','confirmée',36,7),(13,'2026-04-27','confirmée',37,7),(14,'2026-04-27','confirmée',38,7),(15,'2026-04-27','confirmée',39,7),(16,'2026-04-29','confirmée',35,8),(17,'2026-04-29','confirmée',51,8),(18,'2026-04-29','confirmée',52,8),(19,'2026-04-29','confirmée',53,8);
/*!40000 ALTER TABLE `registration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sport_match`
--

DROP TABLE IF EXISTS `sport_match`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sport_match` (
  `id` int NOT NULL AUTO_INCREMENT,
  `match_date` date NOT NULL,
  `score_player1` int DEFAULT NULL,
  `score_player2` int DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `tournament_id` int NOT NULL,
  `player1_id` int NOT NULL,
  `player2_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_CE27A41C33D1A3E7` (`tournament_id`),
  KEY `IDX_CE27A41CC0990423` (`player1_id`),
  KEY `IDX_CE27A41CD22CABCD` (`player2_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sport_match`
--

LOCK TABLES `sport_match` WRITE;
/*!40000 ALTER TABLE `sport_match` DISABLE KEYS */;
INSERT INTO `sport_match` VALUES (5,'2026-04-30',3,1,'terminé',7,35,36),(6,'2026-04-30',NULL,NULL,'en attente',7,37,38);
/*!40000 ALTER TABLE `sport_match` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tournament`
--

DROP TABLE IF EXISTS `tournament`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tournament` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tournament_name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` longtext NOT NULL,
  `max_participants` int NOT NULL,
  `sport` varchar(255) NOT NULL,
  `organizer_id` int NOT NULL,
  `winner_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_BD5FB8D9876C4DDA` (`organizer_id`),
  KEY `IDX_BD5FB8D95DFCD4B8` (`winner_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tournament`
--

LOCK TABLES `tournament` WRITE;
/*!40000 ALTER TABLE `tournament` DISABLE KEYS */;
INSERT INTO `tournament` VALUES (6,'Master de Tennis','2026-05-30','2026-06-01','Roland-Garros','Le grand tournoi annuel de tennis.',8,'Tennis',34,NULL),(7,'LAN Party Gaming','2026-04-29','2026-05-01','Paris','Tournoi e-sport local en cours.',16,'E-sport',35,NULL),(8,'Coupe du Monde','2026-06-30','2026-07-30','International','Coupe du Monde de football.',32,'Football',34,NULL);
/*!40000 ALTER TABLE `tournament` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email_address` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roles` json NOT NULL,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_8D93D649B08E074E` (`email_address`)
) ENGINE=MyISAM AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (34,'Admin','System','admin','admin@tournois.fr','$2y$13$faybrsjct6rU9fxS5b.gWeCu6UZbmxVNTxdYqYtCD6COy1YXKNaz.','[\"ROLE_ADMIN\"]','actif'),(35,'Dembele','Ousmane','dembele','dembele@psg.fr','$2y$13$Pl3nVjVuVJdgzhHUI33QqeW.rK98eOd2Atvcpu8R7c4hTb76QGQcm','[]','actif'),(36,'Petitjean','Édouard','zlanglois','thomas.gautier@dossantos.com','$2y$13$83QMSf5Dla1Iq4zTQRgqB.G4THBIMq.78yai7PApuc.Qu2nqSaNmi','[]','actif'),(37,'Blanc','Capucine','rmartins','thomas.guichard@morin.fr','$2y$13$xGndKX3fOsoQHTqERmF.lO5y16Zb37Ek4ozF1D.ag8VOzXeJakQ5e','[]','actif'),(38,'Devaux','Guillaume','christine03','richard.bigot@peltier.com','$2y$13$JsMjjaLBNA2wxQa6YXRBpOCiIgLCKz.Q1vjzbKkQSGqos1oDX84rm','[]','actif'),(39,'Jourdan','André','charrier.isabelle','tdupont@yahoo.fr','$2y$13$PtV4g.8NsebUTBo/c0qNYeubQQaQVEXKdJIVPBETYNeCsFV2.Xr3S','[]','actif'),(40,'Renaud','Suzanne','bvallee','marques.gregoire@michaud.com','$2y$13$M3l3x7FzoDMMdho8aKrov.gMERqnIoJ62dlKrheGwSoIsZ80EDSyK','[]','actif'),(41,'Thierry','Aimé','jmorel','jcollet@bouvet.com','$2y$13$aKeXjgtXtOU.hUde2oQTfOBVf.LZiPu1eE/3BAIpbfFsayYLlowFm','[]','actif'),(42,'Da Costa','Bernadette','gilles44','dominique67@pereira.net','$2y$13$FiwxGM3xIIJA2OT0MzMJsOjGltV4avnVMBi.qfjBW0skEmuHESF36','[]','actif'),(43,'Petit','Aimé','pcolas','anastasie03@fabre.org','$2y$13$tc/wkKd3yeMjfwmKHgo5mu4qaa8gQgI1KK7iWZH5rHJ3UwEAKc3Fe','[]','actif'),(44,'Le Gall','Pauline','ilouis','emile.legendre@vallet.fr','$2y$13$W.9u0aSET8iylAn8mVr.aeSWxhIZmfqGA7s1IVDX01huPgzjdqICC','[]','actif'),(45,'Dupre','Benjamin','mhoareau','bparent@orange.fr','$2y$13$CT8EFAQLSRjOHLSNZ/mbouQ1eiYTVgvQQGDYxwrvfdTTyCSTEqzAK','[]','actif'),(46,'Duhamel','Richard','vvidal','lebon.astrid@launay.fr','$2y$13$ATwxarVPJkHKGlUjaZb/0.KyBsUhp.p8DlG7y5r1yrl0GNA88D9ru','[]','actif'),(47,'Michel','Guillaume','bouvier.philippe','navarro.victor@yahoo.fr','$2y$13$7Nw8Cp3wz9ZvrfsHOaXBvOe4WdSuki...pmsLwqpZeUzb2HG6DEUy','[]','actif'),(48,'Sanchez','Cécile','emmanuelle05','emmanuel13@masse.fr','$2y$13$wlMf7FdgZUctAyz.LMgXr.LTn5.O6fH/NpdMcD4KUCtxLc2n9JCCa','[]','actif'),(49,'Guerin','Louise','zbodin','xbarbier@orange.fr','$2y$13$zBwixKWW6ZN1TNJRKbD8y.gNVYg6YWlNsautOG.wNBQj6KYD/7oQa','[]','actif'),(50,'Payet','Matthieu','amelie26','weiss.brigitte@tele2.fr','$2y$13$u8sU98BBofjYZwsfaqh6dODEMzP4LR3wRS8WFK3p4Zxw31NBycMji','[]','actif'),(51,'Doue','Desire','doue','doue@psg.fr','$2y$13$mTU/Dl7N8BdzpxnsQ42FdeOku0n02HmycDNytkjUQqnObaezH/Fme','[]','actif'),(52,'Vitinha','Vitor','vitinha','vitinha@psg.fr','$2y$13$rsw1ZLkx62qGVv2WEnOIK.D0tghY243RN.al4ZE5S8qb159E3J9ou','[]','actif'),(53,'Barcola','Bradley','barcola','barcola@psg.fr','$2y$13$GhwWWBXsNsMDtt1sA.B4Dea325x1L9J1ay1wBZiEb5n7ZjAdeis7q','[]','actif');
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

-- Dump completed on 2026-04-30 14:32:48
