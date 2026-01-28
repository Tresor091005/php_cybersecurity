<?php
// Fichier: traitement_commande.php
// Description: Gère la soumission du formulaire de commande.
// Crée ou récupère l'utilisateur, puis enregistre la commande.

require 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Vérification du token CSRF ---
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Erreur de validation CSRF.");
}

// On vérifie qu'on arrive bien via une méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// --- 1. Récupération et nettoyage des données ---
$prenom = trim($_POST['prenom'] ?? '');
$nom = trim($_POST['nom'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$sexe = $_POST['sexe'] ?? 'autre';
$age = filter_var($_POST['age'], FILTER_VALIDATE_INT);

$marque_machine = trim($_POST['marque_machine'] ?? '');
$date_livraison = trim($_POST['date_livraison'] ?? '');
$adresse = trim($_POST['adresse'] ?? '');
$commentaire = trim($_POST['commentaire'] ?? '');

// Validation simple
if (empty($prenom) || empty($nom) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($sexe) || !$age || empty($marque_machine) || empty($date_livraison) || empty($adresse)) {
    // Dans un vrai projet, on renverrait des erreurs plus spécifiques.
    die("Erreur: Tous les champs obligatoires ne sont pas remplis correctement.");
}

try {
    $pdo->beginTransaction();

    // --- 2. Vérifier si l'utilisateur existe déjà, sinon le créer ---
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $userId = null;
    if ($user) {
        // L'utilisateur existe, on récupère son ID
        $userId = $user['id'];
         if (strtolower($user['nom']) !== strtolower($nom) || strtolower($user['prenom']) !== strtolower($prenom)) {
            // L'email existe mais le nom/prénom ne correspondent pas.
            // C'est une tentative de créer une commande pour un autre utilisateur.
             header('Location: passer_commande.php?error=email_exists');
             exit();
        }

    } else {
        // L'utilisateur n'existe pas, on le crée avec le rôle 'client' par défaut
        $sql = "INSERT INTO utilisateurs (nom, prenom, sexe, age, email) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $sexe, $age, $email]);
        $userId = $pdo->lastInsertId();
    }

    // --- 3. Créer la commande et l'associer à l'utilisateur ---
    if ($userId) {
        $sql = "INSERT INTO commandes (utilisateur_id, marque_machine, date_livraison, adresse, commentaire) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $marque_machine, $date_livraison, $adresse, $commentaire]);
    } else {
        // Si pour une raison quelconque on n'a pas pu créer/récupérer l'utilisateur
        throw new Exception("Impossible de créer ou retrouver l'utilisateur.");
    }
    
    $pdo->commit();

    // --- 4. Redirection vers la page d'accueil avec un message de succès ---
    header('Location: passer_commande.php?success=1');
    exit();

} catch (Exception $e) {
    $pdo->rollBack();
    // En production, on loggerait l'erreur et afficherait une page d'erreur générique.
    die("Erreur lors de l'enregistrement de la commande : " . $e->getMessage());
}
?>
