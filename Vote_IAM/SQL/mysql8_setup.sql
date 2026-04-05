-- ================================================================
-- VOTEIAM - Base de Données MySQL 8.0
-- Script à exécuter: mysql -u root -p < database.sql
-- Ou copier dans MySQL 8.0 Command Line Client
-- ================================================================

-- ================================================================
-- 1. CRÉER LA BASE DE DONNÉES
-- ================================================================
DROP DATABASE IF EXISTS vote_iam;
CREATE DATABASE IF NOT EXISTS vote_iam
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE vote_iam;

-- ================================================================
-- 2. TABLE ETUDIANTS - Comptes des étudiants
-- ================================================================
CREATE TABLE etudiants (
    id_etudiant INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ID unique de l\'étudiant',
    prenom VARCHAR(255) NOT NULL COMMENT 'Prénom',
    nom VARCHAR(255) NOT NULL COMMENT 'Nom de famille',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email unique - clé de connexion',
    password VARCHAR(255) NOT NULL COMMENT 'Mot de passe hashé',
    statut_vote TINYINT(1) DEFAULT 0 COMMENT '0=Non voté, 1=A voté',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date d\'inscription automatique',
    
    -- Indexes pour performance
    INDEX idx_email (email),
    INDEX idx_statut_vote (statut_vote),
    INDEX idx_nom (nom)
) 
ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci
COMMENT='Table des étudiants inscrits au système de vote';

-- ================================================================
-- 3. TABLE CANDIDATS - Candidats disponibles
-- ================================================================
CREATE TABLE candidats (
    id_candidat INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ID unique du candidat',
    prenom VARCHAR(255) NOT NULL COMMENT 'Prénom du candidat',
    nom VARCHAR(255) NOT NULL COMMENT 'Nom du candidat',
    programme VARCHAR(255) NOT NULL COMMENT 'Programme/Plateforme électorale',
    photo VARCHAR(255) DEFAULT 'default.jpg' COMMENT 'Nom du fichier photo',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date d\'ajout du candidat',
    
    -- Indexes pour performance
    INDEX idx_nom (nom),
    INDEX idx_date_creation (date_creation)
) 
ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci
COMMENT='Table des candidats à l\'élection';

-- ================================================================
-- 4. TABLE VOTES - Enregistrement des votes
-- ================================================================
CREATE TABLE votes (
    id_vote INT AUTO_INCREMENT PRIMARY KEY COMMENT 'ID unique du vote',
    id_etudiant INT NOT NULL COMMENT 'ID de l\'étudiant qui vote',
    id_candidat INT NOT NULL COMMENT 'ID du candidat choisi',
    date_vote TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date/heure du vote',
    
    -- Contraintes de clés étrangères
    CONSTRAINT fk_votes_etudiant 
        FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_votes_candidat 
        FOREIGN KEY (id_candidat) REFERENCES candidats(id_candidat) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    
    -- Contrainte d'unicité: 1 vote par étudiant
    UNIQUE KEY uk_etudiant_vote (id_etudiant),
    
    -- Indexes pour performance
    INDEX idx_candidat (id_candidat),
    INDEX idx_date_vote (date_vote)
) 
ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci
COMMENT='Table d\'enregistrement des votes';

-- ================================================================
-- 5. INSÉRER LES CANDIDATS DE TEST
-- ================================================================
INSERT INTO candidats (prenom, nom, programme, photo) VALUES
('Alice', 'Martin', 'Développement durable et innovation technologique', 'default.jpg'),
('Bob', 'Dupont', 'Excellence académique et insertion professionnelle', 'default.jpg'),
('Carole', 'Bernard', 'Engagement étudiant et amélioration de la vie sociale', 'default.jpg'),
('David', 'Leclerc', 'Internationalisation et partenariats académiques', 'default.jpg');

-- ================================================================
-- 6. VÉRIFIER LES TABLES CRÉÉES
-- ================================================================
SHOW TABLES;
SHOW FULL COLUMNS FROM etudiants;
SHOW FULL COLUMNS FROM candidats;
SHOW FULL COLUMNS FROM votes;
SELECT COUNT(*) AS nombre_candidats FROM candidats;

-- ================================================================
-- FIN DU SCRIPT
-- ================================================================
-- Success! Toutes les tables ont été créées avec succès.
