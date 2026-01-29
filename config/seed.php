<?php
// Fichier: config/seed.php
// Description: Contient les données initiales pour le remplissage de la base de données.

return [
    'users' => [
        [
            'nom' => 'Admin',
            'prenom' => 'Super',
            'sexe' => 'homme',
            'age' => 20,
            'email' => 'admin@gmail.com',
            'role' => 'admin'
        ],
        [
            'nom' => 'Manager',
            'prenom' => 'Gérant',
            'sexe' => 'femme',
            'age' => 45,
            'email' => 'manager@gmail.com',
            'role' => 'manager'
        ]
    ]
];
