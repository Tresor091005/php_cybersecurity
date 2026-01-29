# Système de Gestion de Commandes

Ce mini-projet est une application web simple pour passer et suivre des commandes.

## Démarrage Rapide

Pour commencer, vous devez initialiser la base de données. Par défaut, le projet utilise **SQLite**, donc aucune configuration de serveur de base de données n'est requise.

Exécutez la commande suivante à la racine du projet pour créer les tables et y insérer des utilisateurs de test (définis dans `config/seed.php`) :

```bash
php db/seed.php
```

Une fois cette étape terminée, vous pouvez lancer un serveur PHP et accéder au site. Par exemple :
```bash
php -S localhost:8000
```

## Configuration

Le projet est conçu pour être facilement configurable.

### 1. Fichier de configuration principal (`config/config.php`)

Ce fichier vous permet de personnaliser plusieurs aspects de l'application :

- **Changer de base de données** :
  Vous pouvez basculer de `sqlite` à `mysql` en modifiant la constante `DB_DRIVER`.
  ```php
  // Choisissez votre driver: 'mysql' ou 'sqlite'
  define('DB_DRIVER', 'mysql');
  ```
  Si vous choisissez `mysql`, assurez-vous de bien remplir les informations de connexion :
  ```php
  define('DB_HOST', 'votre_hote');
  define('DB_NAME', 'votre_db');
  define('DB_USER', 'votre_utilisateur');
  define('DB_PASS', 'votre_mot_de_passe');
  ```

- **Personnaliser les statuts et les sexes** :
  Vous pouvez facilement éditer les statuts de commande, les couleurs associées (classes Tailwind CSS) et les sexes disponibles pour les utilisateurs.
  ```php
  define('COMMANDE_STATUSES', ['En attente', 'En préparation', 'Expédiée', 'Livrée', 'Annulée']);
  define('USER_SEXES', ['homme', 'femme', 'autre', 'préfère ne pas spécifier']);
  ```

### 2. Données initiales (`config/seed.php`)

Si vous souhaitez modifier, ajouter ou supprimer les utilisateurs créés lors du `seed`, éditez simplement ce fichier.

```php
// Fichier: config/seed.php
return [
    'users' => [
        [
            'nom' => 'Admin',
            'prenom' => 'Super',
            'sexe' => 'homme',
            'age' => 30,
            'email' => 'admin@example.com',
            'role' => 'admin'
        ],
        // Ajoutez d'autres utilisateurs ici
    ]
];
```

## Structure du Projet

- `config/`: Contient les fichiers de configuration (`config.php`) et les données de seeding (`seed.php`).
- `db/`:
  - `db.php`: Gère la connexion à la base de données (vous n'avez normalement pas besoin de le modifier).
  - `queries.php`: Centralise toutes les fonctions qui exécutent des requêtes SQL. Si vous avez besoin d'une nouvelle requête, ajoutez la fonction ici.
  - `seed.php`: Le script pour initialiser la base de données.
- `includes/`: Contient les parties réutilisables du template HTML, comme l'en-tête (`header.php`) et le pied de page (`footer.php`).
- `traitements/`: Contient toute la logique métier (connexion, déconnexion, traitement des formulaires de commande, etc.).
- **À la racine** :
  - `bootstrap.php`: Un fichier d'amorçage qui charge toutes les dépendances nécessaires (config, DB, fonctions) en une seule fois.
  - Les fichiers `.php` comme `index.php`, `passer_commande.php`, `connexion.php` sont les pages visibles par l'utilisateur.
