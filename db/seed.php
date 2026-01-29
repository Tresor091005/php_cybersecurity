<?php
// Fichier: seed.php
// Description: Crée la structure des tables et insère des utilisateurs de base (admin, manager).
// À exécuter une seule fois !

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/queries.php';

try {
    echo "Début du seeding...<br>";

    // --- Création des tables ---
    create_tables();
    echo "Table 'utilisateurs' créée ou déjà existante.<br>";
    echo "Table 'commandes' créée ou déjà existante.<br>";

    // --- Insertion des utilisateurs par défaut (Admin et Manager) ---
    seed_initial_users();

    echo "Seeding terminé avec succès !<br>";

} catch (PDOException $e) {
    die("Erreur lors du seeding de la base de données : " . $e->getMessage());
}
?>
