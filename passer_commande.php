<?php
// Fichier: passer_commande.php
// Description: Formulaire public pour passer une commande.

require 'includes/header.php';

// Récupérer l'utilisateur connecté s'il existe (via $_current_user de header.php)
$user = $_current_user;
?>

<div class="bg-white p-8 rounded-lg shadow-lg max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">Passer une nouvelle commande</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Succès !</strong>
            <span class="block sm:inline">Votre commande a bien été enregistrée. Vous pouvez vous connecter avec votre email pour la suivre.</span>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'email_exists'): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erreur !</strong>
            <span class="block sm:inline">Cette adresse email est déjà utilisée avec un nom différent. Veuillez vous <a href="connexion.php" class="font-bold underline">connecter</a> ou utiliser une autre adresse email.</span>
        </div>
    <?php endif; ?>

    <form action="traitements/traitement_commande.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $_csrf_token; ?>">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Prénom -->
            <div>
                <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
                <input type="text" name="prenom" id="prenom" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?php echo $user ? htmlspecialchars($user['prenom']) : ''; ?>">
            </div>

            <!-- Nom -->
            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="nom" id="nom" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?php echo $user ? htmlspecialchars($user['nom']) : ''; ?>">
            </div>

            <!-- Email -->
            <div class="md:col-span-2">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>">
            </div>
            
            <!-- Sexe -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Sexe</label>
                <div class="mt-2 flex space-x-4">
                    <?php foreach (USER_SEXES as $sexeValue): ?>
                        <label class="inline-flex items-center">
                            <input type="radio" name="sexe" value="<?php echo htmlspecialchars($sexeValue); ?>" required class="mr-1" <?php echo ($user && $user['sexe'] === $sexeValue) ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars(ucfirst($sexeValue)); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Age -->
            <div>
                <label for="age" class="block text-sm font-medium text-gray-700">Âge</label>
                <input type="number" name="age" id="age" min="1" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?php echo $user ? htmlspecialchars($user['age']) : ''; ?>">
            </div>

            <!-- Marque Machine -->
            <div class="md:col-span-2">
                <label for="marque_machine" class="block text-sm font-medium text-gray-700">Marque de la machine (ex: Apple, Dell...)</label>
                <input type="text" name="marque_machine" id="marque_machine" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Date de livraison -->
            <div class="md:col-span-2">
                <label for="date_livraison" class="block text-sm font-medium text-gray-700">Date de livraison souhaitée</label>
                <input type="date" name="date_livraison" id="date_livraison" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" min="<?php echo date('Y-m-d'); ?>">
            </div>

            <!-- Adresse -->
            <div class="md:col-span-2">
                <label for="adresse" class="block text-sm font-medium text-gray-700">Adresse de livraison</label>
                <textarea name="adresse" id="adresse" rows="3" required class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <!-- Commentaire -->
            <div class="md:col-span-2">
                <label for="commentaire" class="block text-sm font-medium text-gray-700">Commentaire (facultatif)</label>
                <textarea name="commentaire" id="commentaire" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Valider la commande
            </button>
        </div>
    </form>
</div>

<?php
require 'includes/footer.php';
?>