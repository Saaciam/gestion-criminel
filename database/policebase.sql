-- ============================================================
--  Gestion Criminel — base de données `policebase`
--  MySQL 8.0 · utf8mb4
--  Toutes les personnes et données ci-dessous sont fictives.
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `policebase`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `policebase`;

DROP TABLE IF EXISTS `casier`, `prisonnier`, `agent`, `plainte`, `information`,
                     `utilisateur`, `statut`, `sexe`, `grade`, `departement`;

-- ---------- Tables de référence ----------

CREATE TABLE `sexe` (
  `id_sexe`      INT NOT NULL AUTO_INCREMENT,
  `libelle_sexe` VARCHAR(15) NOT NULL,
  PRIMARY KEY (`id_sexe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `sexe` VALUES (1,'Féminin'),(2,'Masculin');

CREATE TABLE `statut` (
  `id_statut`      INT NOT NULL AUTO_INCREMENT,
  `libelle_statut` VARCHAR(250) NOT NULL,
  PRIMARY KEY (`id_statut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `statut` VALUES (1,'Recherché(e)'),(2,'Libre'),(3,'En prison');

CREATE TABLE `grade` (
  `id_grade`      INT NOT NULL AUTO_INCREMENT,
  `libelle_grade` VARCHAR(250) NOT NULL,
  PRIMARY KEY (`id_grade`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `grade` VALUES
(1,'Commissaire divisionnaire-major'),(2,'Commissaire principal'),
(3,'Commissaire de 1re classe'),(4,'Commissaire de 2e classe'),
(5,'Commissaire stagiaire'),(6,'Capitaine-major'),(7,'Capitaine'),
(8,'Lieutenant'),(9,'Officier stagiaire'),(10,'Adjudant-chef major'),
(11,'Adjudant-chef'),(12,'Adjudant'),(13,'Sergent-chef'),(14,'Sergent'),
(15,'Sous-officier stagiaire');

CREATE TABLE `departement` (
  `id_departement`      INT NOT NULL AUTO_INCREMENT,
  `libelle_departement` VARCHAR(250) NOT NULL,
  PRIMARY KEY (`id_departement`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departement` VALUES
(1,'Police judiciaire'),(2,'Services de sécurité publique'),
(3,'Police technique et scientifique'),(4,'Police des stupéfiants et des drogues'),
(5,'Police criminelle'),(6,'Direction de la transmission et des systèmes d''information'),
(7,'Direction des renseignements généraux'),
(8,'Direction de la formation et de l''École nationale de police'),
(9,'Direction de la surveillance du territoire'),(10,'Direction de l''identification judiciaire'),
(11,'Direction des unités d''intervention'),(12,'Direction du laboratoire central de la police'),
(13,'Direction du personnel de la Police nationale'),
(14,'Direction de la police économique et financière'),
(15,'Direction des services de santé de la Police nationale');

-- ---------- Comptes d'administration ----------

CREATE TABLE `utilisateur` (
  `id_utilisateur` INT NOT NULL AUTO_INCREMENT,
  `identifiant`    VARCHAR(60)  NOT NULL,
  `mot_de_passe`   VARCHAR(255) NOT NULL,
  `nom_complet`    VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `uk_identifiant` (`identifiant`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Compte de démonstration : admin / admin123 (à changer en production)
INSERT INTO `utilisateur` (`identifiant`,`mot_de_passe`,`nom_complet`) VALUES
('admin','$2y$10$y/hKxWBm0UTEMEzlwuAmpenPgMuuQhutf.CpPpWrqLYBwcdvCPhgi','Administrateur BSN');

-- ---------- Agents ----------

CREATE TABLE `agent` (
  `matricule_agent` INT NOT NULL AUTO_INCREMENT,
  `nom_agent`       VARCHAR(250) NOT NULL,
  `prenom_agent`    VARCHAR(250) NOT NULL,
  `date_nais`       DATE NOT NULL,
  `id_sexe`         INT NOT NULL,
  `taille`          INT NOT NULL,
  `nationalite`     VARCHAR(250) NOT NULL,
  `id_grade`        INT NOT NULL,
  `id_departement`  INT NOT NULL,
  `photo_agent`     VARCHAR(300) NOT NULL DEFAULT '',
  PRIMARY KEY (`matricule_agent`),
  KEY `id_departement` (`id_departement`),
  KEY `id_grade` (`id_grade`),
  KEY `id_sexe` (`id_sexe`),
  CONSTRAINT `agent_fk_dep`   FOREIGN KEY (`id_departement`) REFERENCES `departement` (`id_departement`),
  CONSTRAINT `agent_fk_grade` FOREIGN KEY (`id_grade`)       REFERENCES `grade` (`id_grade`),
  CONSTRAINT `agent_fk_sexe`  FOREIGN KEY (`id_sexe`)        REFERENCES `sexe` (`id_sexe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `agent` VALUES
(1,'Morel','Gilles','1990-06-25',2,187,'Française',8,5,''),
(2,'Koffi','Sidoine','1985-02-12',2,175,'Ivoirienne',5,4,''),
(3,'Adjovi','Jean-Michel','1982-07-19',2,182,'Béninoise',2,9,''),
(4,'Amani','Sarah','1994-12-01',1,165,'Ivoirienne',8,2,''),
(5,'Ndiaye','Moussa','1981-02-28',2,170,'Sénégalaise',5,5,'');

-- ---------- Prisonniers / personnes recherchées ----------

CREATE TABLE `prisonnier` (
  `matricule_prisonnier` INT NOT NULL AUTO_INCREMENT,
  `photo_prisonnier`     VARCHAR(250) NOT NULL DEFAULT '',
  `nom_prisonnier`       VARCHAR(250) NOT NULL,
  `prenom_prisonnier`    VARCHAR(250) NOT NULL,
  `date_nais`            DATE NOT NULL,
  `id_sexe`              INT NOT NULL,
  `taille`               INT NOT NULL COMMENT 'en cm',
  `nationalite`          VARCHAR(250) NOT NULL,
  `profession`           VARCHAR(250) NOT NULL,
  `date_entree`          DATE NULL,
  `id_statut`            INT NOT NULL,
  PRIMARY KEY (`matricule_prisonnier`),
  KEY `id_sexe` (`id_sexe`),
  KEY `id_statut` (`id_statut`),
  KEY `idx_nom` (`nom_prisonnier`),
  CONSTRAINT `prisonnier_fk_sexe`   FOREIGN KEY (`id_sexe`)   REFERENCES `sexe` (`id_sexe`),
  CONSTRAINT `prisonnier_fk_statut` FOREIGN KEY (`id_statut`) REFERENCES `statut` (`id_statut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `prisonnier` VALUES
(1,'','Ortega','Ramon','1979-12-01',2,172,'Colombienne','Transporteur','2019-12-02',3),
(2,'','Harrison','Derek','1979-07-19',2,180,'Américaine','Banquier','2021-02-14',3),
(3,'','Bourdin','Sabrina','1988-05-30',1,168,'Française','Vendeuse','2020-04-12',2),
(4,'','Dago','Albert','1978-04-12',2,175,'Ivoirienne','Commerçant',NULL,1),
(5,'','Kassa','Lionel','1998-12-15',2,183,'Ivoirienne','Mannequin',NULL,1),
(6,'','Mensah','Clarisse','1991-03-08',1,163,'Ghanéenne','Comptable',NULL,1);

CREATE TABLE `casier` (
  `id`                   INT NOT NULL AUTO_INCREMENT,
  `matricule_prisonnier` INT NOT NULL,
  `crime`                VARCHAR(750) NOT NULL,
  `date_jugement`        DATE NULL,
  PRIMARY KEY (`id`),
  KEY `matricule_prisonnier` (`matricule_prisonnier`),
  CONSTRAINT `casier_fk_prisonnier` FOREIGN KEY (`matricule_prisonnier`)
    REFERENCES `prisonnier` (`matricule_prisonnier`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `casier` (`matricule_prisonnier`,`crime`,`date_jugement`) VALUES
(1,'Trafic de stupéfiants','2019-10-14'),
(2,'Détournement de fonds','2020-12-05'),
(3,'Cambriolage','2018-12-12'),
(4,'Escroquerie en bande organisée',NULL),
(5,'Vol à main armée',NULL),
(5,'Recel',NULL),
(6,'Faux et usage de faux',NULL);

-- ---------- Plaintes ----------

CREATE TABLE `plainte` (
  `id_plainte`           INT NOT NULL AUTO_INCREMENT,
  `nom_plaignant`        VARCHAR(250) NOT NULL,
  `prenom_plaignant`     VARCHAR(250) NOT NULL,
  `date_nais`            DATE NOT NULL,
  `id_sexe`              INT NOT NULL,
  `nationalite`          VARCHAR(250) NOT NULL,
  `lieu_habitation`      VARCHAR(250) NOT NULL,
  `contact`              VARCHAR(20)  NOT NULL,
  `email`                VARCHAR(100) NOT NULL,
  `date_depot`           DATE NOT NULL,
  `titre_plainte`        VARCHAR(750) NOT NULL,
  `description`          TEXT NOT NULL,
  `destinataire_plainte` VARCHAR(500) NOT NULL,
  PRIMARY KEY (`id_plainte`),
  KEY `id_sexe` (`id_sexe`),
  CONSTRAINT `plainte_fk_sexe` FOREIGN KEY (`id_sexe`) REFERENCES `sexe` (`id_sexe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `plainte` (`nom_plaignant`,`prenom_plaignant`,`date_nais`,`id_sexe`,`nationalite`,`lieu_habitation`,`contact`,`email`,`date_depot`,`titre_plainte`,`description`,`destinataire_plainte`) VALUES
('Kouassi','Viviane','1993-04-25',1,'Ivoirienne','Koumassi','0700000001','viviane.k@exemple.ci','2023-10-11','Vol','Vol de bijoux à mon domicile pendant mon absence.','Inconnu'),
('Martin','Paul','1995-12-14',2,'Française','Plateau','0700000002','paul.martin@exemple.fr','2023-10-19','Faux documents','Falsification de documents et de signatures au sein de mon entreprise.','Inconnu'),
('Yao','Laure','1995-12-09',1,'Ivoirienne','Treichville','0700000003','laure.yao@exemple.ci','2023-09-03','Négligence','Négligence grave du personnel de sécurité d''un parking.','Société de gardiennage');

-- ---------- Informations (actualités publiques) ----------

CREATE TABLE `information` (
  `id_information`   INT NOT NULL AUTO_INCREMENT,
  `date_information` DATE NOT NULL,
  `titre`            VARCHAR(750) NOT NULL,
  `contenu`          TEXT NOT NULL,
  `image_info`       VARCHAR(300) NOT NULL DEFAULT '',
  PRIMARY KEY (`id_information`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `information` (`date_information`,`titre`,`contenu`,`image_info`) VALUES
('2023-10-02','Ouverture des concours de recrutement','Les inscriptions aux concours de gardien de la paix, d''officier et de commissaire sont ouvertes jusqu''au 6 novembre. Les dossiers se retirent dans tous les commissariats.',''),
('2023-10-10','Nouveau service de dépôt de plainte en ligne','Vous pouvez désormais déposer une plainte depuis la rubrique « Plaintes » de ce site. Un agent prendra contact avec vous sous 72 heures.',''),
('2023-10-18','Appel à témoins','Le Bureau de Sécurité Nationale lance un appel à témoins concernant les personnes figurant dans la rubrique « Wanted ». Toute information peut être transmise de façon anonyme.','');

SET FOREIGN_KEY_CHECKS = 1;
