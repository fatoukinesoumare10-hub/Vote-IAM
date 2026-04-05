<?php
require_once __DIR__ . '/../include/header.php';
if (isset($_SESSION['user_id'])) {
    header('Location: Etudiant.php');
    exit();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {    
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($prenom) || empty($nom) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "Tous les champs sont requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    } else {
        try {
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = "Cette adresse email est déjà utilisée.";
            } else {
                // Insérer le nouvel utilisateur
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO etudiants (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$prenom, $nom, $email, $hashed_password])) {
                    header('Location: login.php?success=account_created');
                    exit();
                } else {
                    $errors[] = "Une erreur est survenue lors de la création du compte.";
                }
            }
        } catch (Exception $e) {
            $errors[] = "Erreur de base de données: " . $e->getMessage();
        }
    }
}
?>
<main class="container mx-auto px-6 py-12">
    <div class="max-w-md mx-auto bg-white rounded-3xl shadow-xl border border-slate-100 p-8">
        <h2 class="text-3xl font-bold text-slate-800 mb-6 text-center">Créer un compte</h2>
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?> 
        <form action="register.php" method="POST" class="space-y-6">
            <div>
                <label for="prenom" class="block text-sm font-medium text-slate-700">Prénom</label>
                <input type="text" name="prenom" id="prenom" required class="mt-1 block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="nom" class="block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="nom" id="nom" required class="mt-1 block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-slate-700">Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" id="confirm_password" required class="mt-1 block w-full px-4 py-3 border border-slate-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-6 rounded-xl font-bold shadow-md uppercase tracking-wider transition">
                S'inscrire
            </button>
        </form>
        <p class="text-center text-sm text-slate-500 mt-4">
            Vous avez déjà un compte ? <a href="login.php" class="text-blue-600 hover:text-blue-800 font-medium">Se connecter</a>
        </p>
    </div>
</main>
</body>
</html>

