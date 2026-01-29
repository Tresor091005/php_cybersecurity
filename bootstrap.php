<?php
// Fichier: bootstrap.php
// Description: Fichier de démarrage central pour l'application.
// Charge les configurations, les dépendances et initialise la session.

// --- Inclusions des fichiers essentiels ---
// Utiliser require_once pour éviter les inclusions multiples.
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/db/db.php'; // Fournit la connexion $pdo
require_once __DIR__ . '/db/queries.php';

// --- Configuration de sécurité et démarrage de la session ---
// N'accepter que les cookies pour les sessions
ini_set('session.use_only_cookies', 1);
// S'assurer que les cookies ne sont accessibles que via HTTP (empêche l'accès via JS)
ini_set('session.cookie_httponly', 1);

// Démarrer la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// NOTE: Pour la production, il est crucial d'activer le cookie sécurisé si vous utilisez HTTPS
// ini_set('session.cookie_secure', 1); 
// Et de définir SameSite pour une protection CSRF
// ini_set('session.cookie_samesite', 'Lax');

?>
