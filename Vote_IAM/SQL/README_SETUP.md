# 🗳️ VOTEIAM - Setup MySQL 8.0

## 📋 Fichiers Disponibles

Trois méthodes pour créer les tables:

| Fichier | OS | Méthode |
|---------|----|----|
| `mysql8_setup.sql` | Tous | Manuel ou automatisé |
| `setup_database.bat` | Windows | Automatique (double-clic) |
| `setup_database.sh` | Linux/Mac | Automatique (bash) |
| `MYSQL_CLI_INSTRUCTIONS.txt` | Tous | Instructions texte |

---

## ✅ MÉTHODE 1: Automatique (Recommandé)

### Windows
1. Allez dans le dossier: `C:\xampp\htdocs\Vote_IAM\SQL`
2. **Double-cliquez** sur `setup_database.bat`
3. Entrez votre mot de passe MySQL (vide généralement)
4. ✅ Les tables sont créées!

### Linux/MacOS
```bash
cd /path/to/Vote_IAM/SQL
bash setup_database.sh
```

---

## 🖥️ MÉTHODE 2: MySQL Command Line (Windows)

### Ouvrir MySQL CLI
1. Pressez `Ctrl+R`
2. Tapez: `mysql -u root -p`
3. Appuyez sur Entrée
4. Mot de passe (vide par défaut): appuyez sur Entrée

### Exécuter le script
```sql
SOURCE C:\xampp\htdocs\Vote_IAM\SQL\mysql8_setup.sql;
```

---

## 💻 MÉTHODE 3: PowerShell (Windows)

```powershell
cd C:\xampp\htdocs\Vote_IAM\SQL
mysql -u root < mysql8_setup.sql
```

---

## 🎯 MÉTHODE 4: Copier-Coller Manuel

1. Ouvrez `MySQL 8.0 Command Line Client`
2. Connectez-vous: `mysql -u root -p`
3. Ouvrez le fichier `mysql8_setup.sql` dans un éditeur
4. Copiez tout le contenu
5. Collez dans MySQL CLI
6. Appuyez sur Entrée

---

## 📊 Ce qui est créé

### Tables
- **etudiants** (prenom, nom, email, password, statut_vote)
- **candidats** (prenom, nom, programme, photo)
- **votes** (id_etudiant, id_candidat)

### Candidats de test
- Alice Martin
- Bob Dupont
- Carole Bernard
- David Leclerc

### Indexes
- Emails uniques
- Contraintes de clés étrangères
- 1 vote par étudiant
- Suppression en cascade

---

## ✨ Caractéristiques MySQL 8.0

✅ UTF8MB4 - Support complet Unicode  
✅ InnoDB - Transactions ACID  
✅ Timestamps automatiques  
✅ Foreign Keys avec CASCADE  
✅ Indexes pour performance  
✅ Constraints d'unicité  

---

## 🔍 Vérification

Après création, vérifiez:

```sql
USE vote_iam;
SHOW TABLES;
SELECT * FROM candidats;
DESC etudiants;
```

---

## ❓ Dépannage

### "Access denied for user 'root'@'localhost'"
**Solution**: Vérifiez le mot de passe MySQL
- XAMPP défaut: pas de mot de passe (appuyez sur Entrée)

### "Can't find file 'mysql8_setup.sql'"
**Solution**: Assurez-vous que le chemin est correct
```
C:\xampp\htdocs\Vote_IAM\SQL\mysql8_setup.sql
```

### "Unknown database 'vote_iam' after Ctrl+C"
**Solution**: Le script a échoué. Réexécutez complètement.

### MySQL n'est pas lancé
**Solution**: Lancez XAMPP et démarrez MySQL

---

## 🚀 Prochaines Étapes

Après création des tables:

1. **Vérifiez phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Testez le système**
   ```
   http://localhost/Vote_IAM/test.php
   ```

3. **Utilisez l'application**
   ```
   http://localhost/Vote_IAM/Pages%20PHP/index.php
   ```

---

## 📝 Notes

- Le mot de passe par défaut XAMPP est **vide**
- Les tables utilisent **InnoDB**
- Le charset est **UTF8MB4**
- Les foreignkeys sont **CASCADE**
- 1 vote par étudiant est **garanti**

---

**Version**: 1.0  
**Compatible**: MySQL 8.0+  
**Statut**: ✅ Complet
