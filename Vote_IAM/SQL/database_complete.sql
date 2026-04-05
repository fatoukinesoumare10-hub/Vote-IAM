-- ========================================================
-- VOTEIAM - Système de Vote en Ligne
-- Script de création de la base de données
-- À copier-coller dans phpMyAdmin SQL tab
-- ========================================================

-- 1. CRÉER LA BASE DE DONNÉES
CREATE DATABASE IF NOT EXISTS vote_iam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vote_iam;

-- ========================================================
-- TABLE: ETUDIANTS
-- Stocke les informations des étudiants inscrits
-- ========================================================
CREATE TABLE IF NOT EXISTS etudiants (
    id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(255) NOT NULL COMMENT 'Prénom de l\'étudiant',
    nom VARCHAR(255) NOT NULL COMMENT 'Nom de l\'étudiant',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email unique pour se connecter',
    password VARCHAR(255) NOT NULL COMMENT 'Mot de passe hachéisé',
    statut_vote TINYINT DEFAULT 0 COMMENT '0=N\'a pas voté, 1=A voté',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date d\'inscription',
    INDEX idx_email (email),
    INDEX idx_statut_vote (statut_vote)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- TABLE: CANDIDATS
-- Stocke les informations des candidats
-- ========================================================
CREATE TABLE IF NOT EXISTS candidats (
    id_candidat INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(255) NOT NULL COMMENT 'Prénom du candidat',
    nom VARCHAR(255) NOT NULL COMMENT 'Nom du candidat',
    programme VARCHAR(255) NOT NULL COMMENT 'Plateforme/Programme du candidat',
    photo VARCHAR(255) DEFAULT 'default.jpg' COMMENT 'Nom du fichier photo',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date d\'ajout du candidat',
    INDEX idx_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- TABLE: VOTES
-- Enregistre chaque vote effectué
-- ========================================================
CREATE TABLE IF NOT EXISTS votes (
    id_vote INT AUTO_INCREMENT PRIMARY KEY,
    id_etudiant INT NOT NULL COMMENT 'ID de l\'étudiant qui a voté',
    id_candidat INT NOT NULL COMMENT 'ID du candidat choisi',
    date_vote TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date et heure du vote',
    
    FOREIGN KEY (id_etudiant) REFERENCES etudiants(id_etudiant) ON DELETE CASCADE,
    FOREIGN KEY (id_candidat) REFERENCES candidats(id_candidat) ON DELETE CASCADE,
    
    UNIQUE KEY unique_vote (id_etudiant) COMMENT 'Garantit 1 vote par étudiant',
    INDEX idx_candidat (id_candidat),
    INDEX idx_date_vote (date_vote)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- INSÉRER LES CANDIDATS DE TEST (Optionnel)
-- ========================================================
INSERT IGNORE INTO candidats (prenom, nom, programme, photo) VALUES
('Alice', 'Martin', 'Développement durable et innovation', 'default.jpg'),
('Bob', 'Dupont', 'Excellence académique et insertion', 'default.jpg'),
('Carole', 'Bernard', 'Engagement étudiant et vie sociale', 'default.jpg'),
('David', 'Leclerc', 'Internationalisation et partenariats', 'default.jpg');

-- ========================================================
-- FIN DU SCRIPT
-- ========================================================
