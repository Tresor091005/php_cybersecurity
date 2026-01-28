<?php
// Fichier: seed.php
// Description: Crée la structure des tables et insère des utilisateurs de base (admin, manager).
// À exécuter une seule fois !

require 'db.php';

try {
    echo "Début du seeding...\n<br>";

    // --- Création de la table 'utilisateurs' ---
    $sqlUsers = "
    CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        prenom VARCHAR(100) NOT NULL,
        sexe ENUM('homme', 'femme', 'autre') NOT NULL,
        age INT,
        email VARCHAR(255) NOT NULL UNIQUE,
        role ENUM('client', 'manager', 'admin') NOT NULL DEFAULT 'client',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=INNODB;
    ";
    $pdo->exec($sqlUsers);
    echo "Table 'utilisateurs' créée ou déjà existante.\n<br>";

    // --- Création de la table 'commandes' ---
    $sqlCommandes = "
    CREATE TABLE IF NOT EXISTS commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        utilisateur_id INT NOT NULL,
        marque_machine VARCHAR(255) NOT NULL,
        date_livraison DATE NOT NULL,
        adresse TEXT NOT NULL,
        commentaire TEXT,
        statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
    ) ENGINE=INNODB;
    ";
    $pdo->exec($sqlCommandes);
    echo "Table 'commandes' créée ou déjà existante.\n<br>";

    // --- Insertion des utilisateurs par défaut (Admin et Manager) ---
    // On utilise INSERT IGNORE pour ne pas créer de doublon si l'email existe déjà
    $usersToSeed = [
        [
            'nom' => 'Admin',
            'prenom' => 'Super',
            'sexe' => 'autre',
            'age' => 99,
            'email' => 'admin@example.com',
            'role' => 'admin'
        ],
        [
            

            
            'nom' => 'Manager',
            'prenom' => 'Gérant',
            'sexe' => 'autre',
            'age' => 45,
            'email' => 'manager@example.com',
            'role' => 'manager'
        ]
    ];

    $stmt = $pdo->prepare(
        "INSERT IGNORE INTO utilisateurs (nom, prenom, sexe, age, email, role) 
         VALUES (:nom, :prenom, :sexe, :age, :email, :role)"
    );

    foreach ($usersToSeed as $user) {
        $stmt->execute($user);
        echo "Utilisateur " . htmlspecialchars($user['prenom']) . " (" . htmlspecialchars($user['email']) . ") créé ou déjà existant.\n<br>";
    }

    echo "Seeding terminé avec succès !\n<br>";

} catch (PDOException $e) {
    die("Erreur lors du seeding de la base de données : " . $e->getMessage());
}
?>
