
<?php

// Chargement de Composer et FlightPHP
require __DIR__ . '/../vendor/autoload.php';

// Chargement des fonctions générales
require __DIR__ . '/../app/helpers.php';

// Chargement du modèle des catégories
require __DIR__ . '/../app/models/categorie.php';

// Configuration du dossier des vues
Flight::set(
    'flight.views.path',
    __DIR__ . '/../app/views'
);

// Connexion à la base de données SQLite
Flight::register(
    'db',
    'PDO',
    ['sqlite:' . __DIR__ . '/../data/shop.db'],
    function ($pdo) {
        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );
    }
);

// Route de la page d'accueil
Flight::route('/', function () {
    page('home', [
        'titre' => 'Accueil'
    ]);
});

// Démarrage de FlightPHP
Flight::start();
