<?php
// Fichier: dashboard.php
// Description: Tableau de bord pour les managers et admins pour voir et gérer toutes les commandes.

require 'header.php'; // Inclut session_start()
require 'db.php';

// --- Sécurité : vérifier le rôle de l'utilisateur ---
$userRole = $_SESSION['user_role'] ?? null;
if ($userRole !== 'admin' && $userRole !== 'manager') {
    header('Location: connexion.php');
    exit();
}
$isAdmin = ($userRole === 'admin');

// --- Récupérer toutes les commandes avec les infos de l'utilisateur associé ---
$stmt = $pdo->query(
   "SELECT c.*, u.prenom, u.nom, u.email 
    FROM commandes c
    JOIN utilisateurs u ON c.utilisateur_id = u.id
    ORDER BY c.created_at DESC"
);
$commandes = $stmt->fetchAll();

$statuts = ['En attente', 'En cours', 'Livrée', 'Annulée'];
?>

<h1 class="text-3xl font-bold mb-6">Tableau de bord</h1>

<div class="bg-white p-4 sm:p-8 rounded-lg shadow-lg overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Machine</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Livraison</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php if (empty($commandes)): ?>
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucune commande à afficher.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($commande['prenom'] . ' ' . $commande['nom']); ?></div>
                            <div class="text-sm text-gray-500"><?php echo htmlspecialchars($commande['email']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($commande['marque_machine']); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars(date('d/m/Y', strtotime($commande['date_livraison']))); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <!-- Formulaire pour changer le statut -->
                            <form action="traitement_dashboard.php" method="POST" class="flex items-center space-x-2">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                <input type="hidden" name="commande_id" value="<?php echo htmlspecialchars($commande['id']); ?>">
                                <select name="statut" class="text-sm rounded border-gray-300">
                                    <?php foreach ($statuts as $statut): ?>
                                        <option value="<?php echo htmlspecialchars($statut); ?>" <?php echo ($commande['statut'] === $statut) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($statut); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_statut" class="p-1.5 text-xs font-medium text-white bg-blue-500 rounded hover:bg-blue-600">OK</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <?php if ($isAdmin): ?>
                                <!-- Formulaire pour supprimer (uniquement pour l'admin) -->
                                <form action="traitement_dashboard.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ? Cette action est irréversible.');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="commande_id_delete" value="<?php echo htmlspecialchars($commande['id']); ?>">
                                    <button type="submit" name="delete_commande" class="text-red-600 hover:text-red-900">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require 'footer.php';
?>
