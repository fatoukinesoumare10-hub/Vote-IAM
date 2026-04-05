<?php   
session_start();
require_once __DIR__ . '/../config/db.php';
?>  
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoteIAM - Système de Vote en Ligne</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../CSS/style.css">
</head>
<body class="bg-gray-100 text-gray-800">
    <header class="bg-white shadow">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="../index.php" class="text-2xl font-bold text-blue-600">VoteIAM</a>
            <nav>
                <ul class="flex space-x-8">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="Etudiant.php" class="text-gray-700 hover:text-blue-600">Mon Profil</a></li>
                        <li><a href="cadidats.php" class="text-gray-700 hover:text-blue-600">Candidats</a></li>
                        <li><a href="resultats.php" class="text-gray-700 hover:text-blue-600">Résultats</a></li>
                        <li><a href="logout.php" class="text-red-600 hover:text-red-800">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="text-gray-700 hover:text-blue-600">Se Connecter</a></li>
                        <li><a href="register.php" class="text-gray-700 hover:text-blue-600">S'inscrire</a></li>
                    <?php endif; ?>
                </ul>
            </nav>  
        </div>
    </header>
    