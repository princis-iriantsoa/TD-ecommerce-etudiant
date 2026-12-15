
<?php

/**
 * Récupère toutes les catégories enregistrées
 * dans la base de données.
 */
function liste_categories(): array
{
    $db = Flight::db();

    $sql = "SELECT id, nom FROM categorie ORDER BY id ASC";

    $stmt = $db->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
