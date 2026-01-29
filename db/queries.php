<?php
// Fichier: db/queries.php
// Description: Regroupe toutes les fonctions qui interagissent avec la base de données.

/**
 * Exécute une série d'opérations dans une transaction PDO.
 *
 * @param callable $callback La fonction à exécuter dans la transaction.
 * @throws Exception Si une erreur survient durant la transaction.
 */
function perform_transaction(callable $callback): void {
    $pdo = get_pdo_connection();
    try {
        $pdo->beginTransaction();
        $callback();
        $pdo->commit();
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // On relance l'exception pour qu'elle soit gérée par le code appelant.
        throw $e;
    }
}

/**
 * Trouve un utilisateur par son ID.
 *
 * @param int $id L'ID de l'utilisateur.
 * @return array|false Les données de l'utilisateur ou false si non trouvé.
 */
function find_user_by_id(int $id) {
    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Trouve un utilisateur par son email.
 *
 * @param string $email L'email de l'utilisateur.
 * @return array|false Les données de l'utilisateur ou false si non trouvé.
 */
function find_user_by_email(string $email) {
    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

/**
 * Récupère toutes les commandes d'un utilisateur spécifique.
 *
 * @param int $userId L'ID de l'utilisateur.
 * @return array La liste des commandes.
 */
function find_commandes_for_user(int $userId): array {
    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Récupère toutes les commandes avec les détails de l'utilisateur associé.
 *
 * @return array La liste des commandes.
 */
function find_all_commandes_with_details(): array {
    $pdo = get_pdo_connection();
    $stmt = $pdo->query(
       "SELECT c.*, u.prenom, u.nom, u.email 
        FROM commandes c
        JOIN utilisateurs u ON c.utilisateur_id = u.id
        ORDER BY c.created_at DESC"
    );
    return $stmt->fetchAll();
}

/**
 * Crée un nouvel utilisateur.
 *
 * @param string $nom
 * @param string $prenom
 * @param string $sexe
 * @param int $age
 * @param string $email
 * @return int L'ID du nouvel utilisateur.
 */
function create_user(string $nom, string $prenom, string $sexe, int $age, string $email): int {
    $pdo = get_pdo_connection();
    $sql = "INSERT INTO utilisateurs (nom, prenom, sexe, age, email) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $sexe, $age, $email]);
    return (int)$pdo->lastInsertId();
}

/**
 * Crée une nouvelle commande.
 *
 * @param int $userId
 * @param string $marque_machine
 * @param string $date_livraison
 * @param string $adresse
 * @param string|null $commentaire
 * @return bool
 */
function create_commande(int $userId, string $marque_machine, string $date_livraison, string $adresse, ?string $commentaire): bool {
    $pdo = get_pdo_connection();
    $sql = "INSERT INTO commandes (utilisateur_id, marque_machine, date_livraison, adresse, commentaire) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$userId, $marque_machine, $date_livraison, $adresse, $commentaire]);
}

/**
 * Met à jour le statut d'une commande.
 *
 * @param int $commandeId
 * @param string $statut
 * @return bool
 */
function update_commande_status(int $commandeId, string $statut): bool {
    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
    return $stmt->execute([$statut, $commandeId]);
}

/**
 * Supprime une commande par son ID.
 *
 * @param int $commandeId
 * @return bool
 */
function delete_commande(int $commandeId): bool {
    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("DELETE FROM commandes WHERE id = ?");
    return $stmt->execute([$commandeId]);
}

// ==================================================================
// FONCTIONS POUR LE SEEDING (db/seed.php)
// ==================================================================

/**
 * Crée les tables de la base de données si elles n'existent pas.
 */
function create_tables(): void {
    $pdo = get_pdo_connection();
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

    if ($driver === 'mysql') {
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
    } else { // sqlite
        $sqlUsers = "
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nom VARCHAR(100) NOT NULL,
            prenom VARCHAR(100) NOT NULL,
            sexe TEXT CHECK(sexe IN ('homme', 'femme', 'autre')) NOT NULL,
            age INT,
            email VARCHAR(255) NOT NULL UNIQUE,
            role TEXT CHECK(role IN ('client', 'manager', 'admin')) NOT NULL DEFAULT 'client',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );";
        $sqlCommandes = "
        CREATE TABLE IF NOT EXISTS commandes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            utilisateur_id INT NOT NULL,
            marque_machine VARCHAR(255) NOT NULL,
            date_livraison DATE NOT NULL,
            adresse TEXT NOT NULL,
            commentaire TEXT,
            statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
        );";
    }

    $pdo->exec($sqlUsers);
    $pdo->exec($sqlCommandes);
}

/**
 * Insère les utilisateurs initiaux (admin, manager).
 */
function seed_initial_users(): void {
    $pdo = get_pdo_connection();
    
    // On charge les données depuis le fichier de configuration
    $seed_data = require __DIR__ . '/../config/seed.php';
    $usersToSeed = $seed_data['users'] ?? [];

    if (empty($usersToSeed)) {
        echo "Aucun utilisateur à ajouter depuis le fichier de seed.<br>";
        return;
    }

    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    $sql = ($driver === 'mysql')
        ? "INSERT IGNORE INTO utilisateurs (nom, prenom, sexe, age, email, role) VALUES (:nom, :prenom, :sexe, :age, :email, :role)"
        : "INSERT OR IGNORE INTO utilisateurs (nom, prenom, sexe, age, email, role) VALUES (:nom, :prenom, :sexe, :age, :email, :role)";

    $stmt = $pdo->prepare($sql);

    foreach ($usersToSeed as $user) {
        $stmt->execute($user);
        echo "Utilisateur " . htmlspecialchars($user['prenom']) . " (" . htmlspecialchars($user['email']) . ") créé ou déjà existant.<br>";
    }
}


