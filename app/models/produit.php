<?php

function listeProduits() {
    $db = Flight::get('db');
    $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            LEFT JOIN categorie c ON p.id_categorie = c.id
            ORDER BY p.id DESC";
    $stmt = $db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function listeProduitsParCategorie($idCategorie) {
    $db = Flight::get('db');
    $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            LEFT JOIN categorie c ON p.id_categorie = c.id
            WHERE p.id_categorie = :id_categorie
            ORDER BY p.id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id_categorie' => (int)$idCategorie]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProduitById($id) {
    $db = Flight::get('db');
    $sql = "SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            LEFT JOIN categorie c ON p.id_categorie = c.id
            WHERE p.id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => (int)$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function ajouterProduit($nom, $description, $prix, $idCategorie, $image) {
    $db = Flight::get('db');
    $sql = "INSERT INTO produit (nom, description, prix, id_categorie, image)
            VALUES (:nom, :description, :prix, :id_categorie, :image)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => (float)$prix,
        ':id_categorie' => (int)$idCategorie,
        ':image' => $image
    ]);
    return $db->lastInsertId();
}

function modifierProduit($id, $nom, $description, $prix, $idCategorie, $image) {
    $db = Flight::get('db');
    $sql = "UPDATE produit
            SET nom = :nom,
                description = :description,
                prix = :prix,
                id_categorie = :id_categorie,
                image = :image
            WHERE id = :id";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':id' => (int)$id,
        ':nom' => $nom,
        ':description' => $description,
        ':prix' => (float)$prix,
        ':id_categorie' => (int)$idCategorie,
        ':image' => $image
    ]);
}
