<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', array_merge(['titre' => 'Hexashop'], $donnees));
}

Flight::route('GET /', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('GET /categorie/@id', function (string $id) {
    $idCat = (int) $id;
    $categorie = trouver_categorie($idCat);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $produits = produits_par_categorie($idCat);
    page('produits', [
        'titre' => $categorie['nom'],
        'categorie' => $categorie,
        'produits' => $produits,
    ]);
});

Flight::route('GET /produit/@id', function (string $id) {
    $idProd = (int) $id;
    $produit = fiche_produit($idProd);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $photos = photos_produit($idProd);
    page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'photos' => $photos,
    ]);
});

Flight::start();
