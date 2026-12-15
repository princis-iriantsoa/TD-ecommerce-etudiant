<?php

function liste_categories() {
    $db = Flight::db();

    $sql = "SELECT * FROM categorie";

    $stmt = $db->query($sql);

    return $stmt->fetchAll();
}