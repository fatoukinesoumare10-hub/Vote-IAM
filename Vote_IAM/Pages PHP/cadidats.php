<?php   
require_once __DIR__ . '/../include/header.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Vérifier si l'étudiant a déjà voté
$stmt = $pdo->prepare("SELECT statut_vote FROM etudiants WHERE id_etudiant = ?");
$stmt->execute([$_SESSION['user_id']]);
$deja_vote = $stmt->fetch()['statut_vote'];

// Récupérer les candidats
$candidats = $pdo->query("SELECT * FROM candidats ORDER BY nom ASC")->fetchAll();
?>
<main class="container mx-auto px-6 py-12"> 
    <div class="mb-12">
        <h2 class="text-4xl font-bold text-slate-800">Candidats pour le poste de Président du BDE</h2>
        <p class="text-blue-600 font-medium">Choisissez votre candidat préféré et votez !</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($candidats as $c): ?>
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
            <div class="p-6">
                <h3 class="text-2xl font-bold text-slate-800"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></h3>
                <p class="text-slate-600 mt-2">Programme: <?= htmlspecialchars($c['programme']) ?></p>
                <?php if ($deja_vote): ?>
                    <div class="mt-4 bg-gray-200 text-gray-700 py-3 px-6 rounded-xl text-center font-bold">
                        ✓ Vous avez déjà voté
                    </div>
                <?php else: ?>
                    <form action="voter.php" method="POST" class="mt-4">
                        <input type="hidden" name="id_candidat" value="<?= $c['id_candidat'] ?>">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                            Voter pour <?= htmlspecialchars($c['prenom']) ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-12 text-center">
        <a href="resultats.php" class="inline-block text-blue-600 hover:text-blue-800 font-bold">
            Voir les Résultats →
        </a>
    </div>
</main>
</body> 
</html>
