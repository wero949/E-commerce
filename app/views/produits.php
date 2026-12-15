cd ~/wero/web/web/ecommerce

cat << 'EOF' > app/views/produits.php
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($titre ?? 'Produits', ENT_QUOTES, 'UTF-8') ?></h2>
                    <span>Découvrez les articles disponibles dans cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php if (empty($produits)): ?>
                <div class="col-lg-12">
                    <p>Aucun produit dans cette catégorie pour le moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($produits as $produit): ?>
                    <?php
                    $idProduit = (int) $produit['id'];
                    $nomProduit = htmlspecialchars((string) $produit['nom'], ENT_QUOTES, 'UTF-8');
                    $prixProduit = number_format((float) $produit['prix'], 2, '.', '');
                    $photoNom = basename((string) ($produit['photo'] ?? 'men-01.jpg'));
                    $photoSrc = file_exists(__DIR__ . '/../../public/uploads/' . $photoNom)
                        ? '/uploads/' . htmlspecialchars($photoNom, ENT_QUOTES, 'UTF-8')
                        : '/assets/images/' . htmlspecialchars($photoNom, ENT_QUOTES, 'UTF-8');
                    $note = max(1, min(5, (int) ($produit['note'] ?? 5)));
                    ?>
                    <div class="col-lg-4">
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="/produit/<?= $idProduit ?>"><i class="fa fa-eye"></i></a></li>
                                        <li><a href="/produit/<?= $idProduit ?>"><i class="fa fa-star"></i></a></li>
                                        <li><a href="/produit/<?= $idProduit ?>"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <a href="/produit/<?= $idProduit ?>">
                                    <img src="<?= $photoSrc ?>" alt="<?= $nomProduit ?>">
                                </a>
                            </div>
                            <div class="down-content">
                                <h4><?= $nomProduit ?></h4>
                                <span>$<?= $prixProduit ?></span>
                                <ul class="stars">
                                    <?php for ($i = 0; $i < $note; $i++): ?>
                                        <li><i class="fa fa-star"></i></li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
EOF