@echo off
REM ================================================================
REM Script batch pour Windows - Exécute le setup MySQL 8.0
REM Fichier: setup_database.bat
REM ================================================================

cls
color A
echo.
echo ================================================================
echo VOTEIAM - Setup Base de Donnees MySQL 8.0
echo ================================================================
echo.

REM Verifier que MySQL est accessible
where mysql >nul 2>nul
if %errorlevel% neq 0 (
    color C
    echo ERREUR: mysql n'est pas trouve dans PATH
    echo Assurez-vous que XAMPP est installe et MySQL demarre.
    echo.
    echo Pour resoudre:
    echo - Ouvrez XAMPP Control Panel
    echo - Cliquez sur "Start" pour MySQL
    echo.
    pause
    exit /b 1
)

REM Afficher le chemin du script SQL
echo Script SQL: %~dp0mysql8_setup.sql
echo.

REM Demander le mot de passe MySQL
set /p PASSWORD="Entrez le mot de passe MySQL (vide=Enter): "

REM Executer le script
color B
echo.
echo Execution en cours...
echo.

if "%PASSWORD%"=="" (
    mysql -u root < "%~dp0mysql8_setup.sql"
) else (
    mysql -u root -p%PASSWORD% < "%~dp0mysql8_setup.sql"
)

REM Verifier le resultat
if %errorlevel% equ 0 (
    color A
    echo.
    echo SUCCESS! ===========================================
    echo La base de donnees a ete creee avec succes!
    echo.
    echo 3 tables creees:
    echo   - etudiants
    echo   - candidats
    echo   - votes
    echo.
    echo 4 candidats de test inseres
    echo.
    echo Prochaines etapes:
    echo 1. Acces phpMyAdmin: http://localhost/phpmyadmin
    echo 2. Verifiez la base "vote_iam"
    echo 3. Acces test: http://localhost/Vote_IAM/test.php
    echo ==============================================
) else (
    color C
    echo.
    echo ERREUR =============================================
    echo Une erreur s'est produite lors de l'execution!
    echo.
    echo Verifications:
    echo - MySQL est-il lance dans XAMPP?
    echo - Mot de passe correct?
    echo - Le chemin du fichier SQL est-il correct?
    echo ==============================================
)

echo.
pause
