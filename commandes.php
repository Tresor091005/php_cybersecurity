<?php
// Fichier: commandes.php
// Description: Affiche la liste des commandes pour le client connecté.

require 'header.php'; // Inclut session_start()
require 'db.php';

// --- Sécurité : vérifier si l'utilisateur est connecté ---
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$userId = $_SESSION['user_id'];
$userPrenom = $_SESSION['user_prenom'];

// --- Récupérer les commandes de l'utilisateur connecté ---
$stmt = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$commandes = $stmt->fetchAll();

?>

<h1 class="text-3xl font-bold mb-6">Bonjour <?php echo htmlspecialchars($userPrenom); ?>, voici vos commandes</h1>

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
                                switch ($commande['statut']) {
                                    case 'En attente': echo 'bg-yellow-200 text-yellow-800'; break;
                                    case 'En cours': echo 'bg-blue-200 text-blue-800'; break;
                                    case 'Livrée': echo 'bg-green-200 text-green-800'; break;
                                    case 'Annulée': echo 'bg-red-200 text-red-800'; break;
                                    default: echo 'bg-gray-200 text-gray-800';
                                }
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
require 'footer.php';
?>
