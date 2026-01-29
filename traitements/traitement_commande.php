<?php
// Fichier: traitement_commande.php
// Description: Gère la soumission du formulaire de commande.
// Crée ou récupère l'utilisateur, puis enregistre la commande.

require_once __DIR__ . '/../bootstrap.php';

// --- Vérification du token CSRF ---
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Erreur de validation CSRF.");
}

// On vérifie qu'on arrive bien via une méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

// --- 1. Récupération et nettoyage des données ---
$prenom = trim($_POST['prenom'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$sexe = $_POST['sexe'] ?? null;
$age = filter_var($_POST['age'], FILTER_VALIDATE_INT);

// --- Validation des données ---
// La constante USER_SEXES vient de config.php, qui est inclus via bootstrap.php
if (!in_array($sexe, USER_SEXES)) {
    die("Erreur: Valeur invalide pour le champ sexe.");
}

$marque_machine = trim($_POST['marque_machine'] ?? '');
$date_livraison = trim($_POST['date_livraison'] ?? '');
$adresse = trim($_POST['adresse'] ?? '');
$commentaire = trim($_POST['commentaire'] ?? null); // Peut être null

// Validation simple
if (empty($prenom) || empty($nom) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($sexe) || !$age || empty($marque_machine) || empty($date_livraison) || empty($adresse)) {
    die("Erreur: Tous les champs obligatoires ne sont pas remplis correctement.");
}

try {
    perform_transaction(function () use ($email, $nom, $prenom, $sexe, $age, $marque_machine, $date_livraison, $adresse, $commentaire) {
        // --- 2. Vérifier si l'utilisateur existe déjà, sinon le créer ---
        $user = find_user_by_email($email);
        $userId = null;

        if ($user) {
            // L'utilisateur existe, on récupère son ID
            $userId = $user['id'];
            if (strtolower($user['nom']) !== strtolower($nom) || strtolower($user['prenom']) !== strtolower($prenom)) {
                // L'email existe mais le nom/prénom ne correspondent pas.
                // On doit lever une exception spéciale pour la redirection
                throw new Exception('email_exists');
            }
        } else {
            // L'utilisateur n'existe pas, on le crée
            $userId = create_user($nom, $prenom, $sexe, $age, $email);
        }

        // --- 3. Créer la commande et l'associer à l'utilisateur ---
        if ($userId) {
            create_commande($userId, $marque_machine, $date_livraison, $adresse, $commentaire);
        } else {
            // Si pour une raison quelconque on n'a pas pu créer/récupérer l'utilisateur
            throw new Exception("Impossible de créer ou retrouver l'utilisateur.");
        }
    });

    // --- 4. Redirection vers la page d'accueil avec un message de succès ---
    header('Location: ../passer_commande.php?success=1');
    exit();

} catch (Exception $e) {
    if ($e->getMessage() === 'email_exists') {
        header('Location: ../passer_commande.php?error=email_exists');
        exit();
    }
    // En production, on loggerait l'erreur et afficherait une page d'erreur générique.
    die("Erreur lors de l'enregistrement de la commande : " . $e->getMessage());
}
?>
