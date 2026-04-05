<?php
/**
 * Configuration de la connexion à la base de données
 */

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=vote_iam;charset=utf8mb4',
        'root',
        '',
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        )
    );
} catch (PDOException $e) {
    die("❌ Erreur de connexion à la base de données: " . $e->getMessage());
}
?>

