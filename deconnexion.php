<?php
// Fichier: deconnexion.php
// Description: Détruit la session de l'utilisateur et le redirige vers la page de connexion.

// On s'assure que la session est bien démarrée avant de la manipuler.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// On vide le tableau de session.
$_SESSION = [];

// Si on utilise des cookies de session, on les détruit.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalement, on détruit la session.
session_destroy();

// On redirige l'utilisateur vers la page de connexion.
header("Location: connexion.php");
exit();
?>
