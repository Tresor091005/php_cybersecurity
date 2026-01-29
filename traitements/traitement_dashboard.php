<?php
// Fichier: traitement_dashboard.php
// Description: Gère les actions du dashboard (mise à jour de statut, suppression de commande).

require_once __DIR__ . '/../bootstrap.php';

// --- Récupération de l'utilisateur et sécurité ---
$_current_user = null;
if (isset($_SESSION['user_id'])) {
    $_current_user = find_user_by_id($_SESSION['user_id']);
}

if (!$_current_user || !in_array($_current_user['role'], ['admin', 'manager'])) {
    header('Location: ../connexion.php');
    exit();
}
$isAdmin = ($_current_user['role'] === 'admin');

// On s'assure que la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard.php');
    exit();
}

// --- GESTION DE LA MISE À JOUR DU STATUT ---
if (isset($_POST['update_statut'], $_POST['commande_id'], $_POST['statut'])) {
    $commandeId = filter_var($_POST['commande_id'], FILTER_VALIDATE_INT);
    $statut = trim($_POST['statut']);
    
    // On valide que le statut envoyé fait bien partie de la liste autorisée
    if ($commandeId && in_array($statut, COMMANDE_STATUSES)) {
        try {
            update_commande_status($commandeId, $statut);
        } catch (PDOException $e) {
            die("Erreur lors de la mise à jour du statut : " . $e->getMessage());
        }
    }
}

// --- GESTION DE LA SUPPRESSION DE COMMANDE (Admin seulement) ---
if ($isAdmin && isset($_POST['delete_commande'], $_POST['commande_id_delete'])) {
    $commandeIdToDelete = filter_var($_POST['commande_id_delete'], FILTER_VALIDATE_INT);

    if ($commandeIdToDelete) {
        try {
            delete_commande($commandeIdToDelete);
        } catch (PDOException $e) {
            die("Erreur lors de la suppression de la commande : " . $e->getMessage());
        }
    }
}

// --- Rediriger vers le dashboard pour voir les changements ---
header('Location: ../dashboard.php');
exit();

?>
