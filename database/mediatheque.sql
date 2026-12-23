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

DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `ratings`;
DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `purchases`;
DROP TABLE IF EXISTS `subscriptions`;
DROP TABLE IF EXISTS `videos`;
DROP TABLE IF EXISTS `types`;
DROP TABLE IF EXISTS `topics`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Utilisateurs de la plateforme
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `mail` VARCHAR(255) NOT NULL,
  `pic` VARCHAR(255) DEFAULT NULL,
  `pass` VARCHAR(255) NOT NULL,
  `confirm_key` VARCHAR(10) DEFAULT NULL,
  `confirm` TINYINT(1) NOT NULL DEFAULT 0,
  `reset_key` VARCHAR(64) DEFAULT NULL,
  `reset_expires` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_utilisateurs_mail` (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Thématiques des vidéos
-- ------------------------------------------------------------
CREATE TABLE `topics` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `color` VARCHAR(7) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Formules d'abonnement
-- ------------------------------------------------------------
CREATE TABLE `types` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price` INT NOT NULL,
  `duration` INT NOT NULL,
  `trial` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Vidéos du catalogue
-- ------------------------------------------------------------
CREATE TABLE `videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `topic_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `free` TINYINT(1) NOT NULL DEFAULT 0,
  `link` VARCHAR(255) NOT NULL,
  `thumbnail` VARCHAR(255) NOT NULL,
  `price` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_videos_topic` (`topic_id`),
  CONSTRAINT `fk_videos_topic` FOREIGN KEY (`topic_id`)
    REFERENCES `topics` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Abonnements
-- ------------------------------------------------------------
CREATE TABLE `subscriptions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_trial` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_subscriptions_type` (`type_id`),
  KEY `fk_subscriptions_user` (`user_id`),
  CONSTRAINT `fk_subscriptions_type` FOREIGN KEY (`type_id`)
    REFERENCES `types` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_subscriptions_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Achats de vidéos à l'unité
-- ------------------------------------------------------------
CREATE TABLE `purchases` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `video_id` INT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_purchases_user_video` (`user_id`, `video_id`),
  KEY `fk_purchases_video` (`video_id`),
  CONSTRAINT `fk_purchases_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_purchases_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Commentaires sur les vidéos
-- ------------------------------------------------------------
CREATE TABLE `comments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `video_id` INT UNSIGNED NOT NULL,
  `comment` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_comments_user` (`user_id`),
  KEY `fk_comments_video` (`video_id`),
  CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comments_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Notes (1 à 5) laissées par les utilisateurs
-- ------------------------------------------------------------
CREATE TABLE `ratings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `video_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `rate` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ratings_video_user` (`video_id`, `user_id`),
  KEY `fk_ratings_user` (`user_id`),
  CONSTRAINT `fk_ratings_video` FOREIGN KEY (`video_id`)
    REFERENCES `videos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ratings_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Historique des paiements (paiement CB simulé, aucune donnée
-- bancaire n'est stockée)
-- ------------------------------------------------------------
CREATE TABLE `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference` VARCHAR(64) NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `amount` INT NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'EUR',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payer_email` VARCHAR(255) NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payments_user` (`user_id`),
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Données de démonstration
-- ============================================================

INSERT INTO `topics` (`name`, `color`) VALUES
  ('Musique', '#8b5cf6'),
  ('Films', '#f59e0b'),
  ('Séries', '#10b981'),
  ('Documentaires', '#3b82f6'),
  ('Concerts', '#ec4899');

INSERT INTO `types` (`name`, `description`, `price`, `duration`, `trial`) VALUES
  ('Mensuel', 'Accès illimité à tout le catalogue pendant 30 jours, essai gratuit de 7 jours inclus.', 10, 30, 7),
  ('Annuel', 'Accès illimité à tout le catalogue pendant 365 jours, deux mois offers.', 100, 365, 0);

INSERT INTO `videos` (`title`, `description`, `topic_id`, `created_at`, `free`, `link`, `thumbnail`, `price`) VALUES
  ('Ludens — BMTH', 'Le clip Ludens de BMTH, à découvrir sans modération.', 1, '2025-08-18 09:30:50', 1, 'B9wvTuDC-H0', 'fichiers/ludens.svg', 10),
  ('Throne — BMTH', 'Throne, la power ballad de BMTH. Disponible à l''achat à l''unité.', 1, '2025-08-18 13:30:50', 0, 'Ow_qI_F2ZJI', 'fichiers/throne.svg', 10),
  ('Big Buck Bunny — Court métrage', 'Le célèbre court métrage open source de Blender Foundation.', 2, '2025-09-02 10:00:00', 1, 'aqz-KE-bpKQ', 'fichiers/big-buck-bunny.svg', 0),
  ('Planète Sauvage — Épisode 1', 'Une immersion dans les derniers territoires inexplorés de la planète.', 4, '2025-09-14 18:45:00', 0, 'ScMzIvxBSi4', 'fichiers/planete-sauvage.svg', 15),
  ('Live Session — Acoustic', 'Une session acoustique enregistrée en public devant un public conquis.', 5, '2025-10-01 20:15:00', 1, 'eKFTSSKCzWA', 'fichiers/live-session.svg', 0),
  ('The Last Show — Bande-annonce', 'La bande-annonce officielle de la série la plus attendue de la saison.', 3, '2025-10-12 08:00:00', 0, 'YE7VzlLtp-4', 'fichiers/the-last-show.svg', 5);

-- Compte de démonstration : pseudo `camille_demo`, mot de passe `demo1234`
INSERT INTO `users` (`name`, `first_name`, `username`, `mail`, `pass`, `confirm`, `created_at`) VALUES
  ('Martin', 'Camille', 'camille_demo', 'demo@dontatune.local', '$2b$12$qmsMRsf3sRn3cUGgIqnGn.glZNF89NNsJsAxDO3svqFp18SEM2Pmi', 1, '2025-08-18 10:56:10');

-- Un achat + son paiement + un commentaire + une note pour illustrer le profil
INSERT INTO `purchases` (`user_id`, `video_id`, `created_at`) VALUES
  (1, 2, '2025-08-18 13:51:13');

INSERT INTO `payments` (`reference`, `status`, `amount`, `currency`, `payer_email`, `user_id`, `created_at`) VALUES
  ('DEMO-0001', 'approved', 10, 'EUR', 'demo@dontatune.local', 1, '2025-08-18 13:51:13');

INSERT INTO `comments` (`user_id`, `video_id`, `comment`, `created_at`) VALUES
  (1, 2, 'Une superbe prestation, à réécouter sans modération !', '2025-08-18 13:55:30');

INSERT INTO `ratings` (`video_id`, `user_id`, `rate`) VALUES
  (2, 1, 5);
