<?php
// Fichier: commandes.php
// Description: Affiche la liste des commandes pour le client connecté.

require 'includes/header.php'; // Gère la session, l'utilisateur et les inclusions DB

// --- Sécurité : vérifier si l'utilisateur est connecté et est un client ---
// $_is_logged_in et $_current_user sont définis dans header.php
if (!$_is_logged_in) {
    header('Location: connexion.php');
    exit();
}

// --- Récupérer les commandes de l'utilisateur connecté ---
// $_pdo est inclus via header.php -> bootstrap.php -> db.php
$commandes = find_commandes_for_user($_current_user['id']);

?>

<h1 class="text-3xl font-bold mb-6">Bonjour <?php echo htmlspecialchars($_current_user['prenom']); ?>, voici vos commandes</h1>

<div class="bg-white p-8 rounded-lg shadow-lg">
    <?php if (empty($commandes)): ?>
        <p class="text-center text-gray-500">Vous n'avez encore passé aucune commande.</p>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($commandes as $commande): ?>
                <div class="border border-gray-200 rounded-lg p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="font-bold text-xl text-blue-600">Commande #<?php echo htmlspecialchars($commande['id']); ?></h2>
                            <p class="text-sm text-gray-500">Passée le: <?php echo htmlspecialchars(date('d/m/Y', strtotime($commande['created_at']))); ?></p>
                        </div>
                        <span class="text-sm font-semibold py-1 px-3 rounded-full 
                            <?php
                                // COMMANDE_STATUS_STYLES est défini dans config.php, inclus via header.php
                                $statusStyle = COMMANDE_STATUS_STYLES[$commande['statut']] ?? COMMANDE_STATUS_STYLES['default'];
                                echo $statusStyle;
                            ?>">
                            <?php echo htmlspecialchars($commande['statut']); ?>
                        </span>
                    </div>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <p><strong>Machine :</strong> <?php echo htmlspecialchars($commande['marque_machine']); ?></p>
                        <p><strong>Date de livraison souhaitée :</strong> <?php echo htmlspecialchars(date('d/m/Y', strtotime($commande['date_livraison']))); ?></p>
                        <p class="md:col-span-2"><strong>Adresse :</strong> <?php echo nl2br(htmlspecialchars($commande['adresse'])); ?></p>
                        <?php if (!empty($commande['commentaire'])): ?>
                            <p class="md:col-span-2"><strong>Commentaire :</strong> <?php echo nl2br(htmlspecialchars($commande['commentaire'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
require 'includes/footer.php';
?>
