<?php
// Fichier: traitement_dashboard.php
// Description: Gère les actions du dashboard (mise à jour de statut, suppression de commande).

require 'header.php'; // Inclut session_start()
require 'db.php';

// --- Sécurité : vérifier le rôle de l'utilisateur ---
$userRole = $_SESSION['user_role'] ?? null;
if ($userRole !== 'admin' && $userRole !== 'manager') {
    // Si l'utilisateur n'est pas un admin ou un manager, on le renvoie.
    header('Location: connexion.php');
    exit();
}
$isAdmin = ($userRole === 'admin');

// On s'assure que la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

// --- GESTION DE LA MISE À JOUR DU STATUT ---
if (isset($_POST['update_statut'], $_POST['commande_id'], $_POST['statut'])) {
    $commandeId = filter_var($_POST['commande_id'], FILTER_VALIDATE_INT);
    $statut = trim($_POST['statut']);
    
    // Liste blanche des statuts autorisés
    $allowedStatus = ['En attente', 'En cours', 'Livrée', 'Annulée'];

    if ($commandeId && in_array($statut, $allowedStatus)) {
        try {
            $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
            $stmt->execute([$statut, $commandeId]);
        } catch (PDOException $e) {
            // Gérer l'erreur, par exemple logger et afficher un message
            die("Erreur lors de la mise à jour du statut : " . $e->getMessage());
        }
    }
}

// --- GESTION DE LA SUPPRESSION DE COMMANDE (Admin seulement) ---
if ($isAdmin && isset($_POST['delete_commande'], $_POST['commande_id_delete'])) {
    $commandeIdToDelete = filter_var($_POST['commande_id_delete'], FILTER_VALIDATE_INT);

    if ($commandeIdToDelete) {
        try {
            $stmt = $pdo->prepare("DELETE FROM commandes WHERE id = ?");
            $stmt->execute([$commandeIdToDelete]);
        } catch (PDOException $e) {
            die("Erreur lors de la suppression de la commande : " . $e->getMessage());
        }
    }
}

// --- Rediriger vers le dashboard pour voir les changements ---
header('Location: dashboard.php');
exit();

?>
