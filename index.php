<?php
// Fichier: index.php
// Description: Formulaire public pour passer une commande.

require 'includes/header.php';
?>

<div class="bg-white p-8 rounded-lg shadow-lg max-w-2xl mx-auto text-center">
    <h1 class="text-4xl font-bold mb-4">Bienvenue sur notre plateforme de commande</h1>
    <p class="text-gray-600 mb-8">Veuillez vous connecter pour consulter et gérer vos commandes.</p>
    <a href="connexion.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Se connecter
    </a>
</div>

<?php
require 'includes/footer.php';
?>

