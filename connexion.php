<?php
// Fichier: connexion.php
// Description: Page de connexion où l'utilisateur entre son email.

require 'includes/header.php';

// --- Si l'utilisateur est déjà connecté, on le redirige ---
if ($_is_logged_in) {
    if (in_array($_current_user['role'], ['admin', 'manager'])) {
        header('Location: dashboard.php');
    } else {
        header('Location: commandes.php');
    }
    exit();
}
?>

<div class="bg-white p-8 rounded-lg shadow-lg max-w-sm mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">Connexion</h1>

    <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erreur !</strong>
            <span class="block sm:inline">Aucun compte n'est associé à cet email.</span>
        </div>
    <?php endif; ?>

    <form action="traitements/traitement_connexion.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $_csrf_token; ?>">
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Votre adresse email</label>
            <input type="email" name="email" id="email" required
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                   placeholder="vous@exemple.com">
        </div>

        <div class="mt-6">
            <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Se connecter
            </button>
        </div>
    </form>
</div>

<?php
require 'includes/footer.php';
?>
