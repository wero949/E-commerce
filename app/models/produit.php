<?php

function produits_par_categorie(int $idCategorie): array
{
    $db = Flight::db();
    $stmt = $db->prepare(
        'SELECT id, categorie_id, nom, prix, note, description, photo
         FROM produit
         WHERE categorie_id = :cat_id
         ORDER BY id ASC'
    );
    $stmt->execute([':cat_id' => $idCategorie]);
    return $stmt->fetchAll();
}

function fiche_produit(int $id): ?array
{
    $db = Flight::db();
    $stmt = $db->prepare(
        'SELECT id, categorie_id, nom, prix, note, description, photo
         FROM produit
         WHERE id = :id'
    );
    $stmt->execute([':id' => $id]);
    $produit = $stmt->fetch();
    return $produit ?: null;
}

function photos_produit(int $idProduit): array
{
    $db = Flight::db();
    $stmt = $db->prepare(
        'SELECT id, produit_id, fichier
         FROM photo_produit
         WHERE produit_id = :prod_id
         ORDER BY id ASC'
    );
    $stmt->execute([':prod_id' => $idProduit]);
    return $stmt->fetchAll();
}
