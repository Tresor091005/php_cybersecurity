<?php
// Fichier: db.php
// Description: Gère la connexion à la base de données via PDO.

// --- À MODIFIER AVEC VOS INFORMATIONS ---
$db_host = 'localhost';       // Ou 'localhost'
$db_name = 'commande_cli'; // Le nom de votre base de données
$db_user = 'admin';           // Votre nom d'utilisateur pour la BDD
$db_pass = 'PHPp@ss';               // Votre mot de passe pour la BDD
// -----------------------------------------

$charset = 'utf8mb4';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (\PDOException $e) {
    // En cas d'échec de connexion, on arrête tout et on affiche une erreur.
    // Dans un vrai projet, on loggerait cette erreur plutôt que de l'afficher.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
