// main.js
// Ce fichier peut être utilisé pour ajouter des fonctionnalités JavaScript à votre application de vote en ligne.
// Par exemple, vous pouvez ajouter des fonctions pour gérer les interactions utilisateur, valider les formulaires, etc.
// Exemple de fonction pour valider le formulaire d'inscription
function validateRegistrationForm() {
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const confirmPassword = document.getElementById('confirm_password').value.trim();
    if (username === '' || email === '' || password === '' || confirmPassword === '') {
        alert('Veuillez remplir tous les champs du formulaire.');
        return false;
    }
    if (password !== confirmPassword) {
        alert('Les mots de passe ne correspondent pas.');
        return false;
    }
    return true;
}
