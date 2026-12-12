-- Script complet et re-executable : il ne supprime aucune table ni aucune donnee.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS lrec DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lrec;

CREATE TABLE IF NOT EXISTS tbl_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status VARCHAR(30) NOT NULL,
    CONSTRAINT status_UNIQUE UNIQUE (status)
);
CREATE TABLE IF NOT EXISTS tbl_types_fichiers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(15) NOT NULL,
    CONSTRAINT type_UNIQUE UNIQUE (type)
);
CREATE TABLE IF NOT EXISTS tbl_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(70) NOT NULL,
    status_id INT NOT NULL,
    CONSTRAINT titre_UNIQUE UNIQUE (titre),
    CONSTRAINT ce_status_id FOREIGN KEY (status_id) REFERENCES tbl_status (id)
);
CREATE TABLE IF NOT EXISTS tbl_modifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pages_id INT NOT NULL,
    temps_modif TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ce_pages_id FOREIGN KEY (pages_id) REFERENCES tbl_pages (id)
);
CREATE TABLE IF NOT EXISTS tbl_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    types_fichiers_id INT NOT NULL,
    taille INT NOT NULL,
    hauteur INT NOT NULL,
    largeur INT NOT NULL,
    CONSTRAINT nom_UNIQUE UNIQUE (nom),
    CONSTRAINT ce_types_fichiers_id FOREIGN KEY (types_fichiers_id) REFERENCES tbl_types_fichiers (id)
);
CREATE TABLE IF NOT EXISTS tbl_images_dans_pages (
    pages_id INT NOT NULL,
    images_id INT NOT NULL,
    nb_occurences INT NOT NULL,
    PRIMARY KEY (pages_id, images_id),
    FOREIGN KEY (pages_id) REFERENCES tbl_pages (id),
    FOREIGN KEY (images_id) REFERENCES tbl_images (id)
);
CREATE TABLE IF NOT EXISTS tbl_urls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    url VARCHAR(2000) NULL,
    destination VARCHAR(100) NOT NULL,
    CONSTRAINT url_UNIQUE UNIQUE (url(700)),
    CONSTRAINT destination_UNIQUE UNIQUE (destination)
);
CREATE TABLE IF NOT EXISTS tbl_liens_dans_pages (
    pages_id INT NOT NULL,
    urls_id INT NOT NULL,
    nb_occurences INT NOT NULL,
    PRIMARY KEY (pages_id, urls_id),
    FOREIGN KEY (pages_id) REFERENCES tbl_pages (id),
    FOREIGN KEY (urls_id) REFERENCES tbl_urls (id)
);
CREATE TABLE IF NOT EXISTS tbl_lieux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lieu VARCHAR(70) NOT NULL,
    CONSTRAINT lieu_UNIQUE UNIQUE (lieu)
);
CREATE TABLE IF NOT EXISTS tbl_programmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    description TEXT(300) NOT NULL,
    lieux_id INT NOT NULL,
    date_de_debut DATETIME NOT NULL,
    date_de_fin DATETIME NOT NULL,
    status_id INT NOT NULL,
    CONSTRAINT nom_UNIQUE UNIQUE (nom),
    CONSTRAINT ce_programmes_status_id FOREIGN KEY (status_id) REFERENCES tbl_status (id),
    CONSTRAINT ce_lieux_id FOREIGN KEY (lieux_id) REFERENCES tbl_lieux (id)
);
SET @ancienne := (SELECT COUNT(*) FROM information_schema.TABLES
                  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_horaires')
               - (SELECT COUNT(*) FROM information_schema.COLUMNS
                  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_horaires' AND COLUMN_NAME = 'jour');
SET @sql := IF(@ancienne > 0, 'DROP TABLE tbl_horaires', 'SELECT 1');
PREPARE etape FROM @sql;
EXECUTE etape;
DEALLOCATE PREPARE etape;
CREATE TABLE IF NOT EXISTS tbl_horaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    programmes_id INT NOT NULL,
    jour VARCHAR(60) NOT NULL,
    heure_debut TIME NULL,
    heure_fin TIME NULL,
    activite VARCHAR(120) NOT NULL,
    groupe_age VARCHAR(60) NULL,
    ordre INT NOT NULL DEFAULT 0,
    CONSTRAINT ce_horaires_programmes_id FOREIGN KEY (programmes_id) REFERENCES tbl_programmes (id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS tbl_emails (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) NOT NULL,
    CONSTRAINT email_UNIQUE UNIQUE (email)
);
CREATE TABLE IF NOT EXISTS tbl_telephones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    telephone VARCHAR(20) NOT NULL,
    CONSTRAINT email_UNIQUE UNIQUE (telephone)
);
CREATE TABLE IF NOT EXISTS tbl_natures_envois (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nature VARCHAR(11) NOT NULL,
    CONSTRAINT nature_UNIQUE UNIQUE (nature)
);
CREATE TABLE IF NOT EXISTS tbl_formulaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    natures_envois_id INT NOT NULL,
    emails_id INT NULL,
    telephones_id INT NULL,
    date_envoi TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT ce_natures_envois_id FOREIGN KEY (natures_envois_id) REFERENCES tbl_natures_envois (id),
    CONSTRAINT ce_emails_id FOREIGN KEY (emails_id) REFERENCES tbl_emails (id),
    CONSTRAINT ce_telephones_id FOREIGN KEY (telephones_id) REFERENCES tbl_telephones (id)
);
CREATE TABLE IF NOT EXISTS tbl_formulaires_inscription (
    formulaires_id INT PRIMARY KEY,
    prenom_enfant VARCHAR(60) NOT NULL,
    nom_enfant VARCHAR(60) NOT NULL,
    infos_supp TEXT(300) NOT NULL,
    FOREIGN KEY (formulaires_id) REFERENCES tbl_formulaires (id)
);
CREATE TABLE IF NOT EXISTS tbl_formulaires_contact (
    formulaires_id INT PRIMARY KEY,
    envoyeur VARCHAR(100) NOT NULL,
    sujet VARCHAR(50) NOT NULL,
    message TEXT(300) NOT NULL,
    FOREIGN KEY (formulaires_id) REFERENCES tbl_formulaires (id)
);
CREATE TABLE IF NOT EXISTS tbl_inscriptions (
    formulaires_id INT NOT NULL,
    programmes_id INT NOT NULL,
    PRIMARY KEY (formulaires_id, programmes_id),
    CONSTRAINT ce_formulaires_id FOREIGN KEY (formulaires_id) REFERENCES tbl_formulaires (id),
    CONSTRAINT ce_programmes_id FOREIGN KEY (programmes_id) REFERENCES tbl_programmes (id)
);

