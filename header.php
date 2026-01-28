<?php
// Fichier: header.php
// Description: En-tête HTML commun à toutes les pages, incluant TailwindCSS et la navigation.

// --- Configuration de sécurité de la session ---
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

// --- Protection CSRF ---
// Générer un token CSRF s'il n'existe pas déjà dans la session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Get the current page name
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-projet de Commande</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <nav class="bg-white shadow-md">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between">
                <div class="flex space-x-7">
                    <div>
                        <a href="index.php" class="flex items-center py-4 px-2">
                            <span class="font-semibold text-gray-500 text-lg">Système de Commande</span>
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-3 ">
                    <a href="passer_commande.php" class="py-2 px-2 font-medium text-gray-500 rounded hover:bg-blue-500 hover:text-white transition duration-300">Passer une commande</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] === 'client'): ?>
                            <?php if ($currentPage !== 'commandes.php'): ?>
                                <a href="commandes.php" class="py-2 px-2 font-medium text-gray-500 rounded hover:bg-blue-500 hover:text-white transition duration-300">Mes Commandes</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if ($currentPage !== 'dashboard.php'): ?>
                                <a href="dashboard.php" class="py-2 px-2 font-medium text-gray-500 rounded hover:bg-blue-500 hover:text-white transition duration-300">Dashboard</a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="deconnexion.php" class="py-2 px-2 font-medium text-white bg-red-500 rounded hover:bg-red-400 transition duration-300">Déconnexion</a>
                    <?php else: ?>
                        <a href="connexion.php" class="py-2 px-2 font-medium text-white bg-blue-500 rounded hover:bg-blue-400 transition duration-300">Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main class="container mx-auto p-8">

