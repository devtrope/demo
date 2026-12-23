-- ============================================================
-- DON'T ATUNE - Médiathèque
-- Schéma de base de données (MariaDB / MySQL 8+)
--
-- Les noms de tables suivent la convention du framework Ludens :
-- nom de l'entité en minuscules suivi d'un "s"
-- (Utilisateur -> utilisateurs, Video -> videos, ...).
-- ============================================================

CREATE DATABASE IF NOT EXISTS `mediatheque`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mediatheque`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `paiements`;
DROP TABLE IF EXISTS `notes`;
DROP TABLE IF EXISTS `commentaires`;
DROP TABLE IF EXISTS `achats`;
DROP TABLE IF EXISTS `abonnements`;
DROP TABLE IF EXISTS `videos`;
DROP TABLE IF EXISTS `formules`;
DROP TABLE IF EXISTS `themes`;
DROP TABLE IF EXISTS `utilisateurs`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Utilisateurs de la plateforme
-- ------------------------------------------------------------
CREATE TABLE `utilisateurs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `pseudo` VARCHAR(50) NOT NULL,
  `date_creation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `mail` VARCHAR(255) NOT NULL,
  `pic` VARCHAR(255) DEFAULT NULL,
  `pass` VARCHAR(255) NOT NULL,
  `confirm_key` VARCHAR(10) DEFAULT NULL,
  `confirm` TINYINT(1) NOT NULL DEFAULT 0,
  `reset_key` VARCHAR(64) DEFAULT NULL,
  `reset_expires` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_utilisateurs_pseudo` (`pseudo`),
  UNIQUE KEY `uq_utilisateurs_mail` (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Thématiques des vidéos
-- ------------------------------------------------------------
CREATE TABLE `themes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `couleur` VARCHAR(7) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Formules d'abonnement
-- ------------------------------------------------------------
CREATE TABLE `formules` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `prix` INT NOT NULL,
  `duree_jours` INT NOT NULL,
  `essai_jours` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Vidéos du catalogue
-- ------------------------------------------------------------
CREATE TABLE `videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `theme_id` INT UNSIGNED NOT NULL,
  `date_ajout` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `gratuite` TINYINT(1) NOT NULL DEFAULT 0,
  `lien` VARCHAR(255) NOT NULL,
  `miniature` VARCHAR(255) NOT NULL,
  `prix` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_videos_theme` (`theme_id`),
  CONSTRAINT `fk_videos_theme` FOREIGN KEY (`theme_id`)
    REFERENCES `themes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Abonnements
-- ------------------------------------------------------------
CREATE TABLE `abonnements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `formule_id` INT UNSIGNED NOT NULL,
  `utilisateur_id` INT UNSIGNED NOT NULL,
  `date_souscription` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `actif` TINYINT(1) NOT NULL DEFAULT 1,
  `est_essai` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_abonnements_formule` (`formule_id`),
  KEY `fk_abonnements_utilisateur` (`utilisateur_id`),
  CONSTRAINT `fk_abonnements_formule` FOREIGN KEY (`formule_id`)
    REFERENCES `formules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_abonnements_utilisateur` FOREIGN KEY (`utilisateur_id`)
    REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Achats de vidéos à l'unité
-- ------------------------------------------------------------
CREATE TABLE `achats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `utilisateur_id` INT UNSIGNED NOT NULL,
  `video_id` INT UNSIGNED NOT NULL,
  `date_achat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_achats_user_video` (`utilisateur_id`, `video_id`),
  KEY `fk_achats_video` (`video_id`),
  CONSTRAINT `fk_achats_utilisateur` FOREIGN KEY (`utilisateur_id`)
    REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_achats_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Commentaires sur les vidéos
-- ------------------------------------------------------------
CREATE TABLE `commentaires` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `utilisateur_id` INT UNSIGNED NOT NULL,
  `video_id` INT UNSIGNED NOT NULL,
  `commentaire` TEXT NOT NULL,
  `date_commentaire` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_commentaires_utilisateur` (`utilisateur_id`),
  KEY `fk_commentaires_video` (`video_id`),
  CONSTRAINT `fk_commentaires_utilisateur` FOREIGN KEY (`utilisateur_id`)
    REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_commentaires_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Notes (1 à 5) laissées par les utilisateurs
-- ------------------------------------------------------------
CREATE TABLE `notes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `video_id` INT UNSIGNED NOT NULL,
  `utilisateur_id` INT UNSIGNED NOT NULL,
  `note` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_notes_video_user` (`video_id`, `utilisateur_id`),
  KEY `fk_notes_utilisateur` (`utilisateur_id`),
  CONSTRAINT `fk_notes_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notes_utilisateur` FOREIGN KEY (`utilisateur_id`)
    REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Historique des paiements (paiement CB simulé, aucune donnée
-- bancaire n'est stockée)
-- ------------------------------------------------------------
CREATE TABLE `paiements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference` VARCHAR(64) NOT NULL,
  `statut` VARCHAR(50) NOT NULL,
  `montant` INT NOT NULL,
  `devise` CHAR(3) NOT NULL DEFAULT 'EUR',
  `date_paiement` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payer_email` VARCHAR(255) NOT NULL,
  `utilisateur_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_paiements_utilisateur` (`utilisateur_id`),
  CONSTRAINT `fk_paiements_utilisateur` FOREIGN KEY (`utilisateur_id`)
    REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Données de démonstration
-- ============================================================

INSERT INTO `themes` (`nom`, `couleur`) VALUES
  ('Musique', '#8b5cf6'),
  ('Films', '#f59e0b'),
  ('Séries', '#10b981'),
  ('Documentaires', '#3b82f6'),
  ('Concerts', '#ec4899');

INSERT INTO `formules` (`nom`, `description`, `prix`, `duree_jours`, `essai_jours`) VALUES
  ('Mensuel', 'Accès illimité à tout le catalogue pendant 30 jours, essai gratuit de 7 jours inclus.', 10, 30, 7),
  ('Annuel', 'Accès illimité à tout le catalogue pendant 365 jours, deux mois offers.', 100, 365, 0);

INSERT INTO `videos` (`titre`, `description`, `theme_id`, `date_ajout`, `gratuite`, `lien`, `miniature`, `prix`) VALUES
  ('Ludens — BMTH', 'Le clip Ludens de BMTH, à découvrir sans modération.', 1, '2025-08-18 09:30:50', 1, 'B9wvTuDC-H0', 'fichiers/ludens.svg', 10),
  ('Throne — BMTH', 'Throne, la power ballad de BMTH. Disponible à l''achat à l''unité.', 1, '2025-08-18 13:30:50', 0, 'Ow_qI_F2ZJI', 'fichiers/throne.svg', 10),
  ('Big Buck Bunny — Court métrage', 'Le célèbre court métrage open source de Blender Foundation.', 2, '2025-09-02 10:00:00', 1, 'aqz-KE-bpKQ', 'fichiers/big-buck-bunny.svg', 0),
  ('Planète Sauvage — Épisode 1', 'Une immersion dans les derniers territoires inexplorés de la planète.', 4, '2025-09-14 18:45:00', 0, 'ScMzIvxBSi4', 'fichiers/planete-sauvage.svg', 15),
  ('Live Session — Acoustic', 'Une session acoustique enregistrée en public devant un public conquis.', 5, '2025-10-01 20:15:00', 1, 'eKFTSSKCzWA', 'fichiers/live-session.svg', 0),
  ('The Last Show — Bande-annonce', 'La bande-annonce officielle de la série la plus attendue de la saison.', 3, '2025-10-12 08:00:00', 0, 'YE7VzlLtp-4', 'fichiers/the-last-show.svg', 5);

-- Compte de démonstration : pseudo `camille_demo`, mot de passe `demo1234`
INSERT INTO `utilisateurs` (`nom`, `prenom`, `pseudo`, `mail`, `pass`, `confirm`, `date_creation`) VALUES
  ('Martin', 'Camille', 'camille_demo', 'demo@dontatune.local', '$2b$12$qmsMRsf3sRn3cUGgIqnGn.glZNF89NNsJsAxDO3svqFp18SEM2Pmi', 1, '2025-08-18 10:56:10');

-- Un achat + son paiement + un commentaire + une note pour illustrer le profil
INSERT INTO `achats` (`utilisateur_id`, `video_id`, `date_achat`) VALUES
  (1, 2, '2025-08-18 13:51:13');

INSERT INTO `paiements` (`reference`, `statut`, `montant`, `devise`, `payer_email`, `utilisateur_id`, `date_paiement`) VALUES
  ('DEMO-0001', 'approved', 10, 'EUR', 'demo@dontatune.local', 1, '2025-08-18 13:51:13');

INSERT INTO `commentaires` (`utilisateur_id`, `video_id`, `commentaire`, `date_commentaire`) VALUES
  (1, 2, 'Une superbe prestation, à réécouter sans modération !', '2025-08-18 13:55:30');

INSERT INTO `notes` (`video_id`, `utilisateur_id`, `note`) VALUES
  (2, 1, 5);
