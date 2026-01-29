<?php
// Fichier: db.php
// Description: Gère la connexion singleton à la base de données via PDO.

require_once __DIR__ . '/../config/config.php';

/**
 * Retourne une instance unique de la connexion PDO (Singleton).
 *
 * @return PDO
 */
function get_pdo_connection(): PDO {
    // La variable static persiste durant toute la durée de la requête.
    static $pdo = null;

    // Si la connexion n'a pas encore été établie, on la crée.
    if ($pdo === null) {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            if (DB_DRIVER === 'mysql') {
                $charset = 'utf8mb4';
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=$charset";
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } elseif (DB_DRIVER === 'sqlite') {
                $db_path = __DIR__ . '/commande_cli.db';
                $dsn = "sqlite:$db_path";
                $pdo = new PDO($dsn, null, null, $options);
            } else {
                die("Driver de base de données non supporté. Veuillez choisir 'mysql' ou 'sqlite'.");
            }
        } catch (\PDOException $e) {
            // En cas d'échec de la connexion, on arrête tout.
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    // On retourne l'instance de connexion (nouvelle ou existante).
    return $pdo;
}

?>
