<?php
/**
 * test.php - Test de fonctionnalité
 * Vérifie que tout fonctionne correctement
 */

require_once __DIR__ . '/config/db.php';

$tests = [];

// Test 1: Connexion BD
try {
    $stmt = $pdo->query("SELECT 1");
    $tests['Connexion BD'] = '✅ OK';
} catch (Exception $e) {
    $tests['Connexion BD'] = '❌ ' . $e->getMessage();
}

// Test 2: Tables existantes
$tables = ['etudiants', 'candidats', 'votes'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
        $count = $stmt->fetchColumn();
        $tests["Table $table"] = "✅ OK ($count lignes)";
    } catch (Exception $e) {
        $tests["Table $table"] = "❌ N'existe pas";
    }
}

// Test 3: Colonnes etudiants
$expected_columns = ['id_etudiant', 'prenom', 'nom', 'email', 'password', 'statut_vote'];
try {
    $stmt = $pdo->query("DESCRIBE etudiants");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $missing = array_diff($expected_columns, $columns);
    if (empty($missing)) {
        $tests['Colonnes etudiants'] = '✅ Toutes présentes';
    } else {
        $tests['Colonnes etudiants'] = '❌ Manquantes: ' . implode(', ', $missing);
    }
} catch (Exception $e) {
    $tests['Colonnes etudiants'] = '❌ ' . $e->getMessage();
}

// Test 4: Candidats
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM candidats");
    $count = $stmt->fetchColumn();
    if ($count == 0) {
        $tests['Candidats'] = '⚠️ Aucun (exécutez setup_data.php)';
    } else {
        $tests['Candidats'] = "✅ $count candidat(s)";
    }
} catch (Exception $e) {
    $tests['Candidats'] = '❌ ' . $e->getMessage();
}

// Test 5: Fichiers PHP
$files = [
    'Pages PHP/index.php',
    'Pages PHP/register.php',
    'Pages PHP/login.php',
    'Pages PHP/cadidats.php',
    'Pages PHP/voter.php',
    'Pages PHP/resultats.php',
    'Pages PHP/Etudiant.php',
    'Pages PHP/logout.php',
    'config/db.php',
    'include/header.php'
];

foreach ($files as $file) {
    if (file_exists(__DIR__ . '/' . $file)) {
        $tests["Fichier $file"] = '✅ Existe';
    } else {
        $tests["Fichier $file"] = '❌ Manquant';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test VoteIAM</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .test-item {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            margin-bottom: 8px;
            background: #f5f5f5;
            border-radius: 6px;
            border-left: 4px solid #ccc;
        }
        .test-item.success { border-left-color: #22c55e; }
        .test-item.error { border-left-color: #ef4444; }
        .test-item.warning { border-left-color: #f59e0b; }
        .test-label { color: #666; font-weight: 500; }
        .test-result { text-align: right; font-weight: 600; }
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: #f0f9ff;
            border-radius: 6px;
            text-align: center;
        }
        .summary.ready { background: #dcfce7; }
        .summary.warning { background: #fef3c7; }
        .summary.error { background: #fee2e2; }
        a { color: #667eea; text-decoration: none; font-weight: 600; margin-top: 20px; display: inline-block; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test VoteIAM</h1>
        
        <?php foreach ($tests as $label => $result): ?>
            <?php
                $class = 'success';
                if (strpos($result, '❌') === 0) $class = 'error';
                elseif (strpos($result, '⚠️') === 0) $class = 'warning';
            ?>
            <div class="test-item <?php echo $class; ?>">
                <span class="test-label"><?php echo $label; ?></span>
                <span class="test-result"><?php echo $result; ?></span>
            </div>
        <?php endforeach; ?>
        
        <?php
            $has_errors = count(array_filter($tests, fn($r) => strpos($r, '❌') === 0)) > 0;
            $has_warnings = count(array_filter($tests, fn($r) => strpos($r, '⚠️') === 0)) > 0;
        ?>
        
        <div class="summary <?php echo $has_errors ? 'error' : ($has_warnings ? 'warning' : 'ready'); ?>">
            <?php if ($has_errors): ?>
                <strong>❌ Erreurs détectées</strong><br>
                <small>Veuillez corriger les problèmes ci-dessus</small>
            <?php elseif ($has_warnings): ?>
                <strong>⚠️ Avertissements</strong><br>
                <small>Exécutez setup_data.php pour importer les candidats</small>
            <?php else: ?>
                <strong>✅ Tout est OK!</strong><br>
                <small>Le système est prêt à l'emploi</small>
            <?php endif; ?>
        </div>
        
        <a href="Pages%20PHP/index.php">→ Aller à l'accueil</a>
        <?php if ($has_warnings && count (array_filter($tests, fn($r) => strpos($r, '⚠️') === 0 && strpos($r, 'Candidats') !== false)) > 0): ?>
            <a href="setup_data.php" style="margin-left: 20px;">→ Importer candidats</a>
        <?php endif; ?>
    </div>
</body>
</html>
