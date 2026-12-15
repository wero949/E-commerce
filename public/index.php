<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

$dbPath = __DIR__ . '/../data/shop.db';
$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
Flight::set('db', $pdo);

function page($vue, $data = []) {
    extract($data);
    $categories = listeCategories();

    ob_start();
    require __DIR__ . '/../app/views/partials/header.php';
    $header = ob_get_clean();

    ob_start();
    require __DIR__ . '/../app/views/' . $vue;
    $contenu = ob_get_clean();

    ob_start();
    require __DIR__ . '/../app/views/partials/footer.php';
    $footer = ob_get_clean();

    require __DIR__ . '/../app/views/layout.php';
}

function enregistrerUploadProduit($champFichier, $imageParDefaut) {
    if (empty($_FILES[$champFichier]['name']) || $_FILES[$champFichier]['error'] !== UPLOAD_ERR_OK) {
        return $imageParDefaut;
    }
    $ext = strtolower(pathinfo($_FILES[$champFichier]['name'], PATHINFO_EXTENSION));
    $autorisees = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $autorisees, true)) {
        return $imageParDefaut;
    }
    $base = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($_FILES[$champFichier]['name'], PATHINFO_FILENAME));
    $nomFichier = time() . '_' . $base . '.' . $ext;
    $destination = __DIR__ . '/uploads/' . $nomFichier;
    if (move_uploaded_file($_FILES[$champFichier]['tmp_name'], $destination)) {
        return '/uploads/' . $nomFichier;
    }
    return $imageParDefaut;
}

Flight::route('GET /', function () {
    $produits = listeProduits();
    page('home.php', [
        'titre' => 'Accueil',
        'produits' => $produits
    ]);
});

Flight::route('GET /categorie/@id', function ($id) {
    $categorie = getCategorieById($id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $produits = listeProduitsParCategorie($id);
    page('produits.php', [
        'titre' => $categorie['nom'],
        'categorie' => $categorie,
        'produits' => $produits
    ]);
});

Flight::route('GET /produit/@id', function ($id) {
    $produit = getProduitById($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche.php', [
        'titre' => $produit['nom'],
        'produit' => $produit
    ]);
});

Flight::route('GET /admin/produits', function () {
    $produits = listeProduits();
    page('admin/produits.php', [
        'titre' => 'Backoffice - Produits',
        'produits' => $produits
    ]);
});

Flight::route('GET /admin/produits/ajout', function () {
    $categories = listeCategories();
    page('admin/produit_ajout.php', [
        'titre' => 'Ajouter un produit',
        'categories' => $categories,
        'erreur' => null
    ]);
});

Flight::route('POST /admin/produits/ajout', function () {
    $nom = trim($_POST['nom'] ?? '');
    $idCategorie = (int)($_POST['id_categorie'] ?? 0);
    $prix = (float)($_POST['prix'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($nom === '' || $idCategorie <= 0 || $prix <= 0) {
        $categories = listeCategories();
        page('admin/produit_ajout.php', [
            'titre' => 'Ajouter un produit',
            'categories' => $categories,
            'erreur' => 'Veuillez renseigner un nom, une catégorie et un prix supérieur à 0.'
        ]);
        return;
    }

    $imagePath = enregistrerUploadProduit('image', '/assets/images/men-01.jpg');
    ajouterProduit($nom, $description, $prix, $idCategorie, $imagePath);
    Flight::redirect('/admin/produits?ajout=ok');
});

Flight::route('GET /admin/produits/@id/modifier', function ($id) {
    $produit = getProduitById($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $categories = listeCategories();
    page('admin/produit_modif.php', [
        'titre' => 'Modifier un produit',
        'produit' => $produit,
        'categories' => $categories,
        'erreur' => null
    ]);
});

Flight::route('POST /admin/produits/@id/modifier', function ($id) {
    $produit = getProduitById($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }

    $nom = trim($_POST['nom'] ?? '');
    $idCategorie = (int)($_POST['id_categorie'] ?? 0);
    $prix = (float)($_POST['prix'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($nom === '' || $idCategorie <= 0 || $prix <= 0) {
        $categories = listeCategories();
        page('admin/produit_modif.php', [
            'titre' => 'Modifier un produit',
            'produit' => $produit,
            'categories' => $categories,
            'erreur' => 'Veuillez renseigner un nom, une catégorie et un prix supérieur à 0.'
        ]);
        return;
    }

    $imageBase = !empty($produit['image']) ? $produit['image'] : '/assets/images/men-01.jpg';
    $imagePath = enregistrerUploadProduit('image', $imageBase);
    modifierProduit($id, $nom, $description, $prix, $idCategorie, $imagePath);
    Flight::redirect('/admin/produits?modif=ok');
});

Flight::start();
