<?php
/**
 * setup_data.php - Initialiser les données de test
 * À exécuter une fois après l'installation
 */

require_once __DIR__ . '/config/db.php';

try {
    // Insérer des candidats de test
    $candidats = [
        ['prenom' => 'Alice', 'nom' => 'Martin', 'programme' => 'Développement durable et innovation'],
        ['prenom' => 'Bob', 'nom' => 'Dupont', 'programme' => 'Excellence académique et insertion'],
        ['prenom' => 'Carole', 'nom' => 'Bernard', 'programme' => 'Engagement étudiant et vie sociale'],
        ['prenom' => 'David', 'nom' => 'Leclerc', 'programme' => 'Internationalisation et partenariats']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO candidats (prenom, nom, programme, photo) VALUES (?, ?, ?, ?)");
    
    foreach ($candidats as $candidat) {
        $stmt->execute([
            $candidat['prenom'],
            $candidat['nom'],
            $candidat['programme'],
            'default.jpg'
        ]);
    }

    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 4px; margin: 20px;'>";
    echo "<h2>✓ Données de test importées avec succès!</h2>";
    echo "<p>Candidats créés: " . count($candidats) . "</p>";
    echo "<p><a href='Pages%20PHP/index.php' style='color: #155724; font-weight: bold;'>Aller à l'accueil →</a></p>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 4px; margin: 20px;'>";
    echo "<h2>✗ Erreur lors de l'import</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - VoteIAM</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px;">
</body>
</html>
