<?php
// Fichier: header.php
// Description: En-tête HTML commun, gestion de l'utilisateur connecté et du CSRF.

// --- Démarrage de l'application ---
// Charge la config, la DB, les fonctions et initialise la session.
require_once __DIR__ . '/../bootstrap.php';

// --- Récupération de l'utilisateur connecté ---
$_current_user = null;
if (isset($_SESSION['user_id'])) {
    // $_pdo est disponible grâce à bootstrap.php -> db.php
    $_current_user = find_user_by_id($_SESSION['user_id']);
    
    // Si l'utilisateur n'existe plus en base, on détruit la session
    if (!$_current_user) {
        session_destroy();
        // On s'assure que $_current_user est bien null pour le reste de la page
        $_current_user = null;
    }
}

// --- Protection CSRF ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$_csrf_token = $_SESSION['csrf_token'];

// --- Variables Utiles ---
$_currentPage = basename($_SERVER['PHP_SELF']);
$_is_logged_in = $_current_user !== null;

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
                    
                    <?php if ($_is_logged_in): ?>
                        
                        <?php // Liens pour les rôles 'admin' ou 'manager' ?>
                        <?php if (in_array($_current_user['role'], ['admin', 'manager'])): ?>
                            <?php if ($_currentPage !== 'dashboard.php'): ?>
                                <a href="dashboard.php" class="py-2 px-2 font-medium text-gray-500 rounded hover:bg-blue-500 hover:text-white transition duration-300">Dashboard</a>
                            <?php endif; ?>

                        <?php // Liens pour le rôle 'client' ?>
                        <?php else: ?>
                            <?php if ($_currentPage !== 'commandes.php'): ?>
                                <a href="commandes.php" class="py-2 px-2 font-medium text-gray-500 rounded hover:bg-blue-500 hover:text-white transition duration-300">Mes Commandes</a>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <a href="traitements/deconnexion.php" class="py-2 px-2 font-medium text-white bg-red-500 rounded hover:bg-red-400 transition duration-300">Déconnexion</a>

                    <?php else: ?>
                        <a href="connexion.php" class="py-2 px-2 font-medium text-white bg-blue-500 rounded hover:bg-blue-400 transition duration-300">Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <main class="container mx-auto p-8">