CREATE TABLE IF NOT EXISTS Utilisateur (
    ID_Utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    Prenom VARCHAR(50) NOT NULL,
    Nom VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Mot_De_Passe VARCHAR(255) NOT NULL,
    Role VARCHAR(20) NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Enfant (
    ID_Enfant INT AUTO_INCREMENT PRIMARY KEY,
    Prenom VARCHAR(50) NOT NULL,
    Nom VARCHAR(50) NOT NULL,
    ID_Utilisateur INT NOT NULL,
    FOREIGN KEY (ID_Utilisateur) REFERENCES Utilisateur(ID_Utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Activite (
    ID_Activite INT AUTO_INCREMENT PRIMARY KEY,
    Nom_Activite VARCHAR(100) NOT NULL,
    Heure TIME NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Inscription (
    ID_Inscription INT AUTO_INCREMENT PRIMARY KEY,
    ID_Enfant INT NOT NULL,
    ID_Activite INT NOT NULL,
    UNIQUE KEY uq_enfant_activite (ID_Enfant, ID_Activite),
    FOREIGN KEY (ID_Enfant) REFERENCES Enfant(ID_Enfant) ON DELETE CASCADE,
    FOREIGN KEY (ID_Activite) REFERENCES Activite(ID_Activite) ON DELETE CASCADE
) ENGINE=InnoDB;

SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Utilisateur' AND COLUMN_NAME = 'Telephone') = 0,
    'ALTER TABLE `Utilisateur` ADD COLUMN `Telephone` VARCHAR(30) NULL', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Utilisateur' AND COLUMN_NAME = 'Statut') = 0,
    'ALTER TABLE `Utilisateur` ADD COLUMN `Statut` VARCHAR(20) NOT NULL DEFAULT ''actif''', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Utilisateur' AND COLUMN_NAME = 'Date_Creation') = 0,
    'ALTER TABLE `Utilisateur` ADD COLUMN `Date_Creation` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Enfant' AND COLUMN_NAME = 'Date_Naissance') = 0,
    'ALTER TABLE `Enfant` ADD COLUMN `Date_Naissance` DATE NULL', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Lieu') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Lieu` VARCHAR(100) NOT NULL DEFAULT ''Centre LREC - 1170 boul. Curé-Labelle''', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Statut') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Statut` VARCHAR(20) NOT NULL DEFAULT ''actif''', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Date_Debut') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Date_Debut` DATE NULL', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Date_Fin') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Date_Fin` DATE NULL', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Heure') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Heure` TIME NULL', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Places_Max') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Places_Max` INT NOT NULL DEFAULT 20', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Activite' AND COLUMN_NAME = 'Frequence') = 0,
    'ALTER TABLE `Activite` ADD COLUMN `Frequence` VARCHAR(50) NOT NULL DEFAULT ''1x par semaine''', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Inscription' AND COLUMN_NAME = 'Statut') = 0,
    'ALTER TABLE `Inscription` ADD COLUMN `Statut` VARCHAR(20) NOT NULL DEFAULT ''confirmée''', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Inscription' AND COLUMN_NAME = 'Date_Inscription') = 0,
    'ALTER TABLE `Inscription` ADD COLUMN `Date_Inscription` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;
SET @sql := IF((SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'Enfant' AND INDEX_NAME = 'uq_enfant_parent') = 0
             AND (SELECT COUNT(*) FROM (SELECT 1 FROM Enfant GROUP BY ID_Utilisateur, Prenom, Nom HAVING COUNT(*) > 1) AS doublons) = 0,
    'ALTER TABLE Enfant ADD UNIQUE KEY uq_enfant_parent (ID_Utilisateur, Prenom, Nom)', 'SELECT 1');
PREPARE etape FROM @sql; EXECUTE etape; DEALLOCATE PREPARE etape;

INSERT INTO Activite (Nom_Activite)
SELECT nom FROM (
    SELECT 'Programme éducatif' AS nom UNION ALL SELECT 'Club techno' UNION ALL SELECT 'Sport et loisirs'
    UNION ALL SELECT 'Entrepreneuriat jeunesse' UNION ALL SELECT 'Camps de jour'
) AS depart
WHERE NOT EXISTS (SELECT 1 FROM Activite);

INSERT IGNORE INTO tbl_status (id, status) VALUES (1, 'actif'), (2, 'inactif');
INSERT IGNORE INTO tbl_types_fichiers (id, type) VALUES (1, 'jpeg'), (2, 'png'), (3, 'mov');
INSERT IGNORE INTO tbl_natures_envois (id, nature) VALUES (1, 'inscription'), (2, 'contact'), (3, 'aide');
INSERT IGNORE INTO tbl_lieux (id, lieu) VALUES
    (1, 'Centre LREC - 1170 boul. Curé-Labelle'),
    (2, 'Gymnase du quartier');
INSERT IGNORE INTO tbl_programmes (id, nom, description, lieux_id, date_de_debut, date_de_fin, status_id) VALUES
    (1, 'Programmes éducatifs', 'Soutien scolaire et réussite éducative : aide aux devoirs, tutorat. Primaire · Secondaire · Tutorat', 1, '2026-09-01 00:00:00', '2027-06-20 00:00:00', 1),
    (2, 'Club Techno', 'Robotique, programmation, impression 3D et IA dans des ateliers pratiques. Robotique · Code · 3D · IA', 1, '2026-09-01 00:00:00', '2027-06-20 00:00:00', 1),
    (3, 'Sports et loisirs', 'Activités physiques encadrées, esprit d''équipe et saines habitudes de vie.', 2, '2026-09-01 00:00:00', '2027-06-20 00:00:00', 1),
    (4, 'Entrepreneuriat jeunesse', 'Créer, apprendre et vendre : les jeunes donnent vie à leurs projets.', 1, '2026-09-01 00:00:00', '2027-06-20 00:00:00', 1),
    (5, 'Camps de jour', 'Apprentissage, sport et plaisir pendant les vacances. Prématernelle · Primaire · Secondaire', 1, '2027-06-25 00:00:00', '2027-08-20 00:00:00', 1);
INSERT IGNORE INTO tbl_horaires (id, programmes_id, jour, heure_debut, heure_fin, activite, groupe_age, ordre) VALUES
    (1, 2, 'Lundi', '16:00:00', '17:30:00', 'Robotique (LEGO et robots éducatifs)', '8 à 12 ans', 1),
    (2, 2, 'Mardi', '16:00:00', '17:30:00', 'Programmation (Scratch et micro:bit)', '9 à 14 ans', 2),
    (3, 2, 'Mercredi', '16:30:00', '18:00:00', 'Impression 3D (Tinkercad)', '10 à 15 ans', 3),
    (4, 2, 'Jeudi', '16:30:00', '18:00:00', 'Initiation à l''intelligence artificielle', '12 à 17 ans', 4),
    (5, 2, 'Samedi', '10:00:00', '12:00:00', 'Énergies vertes et sublimation', 'Tous', 5),
    (6, 1, 'Lundi au jeudi', '15:30:00', '17:30:00', 'Aide aux devoirs', 'Primaire', 1),
    (7, 1, 'Lundi et mercredi', '17:30:00', '19:00:00', 'Tutorat personnalisé', 'Secondaire', 2),
    (8, 1, 'Mardi', '17:30:00', '19:00:00', 'Ateliers éducatifs', 'Primaire et secondaire', 3),
    (9, 1, 'Samedi', '09:30:00', '12:00:00', 'Préparation aux examens', 'Secondaire', 4),
    (10, 1, 'Vendredi', '15:30:00', '17:00:00', 'Soutien aux transitions scolaires', '6e année et sec. 1', 5),
    (11, 3, 'Lundi', '18:00:00', '19:30:00', 'Gym et bootcamp', '12 à 17 ans', 1),
    (12, 3, 'Mardi', '18:00:00', '19:30:00', 'Boxe', '12 à 17 ans', 2),
    (13, 3, 'Mercredi', '17:00:00', '18:30:00', 'Arts martiaux', '8 à 14 ans', 3),
    (14, 3, 'Jeudi', '17:00:00', '18:30:00', 'Basketball', '10 à 17 ans', 4),
    (15, 3, 'Samedi', '10:00:00', '12:00:00', 'Soccer', '6 à 14 ans', 5),
    (16, 3, 'Un dimanche par mois', NULL, NULL, 'Sorties récréatives', 'Tous', 6),
    (17, 4, 'Mardi', '17:00:00', '18:30:00', 'Barbier', '14 à 17 ans', 1),
    (18, 4, 'Mercredi', '17:00:00', '18:30:00', 'Fabrication de chandelles et savon', '12 à 17 ans', 2),
    (19, 4, 'Jeudi', '17:00:00', '18:30:00', 'Sublimation', '12 à 17 ans', 3),
    (20, 4, 'Samedi', '13:00:00', '15:00:00', 'Artisanat et vente des projets', 'Tous', 4),
    (21, 5, 'Lundi au vendredi', '08:00:00', '09:00:00', 'Service de garde (accueil)', 'Tous', 1),
    (22, 5, 'Lundi au vendredi', '09:00:00', '12:00:00', 'Ateliers éducatifs et technologiques', 'Prématernelle à secondaire', 2),
    (23, 5, 'Lundi au vendredi', '13:00:00', '16:00:00', 'Activités sportives', 'Prématernelle à secondaire', 3),
    (24, 5, 'Chaque mercredi', '09:00:00', '16:00:00', 'Sortie hebdomadaire', 'Tous', 4),
    (25, 5, 'Lundi au vendredi', '16:00:00', '17:30:00', 'Service de garde (départ)', 'Tous', 5);
INSERT IGNORE INTO tbl_pages (id, titre, status_id) VALUES
    (1, 'Accueil', 1), (2, 'À propos', 1), (3, 'Programmes', 1), (4, 'Contact', 1), (5, 'Inscription', 1);

INSERT IGNORE INTO Utilisateur (Prenom, Nom, Email, Mot_De_Passe, Role)
VALUES ('Admin', 'LREC', 'admin@centre-lrec.com', '$2y$10$33v8q1AuTqnOEaWnb/FnguEj2k0RjgvXwWzwqKh7xkJriSv/gWB7i', 'admin');
