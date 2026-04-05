<?php
require_once __DIR__ . '/../include/header.php';
?>
<main class="container mx-auto px-6 py-12">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-bold text-slate-800">Bienvenue sur VoteIAM</h1>
        <p class="text-blue-600 font-medium mt-4">Le système de vote en ligne pour les étudiants de l'IAM</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-slate-800">Votez pour votre candidat préféré</h2>
                <p class="mt-4 text-gray-600">Découvrez les candidats et choisissez celui qui vous représente le mieux.</p>
                <a href="cadidats.php" class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                    Voir les Candidats
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-slate-800">Consultez les résultats en temps réel</h2>
                <p class="mt-4 text-gray-600">Suivez l'évolution des votes et découvrez qui mène la course.</p>
                <a href="resultats.php" class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                    Voir les Résultats
                </a>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-slate-800">Gérez votre profil étudiant</h2>
                <p class="mt-4 text-gray-600">Mettez à jour vos informations personnelles et suivez votre activité de vote.</p>
                <a href="Etudiant.php" class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                    Voir Mon Profil
                </a>
            </div>
        </div>
    </div>
</main>
</body>
</html>

