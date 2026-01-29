<?php
// Fichier: traitement_connexion.php
// Description: Gère la logique de connexion en se basant sur l'email.

require_once __DIR__ . '/../bootstrap.php';

// --- Vérification du token CSRF ---
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Erreur de validation CSRF.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../connexion.php');
    exit();
}

$email = strtolower(trim($_POST['email'] ?? ''));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../connexion.php?error=invalid_email');
    exit();
}

// --- Recherche de l'utilisateur dans la base de données ---
$user = find_user_by_email($email);

if ($user) {
    // --- L'utilisateur est trouvé, on régénère l'ID de session pour la sécurité ---
    session_regenerate_id(true);
    
    // On stocke uniquement son ID en session
    $_SESSION['user_id'] = $user['id'];

    // --- On redirige en fonction de son rôle ---
    if ($user['role'] === 'admin' || $user['role'] === 'manager') {
        header('Location: ../dashboard.php');
    } else { // 'client'
        header('Location: ../commandes.php');
    }
    exit();

} else {
    // --- L'utilisateur n'est pas trouvé, on redirige avec une erreur ---
    header('Location: ../connexion.php?error=not_found');
    exit();
}
?>
