DROP TABLE IF EXISTS `messenger_messages`;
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

LOCK TABLES `messenger_messages` WRITE;
UNLOCK TABLES;


DROP TABLE IF EXISTS `registration`;
CREATE TABLE `registration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `registration_date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `player_id` int NOT NULL,
  `tournament_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_62A8A7A799E6F5DF` (`player_id`),
  KEY `IDX_62A8A7A733D1A3E7` (`tournament_id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

LOCK TABLES `registration` WRITE;
INSERT INTO `registration` VALUES (20,'2026-05-02','confirmée',56,10),(21,'2026-05-02','confirmée',57,10),(22,'2026-05-02','confirmée',58,10),(23,'2026-05-02','confirmée',59,10),(24,'2026-05-02','confirmée',60,10),(25,'2026-05-04','confirmée',56,11),(26,'2026-05-04','confirmée',72,11),(27,'2026-05-04','confirmée',73,11),(28,'2026-05-04','confirmée',74,11);
UNLOCK TABLES;


DROP TABLE IF EXISTS `sport_match`;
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
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

LOCK TABLES `sport_match` WRITE;
INSERT INTO `sport_match` VALUES (7,'2026-05-05',3,1,'terminé',10,56,57),(8,'2026-05-05',NULL,NULL,'en attente',10,58,59);
UNLOCK TABLES;


DROP TABLE IF EXISTS `tournament`;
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
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


LOCK TABLES `tournament` WRITE;
INSERT INTO `tournament` VALUES (9,'Master de Tennis','2026-06-05','2026-06-07','Roland-Garros','Le grand tournoi annuel de tennis.',8,'Tennis',55,NULL),(10,'LAN Party Gaming','2026-05-04','2026-05-06','Paris','Tournoi e-sport local en cours.',16,'E-sport',56,NULL),(11,'Coupe du Monde','2026-07-05','2026-08-04','International','Coupe du Monde de football.',32,'Football',55,NULL),(12,'Tournoi de test','2026-06-01','2026-06-15','Paris','Description du tournoi',16,'Tennis',55,NULL);
UNLOCK TABLES;


DROP TABLE IF EXISTS `user`;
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
) ENGINE=MyISAM AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


LOCK TABLES `user` WRITE;
INSERT INTO `user` VALUES (55,'Admin','System','admin','admin@tournois.fr','$2y$13$NBfEGAr8p/./VcGcKWbTD.kjYWvJZCaTsv41AcbwEi/4bbyyLfVoC','[\"ROLE_ADMIN\"]','actif'),(56,'Dembele','Ousmane','dembele','dembele@psg.fr','$2y$13$ZI4uImTPGQAfyHUf17IIRO5SPM0cxjZ7V8YRghmjNZx9EodCX2FyO','[]','actif'),(57,'Petitjean','Édouard','zlanglois','thomas.gautier@dossantos.com','$2y$13$jI.3gLdRqEEnHaPQE2aTj.O4JHn97ASmOzqAQj9qn5pNghTQwtulm','[]','actif'),(58,'Blanc','Capucine','rmartins','thomas.guichard@morin.fr','$2y$13$p.o5hlJJEHSkJWzu9/YNdutM2HStAW6yp06bl9ZafqZmzjn.UKFfi','[]','actif'),(59,'Devaux','Guillaume','christine03','richard.bigot@peltier.com','$2y$13$ryRmuKkT6EtTwJUBxSQnOOIj.DmipcSTaeCqI8S588lsczyGeVId.','[]','actif'),(60,'Jourdan','André','charrier.isabelle','tdupont@yahoo.fr','$2y$13$X.iO/0UClHCp0ywq8tl2CuO5yn57kjjCFH55ypuUZdEEITUngOKsS','[]','actif'),(61,'Renaud','Suzanne','bvallee','marques.gregoire@michaud.com','$2y$13$UBH1CFcpvxQ4ZXA/b3Xh/ORpgkzYQZcGt.FzC0ToaCAnZrXwTJC7m','[]','actif'),(62,'Thierry','Aimé','jmorel','jcollet@bouvet.com','$2y$13$uNSn57.PQij4ZTZRCgLmQehnIGcTR.zzPMq4hYblNGSGPYHCLWrmy','[]','actif'),(63,'Da Costa','Bernadette','gilles44','dominique67@pereira.net','$2y$13$B5gggif6tkyTG9eMhTYskO4ZG14m7olS.GdCMZejMmw5REmpO4F.y','[]','actif'),(64,'Petit','Aimé','pcolas','anastasie03@fabre.org','$2y$13$R8ivO0VRnctHl.WVWYXPYeUN8WKy4qWM4vCsXioj7JvJIa030DWlS','[]','actif'),(65,'Le Gall','Pauline','ilouis','emile.legendre@vallet.fr','$2y$13$f.f8.r8nPBNA/.o/MaloKeh2caqO2wXrVuAoF9HhbN5ymIlZAAQnO','[]','actif'),(66,'Dupre','Benjamin','mhoareau','bparent@orange.fr','$2y$13$t6JltpRyGo8NjJL1vTrOb.quClWt5z/XjUT4U2oFaMR4.wMGzsAta','[]','actif'),(67,'Duhamel','Richard','vvidal','lebon.astrid@launay.fr','$2y$13$eyZ5xwo.O9IgY/NxJ6CduOabDKvRzZuIxnYKznBuPTSUSNiMN8VKS','[]','actif'),(68,'Michel','Guillaume','bouvier.philippe','navarro.victor@yahoo.fr','$2y$13$GDY7DtrRytrAxh46AGpz3uxCFWRHhIUATQnvplemT5KTWCEIuznuC','[]','actif'),(69,'Sanchez','Cécile','emmanuelle05','emmanuel13@masse.fr','$2y$13$HS0AcEiaDBLCHA/6FWP1qunw90gUGjniHGVv/.O8sOgSJ8dEhM8H2','[]','actif'),(70,'Guerin','Louise','zbodin','xbarbier@orange.fr','$2y$13$XFZImd0nR9v6/IV3q7dPBOCb4Vo/.fHijXXgXzP8.5iyrNtuIpfNq','[]','actif'),(71,'Payet','Matthieu','amelie26','weiss.brigitte@tele2.fr','$2y$13$E1/0Td/u5pE1SQh889bzueyqggINoCl5VYBuLpzi0cysKri.5Syy6','[]','actif'),(72,'Doue','Desire','doue','doue@psg.fr','$2y$13$he8MOAzYSfxHNBqEIt35DOQrJtIQk6K6cN/24fi2emf0WxGFPChwG','[]','actif'),(73,'Vitinha','Vitor','vitinha','vitinha@psg.fr','$2y$13$2gUDiwK.wpVh3yHpztjjKOh8sZynwk9ybhMcohNEV1Tc1ucEUNHu6','[]','actif'),(74,'Barcola','Bradley','barcola','barcola@psg.fr','$2y$13$f4IQ2iVGGM2oHwWmKNEE3uQeiclzRPExe3zpoPEczInti5anSI0Ia','[]','actif'),(75,'Test','Jean','jeantest','jean.test@example.com','$2y$13$kbQZ.cpiIHYCu9jG0OXPoOTMvvdNAi59xiI1yBXZCbKJ0QpfZbLXC','[]','actif');
UNLOCK TABLES;
