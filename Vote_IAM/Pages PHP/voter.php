<?php   
require_once __DIR__ . '/../include/header.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_candidat'])) {
    $id_candidat = (int) $_POST['id_candidat'];
    $id_etudiant = $_SESSION['user_id'];

    // Vérifier si l'étudiant a déjà voté
    $stmt = $pdo->prepare("SELECT statut_vote FROM etudiants WHERE id_etudiant = ?");
    $stmt->execute([$id_etudiant]);
    $deja_vote = $stmt->fetchColumn();

    if ($deja_vote) {
        header('Location: cadidats.php?error=already_voted');
        exit();
    }

    // Enregistrer le vote
    $pdo->beginTransaction();
    try {
        // Vérifier que le candidat existe
        $stmt_check = $pdo->prepare("SELECT id_candidat FROM candidats WHERE id_candidat = ?");
        $stmt_check->execute([$id_candidat]);
        if (!$stmt_check->fetch()) {
            throw new Exception("Candidat invalide");
        }

        // Insérer le vote
        $stmt = $pdo->prepare("INSERT INTO votes (id_etudiant, id_candidat) VALUES (?, ?)");
        $stmt->execute([$id_etudiant, $id_candidat]);

        // Mettre à jour le statut de vote de l'étudiant
        $stmt = $pdo->prepare("UPDATE etudiants SET statut_vote = 1 WHERE id_etudiant = ?");
        $stmt->execute([$id_etudiant]);

        $pdo->commit();
        header('Location: resultats.php?success=vote_recorded');
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        header('Location: cadidats.php?error=vote_failed');
        exit();
    }
} else {
    header('Location: cadidats.php');
    exit();
}

