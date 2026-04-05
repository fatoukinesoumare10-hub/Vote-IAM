<?php 
require_once __DIR__ . '/../include/header.php';    
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}   
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id_etudiant = ?");
$stmt->execute([$_SESSION['user_id']]); 
$etudiant = $stmt->fetch();

$stmt_votes = $pdo->prepare("SELECT v.id_vote, c.prenom, c.nom FROM votes v JOIN candidats c ON v.id_candidat = c.id_candidat WHERE v.id_etudiant = ?");
$stmt_votes->execute([$_SESSION['user_id']]);
$mon_vote = $stmt_votes->fetch();
?>
<main class="container mx-auto px-6 py-12">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-100 p-8">
        <h2 class="text-3xl font-bold text-slate-800 mb-8 text-center">Mon Profil Étudiant</h2>
        
        <div class="space-y-6">
            <div class="bg-slate-50 rounded-xl p-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Prénom</label>
                <p class="text-lg text-slate-800"><?= htmlspecialchars($etudiant['prenom']) ?></p>
            </div>
            
            <div class="bg-slate-50 rounded-xl p-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nom</label>
                <p class="text-lg text-slate-800"><?= htmlspecialchars($etudiant['nom']) ?></p>
            </div>
            
            <div class="bg-slate-50 rounded-xl p-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <p class="text-lg text-slate-800"><?= htmlspecialchars($etudiant['email']) ?></p>
            </div>
            
            <div class="bg-slate-50 rounded-xl p-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Statut de Vote</label>
                <?php if ($etudiant['statut_vote'] == 1 && $mon_vote): ?>
                    <p class="text-lg text-green-600 font-bold">✓ Vous avez voté pour <?= htmlspecialchars($mon_vote['prenom'] . ' ' . $mon_vote['nom']) ?></p>
                <?php else: ?>
                    <p class="text-lg text-red-600">✗ Vous n'avez pas encore voté</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="mt-8 flex gap-4">
            <a href="cadidats.php" class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                Voir les Candidats
            </a>
            <a href="resultats.php" class="flex-1 text-center bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                Voir les Résultats
            </a>
        </div>
    </div>
</main>
</body>
</html>