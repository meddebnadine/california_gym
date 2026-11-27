-- ============================================================
--  Base de données : bdcaliforniagym  (projet California Gym)
--  Importer ce fichier dans phpMyAdmin (onglet Importer)
-- ============================================================
CREATE DATABASE IF NOT EXISTS `bdcaliforniagym` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bdcaliforniagym`;

DROP TABLE IF EXISTS `reservation`;
DROP TABLE IF EXISTS `activites`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `abonnes`;

-- ------------------------------------------------------------
-- abonnes (idabo, cin, nomabo, genre, dn, tel)
-- Contraintes de l'énoncé : cin = 8 chiffres commençant par 0 ou 1
--                           genre = M ou F
-- ------------------------------------------------------------
CREATE TABLE `abonnes` (
  `idabo`  int(11)     NOT NULL AUTO_INCREMENT,
  `cin`    varchar(8)  NOT NULL,
  `nomabo` varchar(50) NOT NULL,
  `genre`  char(1)     NOT NULL,
  `dn`     date        NOT NULL,
  `tel`    varchar(8)  NOT NULL,
  PRIMARY KEY (`idabo`),
  UNIQUE KEY `uq_cin` (`cin`),
  CONSTRAINT `ck_cin`   CHECK (`cin` REGEXP '^[01][0-9]{7}$'),
  CONSTRAINT `ck_genre` CHECK (`genre` IN ('M','F'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- categories (idcat, nomcat)
-- ------------------------------------------------------------
CREATE TABLE `categories` (
  `idcat`  int(11)     NOT NULL AUTO_INCREMENT,
  `nomcat` varchar(30) NOT NULL,
  PRIMARY KEY (`idcat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- activites (idact, nomact, prix_mens, idcat#)
-- ------------------------------------------------------------
CREATE TABLE `activites` (
  `idact`     int(11)       NOT NULL AUTO_INCREMENT,
  `nomact`    varchar(30)   NOT NULL,
  `prix_mens` decimal(8,3)  NOT NULL,
  `idcat`     int(11)       NOT NULL,
  PRIMARY KEY (`idact`),
  KEY `idcat` (`idcat`),
  CONSTRAINT `fk_act_cat` FOREIGN KEY (`idcat`) REFERENCES `categories` (`idcat`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- reservation (idabo#, idact#, horaire, dateres, datefin)
-- Clé primaire (idabo, idact, dateres) : un abonné peut renouveler
-- la même activité plus tard, mais pas deux fois le même jour.
-- ------------------------------------------------------------
CREATE TABLE `reservation` (
  `idabo`   int(11) NOT NULL,
  `idact`   int(11) NOT NULL,
  `horaire` enum('Matin','Apres-Midi','Soir') NOT NULL,
  `dateres` date    NOT NULL,
  `datefin` date    NOT NULL,
  PRIMARY KEY (`idabo`,`idact`,`dateres`),
  KEY `idact` (`idact`),
  CONSTRAINT `fk_res_abo` FOREIGN KEY (`idabo`) REFERENCES `abonnes` (`idabo`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_res_act` FOREIGN KEY (`idact`) REFERENCES `activites` (`idact`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Données
-- ------------------------------------------------------------
INSERT INTO `abonnes` (`idabo`,`cin`,`nomabo`,`genre`,`dn`,`tel`) VALUES
(1,'00991111','Med Tounsi','M','2000-04-01','22222222'),
(2,'12345678','Samira Tounsi','F','2005-10-21','22334455');

INSERT INTO `categories` (`idcat`,`nomcat`) VALUES
(1,'Cardio'),(2,'Danse'),(3,'Souplesse'),(4,'Aquatique');

INSERT INTO `activites` (`idact`,`nomact`,`prix_mens`,`idcat`) VALUES
(1,'AQUABODYBIKE',120.000,4),
(2,'AQUADYNAMIC',130.000,4),
(3,'AQUAZUMBA',100.000,4),
(4,'BODYATTACK',120.000,1),
(5,'BODYCOMBAT',120.000,1),
(6,'GRIT',80.000,1),
(7,'RPM',80.000,1),
(8,'LesMills Dance',90.000,2),
(9,'Dance ORIENTALE',80.000,2),
(10,'ZUMBA',80.000,2),
(11,'BODYBALANCE',80.000,3),
(12,'PILATES',70.000,3),
(13,'YOGA',80.000,3),
(14,'Tapis de course',100.000,1),
(15,'Cours collectifs',60.000,1);

-- Réservations de démonstration (valables à partir du jour d'import)
INSERT INTO `reservation` (`idabo`,`idact`,`horaire`,`dateres`,`datefin`) VALUES
(1,10,'Matin',     CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH)),
(2,10,'Matin',     CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 MONTH)),
(2,13,'Soir',      CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 MONTH));
