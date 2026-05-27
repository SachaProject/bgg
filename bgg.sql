-- Schéma de base de données pour le projet BGG (marketplace de jeux de société)
-- Préfixe des tables : bgg_
-- Charset : utf8mb4

CREATE TABLE IF NOT EXISTS `bgg_user` (
    `num`           INT AUTO_INCREMENT PRIMARY KEY,
    `pseudo`        VARCHAR(50)  NOT NULL UNIQUE,
    `mdp`           VARCHAR(255) NOT NULL,
    `tsDerniereCx`  DATETIME     DEFAULT NULL,
    `super`         TINYINT(1)   NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bgg_jeux` (
    `id_jeux`     INT           PRIMARY KEY COMMENT 'Id BoardGameGeek (xmlapi2)',
    `libelle`     VARCHAR(255)  NOT NULL,
    `image`       VARCHAR(500)  DEFAULT NULL,
    `description` TEXT          DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bgg_vente` (
    `num`     INT          NOT NULL,
    `id_jeux` INT          NOT NULL,
    `prix`    DECIMAL(8,2) NOT NULL,
    `etat`    VARCHAR(100) NOT NULL,
    PRIMARY KEY (`num`, `id_jeux`),
    FOREIGN KEY (`num`)     REFERENCES `bgg_user`(`num`) ON DELETE CASCADE,
    FOREIGN KEY (`id_jeux`) REFERENCES `bgg_jeux`(`id_jeux`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Un superviseur de démonstration (mot de passe à hacher en production)
-- INSERT INTO bgg_user (pseudo, mdp, super) VALUES ('admin', 'CHANGE_ME', 1);
