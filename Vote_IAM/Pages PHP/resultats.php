<?php
/**
 * resultats.php - Transparence des résultats
 * Affiche le décompte des voix par candidat.
 */
require_once __DIR__ . '/../include/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Requête SQL pour compter les votes (Point V de l'examen)
$sql = "SELECT c.prenom, c.nom, COUNT(v.id_vote) as total_voix 
        FROM candidats c 
        LEFT JOIN votes v ON c.id_candidat = v.id_candidat 
        GROUP BY c.id_candidat 
        ORDER BY total_voix DESC";

$resultats = $pdo->query($sql)->fetchAll();

// Calcul du total des votes pour les pourcentages
$total_general = array_sum(array_column($resultats, 'total_voix'));

// Déterminer le score maximum pour afficher le badge leader
$max_voix = !empty($resultats) ? $resultats[0]['total_voix'] : 0;
?>

<main class="container mx-auto px-6 py-12">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-blue-900 italic">RÉSULTATS <span class="text-blue-500">EN DIRECT</span></h2>
            <p class="text-slate-500 mt-2">Participation totale : <span class="font-bold text-blue-600"><?= $total_general ?> votes</span></p>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
                <i class="fas fa-check-circle mr-3 text-xl"></i>
                Félicitations ! Votre bulletin a été déposé avec succès dans l'urne électronique.
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-slate-400 font-bold uppercase text-xs tracking-widest">Candidat</th>
                        <th class="px-8 py-5 text-slate-400 font-bold uppercase text-xs tracking-widest">Progression</th>
                        <th class="px-8 py-5 text-slate-400 font-bold uppercase text-xs tracking-widest text-right">Voix</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach ($resultats as $res): 
                        $pourcentage = ($total_general > 0) ? round(($res['total_voix'] / $total_general) * 100, 1) : 0;
                        $is_leader = ($max_voix > 0 && $res['total_voix'] === $max_voix);
                    ?>
                    <tr class="hover:bg-slate-50/50 transition group">
                        <td class="px-8 py-6">
                            <div class="flex items-center space-x-3">
                                <div class="font-bold text-slate-800 italic uppercase">
                                    <?= htmlspecialchars($res['prenom'].' '.$res['nom']) ?>
                                </div>
                                <?php if ($is_leader): ?>
                                    <span class="bg-amber-100 text-amber-700 text-[10px] px-2 py-0.5 rounded-full font-black border border-amber-200">
                                        LEADER
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-8 py-6 w-1/2">
                            <div class="flex items-center space-x-4">
                                <div class="flex-1 bg-slate-100 h-3 rounded-full overflow-hidden">
                                    <div class="bg-blue-600 h-full rounded-full transition-all duration-1000 shadow-[0_0_10px_rgba(37,99,235,0.3)]" style="width: <?= $pourcentage ?>%"></div>
                                </div>
                                <span class="text-xs font-black text-blue-600"><?= $pourcentage ?>%</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <span class="inline-block <?= $is_leader ? 'bg-blue-600 text-white shadow-lg' : 'bg-blue-50 text-blue-700' ?> px-4 py-1 rounded-lg font-bold text-sm">
                                <?= $res['total_voix'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-12 text-center">
            <a href="cadidats.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold transition-all hover:gap-2">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la galerie des candidats
            </a>
        </div>
    </div>
</main>

<footer class="mt-12 pb-8 text-center text-slate-400 text-xs uppercase tracking-widest font-bold">
    © 2025 IAM - Système de Vote Sécurisé
</footer>

</body>
</html>