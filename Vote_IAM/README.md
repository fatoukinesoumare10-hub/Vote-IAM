# 🗳️ VOTEIAM - Système de Vote Online

## ⚙️ Installation Rapide

### 1️⃣ Créer la Base de Données
- Ouvrez **phpMyAdmin**: `http://localhost/phpmyadmin`
- Allez dans l'onglet **SQL**
- Copiez le contenu du fichier `SQL/database.sql`
- Collez-le et cliquez sur **Exécuter**

### 2️⃣ Vérifier la Configuration
Fichier: `config/db.php`
```
Host: localhost
Database: vote_iam
User: root
Password: (vide)
```

### 3️⃣ Importer les Données de Test
- Accédez à: `http://localhost/Vote_IAM/setup_data.php`
- Cela créera 4 candidats de test

### 4️⃣ Accéder au Site
- **Accueil**: `http://localhost/Vote_IAM/Pages%20PHP/index.php`
- **Inscription**: Lien dans la page d'accueil ou barre de navigation
- **Connexion**: Après inscription

---

## 🎯 Flux d'Utilisation

```
1. Page d'Accueil (index.php)
   ↓
2. S'inscrire (register.php) ou Se connecter (login.php)
   ↓
3. Voir les Candidats (cadidats.php)
   ↓
4. Voter (voter.php)
   ↓
5. Voir les Résultats (resultats.php)
   ↓
6. Profil Étudiant (Etudiant.php)
```

---

## 📁 Structure du Projet

```
Vote_IAM/
├── Pages PHP/           # Pages principales
│   ├── index.php        # ✓ Accueil (PUBLIC)
│   ├── register.php     # ✓ Inscription
│   ├── login.php        # ✓ Connexion
│   ├── cadidats.php     # ✓ Liste des candidats (PROTÉGÉ)
│   ├── voter.php        # ✓ Traitement du vote (PROTÉGÉ)
│   ├── resultats.php    # ✓ Résultats en direct (PROTÉGÉ)
│   ├── Etudiant.php     # ✓ Profil utilisateur (PROTÉGÉ)
│   └── logout.php       # ✓ Déconnexion
├── config/
│   └── db.php           # Configuration Base de Données
├── include/
│   └── header.php       # En-tête HTML + Menu + DB Connection
├── CSS/
│   └── style.css        # Styles personnalisés
├── js/
│   └── main.js          # JavaScript
├── SQL/
│   └── database.sql     # Schéma BD
├── setup_data.php       # ✓ Import candidats de test
├── README.md
└── SETUP.md
```

---

## 🔐 Sécurité Implémentée

✅ **Mots de passe hachés** avec PASSWORD_DEFAULT  
✅ **Prepared statements** contre SQL injections  
✅ **Validation des entrées** avec htmlspecialchars()  
✅ **Sessions PHP** sécurisées  
✅ **Transactions BD** pour intégrité des votes  
✅ **Anti-double vote** - 1 étudiant = 1 vote  
✅ **Pages protégées** - Redirection si non connecté  

---

## 🧪 Données de Test

### Candidats pré-chargés:
1. **Alice Martin** - Développement durable et innovation
2. **Bob Dupont** - Excellence académique et insertion
3. **Carole Bernard** - Engagement étudiant et vie sociale
4. **David Leclerc** - Internationalisation et partenariats

### Compte de Test:
- **Email**: test@example.com
- **Password**: Test1234

*Vous pouvez les créer via l'interface d'inscription*

---

## 🚀 Fonctionnalités

| Fonctionnalité | État |
|---|---|
| Inscription sécurisée | ✅ |
| Authentification | ✅ |
| Affichage candidats | ✅ |
| Système de vote | ✅ |
| Anti-double vote | ✅ |
| Résultats en temps réel | ✅ |
| Profil utilisateur | ✅ |
| Logout | ✅ |
| Responsive design | ✅ |
| Tailwind CSS | ✅ |

---

## ⚡ Dépannage

### Erreur: "Erreur de connexion à la base de données"
- Vérifiez que MySQL fonctionne
- Vérifiez `config/db.php`
- Assurez-vous que la BD `vote_iam` existe

### Erreur: "Page not found"
- Vérifiez l'URL: `http://localhost/Vote_IAM/Pages%20PHP/`
- Les espaces dans les noms de dossiers peuvent causer des problèmes

### Redirections infinies
- Vérifiez que `config/db.php` inclut `session_start()`
- Vérifiez que `include/header.php` inclut `config/db.php`

### Les candidats ne s'affichent pas
- Exécutez `setup_data.php` pour importer les candidats de test
- Sinon, insérez les candidats manuellement en BD

---

## 📊 Tables de la BD

### etudiants
| id_etudiant | prenom | nom | email | password | statut_vote |
|---|---|---|---|---|---|

### candidats
| id_candidat | prenom | nom | programme | photo |

### votes
| id_vote | id_etudiant | id_candidat | date_vote |

---

## 💡 Prochaines Étapes

- [ ] Ajouter une page admin pour gérer les candidats
- [ ] Exporter résultats en PDF
- [ ] Notifications email
- [ ] Graphiques de résultats avancés
- [ ] Rate limiting sur les votes

---

## 📝 Notes

- Le projet utilise **Tailwind CSS via CDN** (nécessite Internet)
- Les **sessions PHP** doivent être activées
- Le **charset UTF-8** est utilisé partout
- Tous les fichiers PHP **incluent header.php** pour la cohérence

---

**Version**: 1.0  
**Date**: April 5, 2026  
**Statut**: ✅ **FONCTIONNEL**
