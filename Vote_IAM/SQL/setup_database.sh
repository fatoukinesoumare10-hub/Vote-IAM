#!/bin/bash
# ================================================================
# Script pour Linux/MacOS - Exécute le setup MySQL 8.0
# Fichier: setup_database.sh
# Usage: bash setup_database.sh
# ================================================================

set -e

clear
echo "================================================================"
echo "VOTEIAM - Setup Base de Donnees MySQL 8.0"
echo "================================================================"
echo ""

# Vérifier que MySQL est installé
if ! command -v mysql &> /dev/null; then
    echo "❌ ERREUR: mysql n'est pas trouvé"
    echo ""
    echo "Pour installer MySQL sur macOS (avec Homebrew):"
    echo "  brew install mysql"
    echo ""
    echo "Pour installer sur Linux (Ubuntu/Debian):"
    echo "  sudo apt-get install mysql-server"
    echo ""
    exit 1
fi

# Afficher les informations
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
echo "📁 Dossier: $SCRIPT_DIR"
echo "📄 Script SQL: $SCRIPT_DIR/mysql8_setup.sql"
echo ""

# Demander le mot de passe
echo "🔐 Entrez votre mot de passe MySQL (vide=Enter):"
read -s PASSWORD

echo ""
echo "⏳ Exécution en cours..."
echo ""

# Exécuter le script
if [ -z "$PASSWORD" ]; then
    mysql -u root < "$SCRIPT_DIR/mysql8_setup.sql"
else
    mysql -u root -p"$PASSWORD" < "$SCRIPT_DIR/mysql8_setup.sql"
fi

# Vérifier le résultat
if [ $? -eq 0 ]; then
    echo ""
    echo "✅ SUCCESS =========================================="
    echo "La base de donnees a ete creee avec succes!"
    echo ""
    echo "📊 3 tables creees:"
    echo "   • etudiants"
    echo "   • candidats"
    echo "   • votes"
    echo ""
    echo "👥 4 candidats de test inseres"
    echo ""
    echo "🚀 Prochaines etapes:"
    echo "   1. Acces phpMyAdmin: http://localhost/phpmyadmin"
    echo "   2. Verifiez la base 'vote_iam'"
    echo "   3. Test: http://localhost/Vote_IAM/test.php"
    echo "==========================================="
else
    echo ""
    echo "❌ ERREUR ==========================================="
    echo "Une erreur s'est produite lors de l'execution!"
    echo ""
    echo "🔍 Verifications:"
    echo "   • MySQL est-il lance?"
    echo "   • Mot de passe correct?"
    echo "   • Chemin du fichier correct?"
    echo "==========================================="
    exit 1
fi

echo ""
