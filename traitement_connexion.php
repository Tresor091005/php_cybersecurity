<?php
// Fichier: traitement_connexion.php
// Description: Gère la logique de connexion en se basant sur l'email.

// On démarre la session pour pouvoir stocker les informations de l'utilisateur
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';

// --- Vérification du token CSRF ---
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Erreur de validation CSRF.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: connexion.php');
    exit();
}

$email = strtolower(trim($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: connexion.php?error=invalid_email');
    exit();
}

// --- Recherche de l'utilisateur dans la base de données ---
$stmt = $pdo->prepare("SELECT id, prenom, role FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    // --- L'utilisateur est trouvé, on régénère l'ID de session pour la sécurité ---
    session_regenerate_id(true);
    
    // On stocke ses infos en session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_prenom'] = $user['prenom'];
    $_SESSION['user_role'] = $user['role'];

    // --- On redirige en fonction de son rôle ---
    if ($user['role'] === 'admin' || $user['role'] === 'manager') {
        header('Location: dashboard.php');
    } else { // 'client'
        header('Location: commandes.php');
    }
    exit();

} else {
    // --- L'utilisateur n'est pas trouvé, on redirige avec une erreur ---
    header('Location: connexion.php?error=not_found');
    exit();
}
?>
