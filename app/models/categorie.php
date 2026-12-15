<?php

function toutes_categories(): array
{
    $db = Flight::db();
    $stmt = $db->query('SELECT id, nom FROM categorie ORDER BY id ASC');
    return $stmt->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $db = Flight::db();
    $stmt = $db->prepare('SELECT id, nom FROM categorie WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $cat = $stmt->fetch();
    return $cat ?: null;
}
