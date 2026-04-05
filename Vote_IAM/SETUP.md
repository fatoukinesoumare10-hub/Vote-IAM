# 🗳️ VoteIAM - Système de Vote en Ligne

## Configuration et Installation

###  Étapes d'installation

1. **Créez la base de données**
   - Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
   - Exécutez le fichier `SQL/database.sql` pour créer les tables

2. **Configurez la connexion à la base de données**
   - Vérifiez le fichier `config/db.php`
   - Par défaut: 
     - Host: localhost
     - Database: vote_iam
     - User: root
     - Password: (vide)

3. **Accédez à l'application**
   - Accueil: http://localhost/Vote_IAM/Pages%20PHP/index.php
   - Inscription: http://localhost/Vote_IAM/Pages%20PHP/register.php
   - Connexion: http://localhost/Vote_IAM/Pages%20PHP/login.php

## Fonctionnalités

✅ **Inscription et Authentification**
- Les étudiants peuvent créer un compte
- Mot de passe sécurisé avec hachage PASSWORD_DEFAULT

✅ **Système de Vote**
- Visualisation des candidats
- Un vote par étudiant (vérification anti-double vote)
- Enregistrement sécurisé du vote avec transactions

✅ **Résultats en Direct**
- Affichage en temps réel des résultats
- Pourcentages et graphiques
- Badge leader pour le candidat en tête

✅ **Profil Étudiant**
- Consultation des informations personnelles
- Statut du vote
- Candidat pour lequel l'étudiant a voté

## Structure des Fichiers

```
Vote_IAM/
├── Pages PHP/
│   ├── index.php           # Page d'accueil
│   ├── register.php        # Inscription
│   ├── login.php           # Connexion
│   ├── cadidats.php        # Liste des candidats
│   ├── voter.php           # Traitement du vote
│   ├── resultats.php       # Affichage des résultats
│   ├── Etudiant.php        # Profil étudiant
│   └── logout.php          # Déconnexion
├── config/
│   └── db.php              # Configuration BD
├── include/
│   └── header.php          # En-tête HTML (navigation)
├── CSS/
│   └── style.css           # Feuille de styles
├── js/
│   └── main.js             # Fichier JavaScript
└── SQL/
    └── database.sql        # Schéma de la BD
```

## Base de Données

### Tables

**etudiants**
- id_etudiant (PK)
- prenom
- nom
- email (Unique)
- password
- statut_vote (default 0)

**candidats**
- id_candidat (PK)
- prenom
- nom
- programme
- photo

**votes**
- id_vote (PK)
- id_etudiant (FK)
- id_candidat (FK)
- date_vote

## Erreurs Corrigées

✔ Syntaxe HTML cassée dans header.php
✔ Structure HTML incomplète dans index.php
✔ Colonnes manquantes dans la base de données
✔ Fichier login.php créé
✔ Etudiant.php complété avec affichage des infos
✔ Feuille CSS nettoyée et optimisée
✔ Chemins de navigation corrigés

## Sécurité

- Validation des entrées via htmlspecialchars()
- Mots de passe hachés avec PASSWORD_DEFAULT
- Transactions de base de données pour les votes
- Vérification de session pour les pages protégées
- Préparation des requêtes SQL (prepared statements)

## Notes

- Le système utilise Tailwind CSS en CDN
- Les candidats doivent être ajoutés directement en BD
- Un étudiant ne peut voter qu'une seule fois
- Les résultats sont affichés à tous les utilisateurs connectés
