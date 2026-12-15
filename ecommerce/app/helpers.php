
<?php

/**
 * Rend une page complète :
 * header + contenu + footer dans le layout.
 *
 * Usage : page('home', ['titre' => 'Accueil']);
 */
function page(string $vue, array $donnees = []): void
{
    // Récupération des catégories depuis SQLite
    $categories = liste_categories();

    // Préparation des données du header
    $donneesHeader = $donnees;
    $donneesHeader['categories'] = $categories;

    // Chargement des différentes parties de la page
    Flight::render('partials/header', $donneesHeader, 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');

    // Affichage du layout complet
    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'Hexashop'
    ]);
}
