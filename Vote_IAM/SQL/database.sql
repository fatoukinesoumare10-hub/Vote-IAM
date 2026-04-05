-- ========================================
-- VOTEIAM - Base de Données
-- Copier-coller ce code dans phpMyAdmin
-- ========================================

CREATE DATABASE IF NOT EXISTS vote_iam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vote_iam;

-- Table ETUDIANTS
CREATE TABLE IF NOT EXISTS etudiants (
    id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    statut_vote TINYINT DEFAULT 0,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table CANDIDATS
CREATE TABLE IF NOT EXISTS candidats (
    id_candidat INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    programme VARCHAR(255) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    INDEX idx_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table VOTES
CREATE TABLE IF NOT EXISTS votes (
    id_vote INT AUTO_INCREMENT PRIMARY KEY,
    id_etudiant INT NOT NULL,
    id_candidat INT NOT NULL,
    date_vote TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant) ON DELETE CASCADE,
    FOREIGN KEY (id_candidat) REFERENCES candidats(id_candidat) ON DELETE CASCADE,
    UNIQUE KEY unique_vote (id_etudiant),
    INDEX idx_candidat (id_candidat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insérer les candidats de test
INSERT IGNORE INTO candidats (prenom, nom, programme, photo) VALUES
('Alice', 'Martin', 'Développement durable et innovation', 'default.jpg'),
('Bob', 'Dupont', 'Excellence académique et insertion', 'default.jpg'),
('Carole', 'Bernard', 'Engagement étudiant et vie sociale', 'default.jpg'),
('David', 'Leclerc', 'Internationalisation et partenariats', 'default.jpg');
