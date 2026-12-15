<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span><?= htmlspecialchars($produit['categorie_nom'] ?? 'Boutique') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="left-images">
                    <?php $imgSrc = !empty($produit['image']) ? $produit['image'] : '/assets/images/single-product-01.jpg'; ?>
                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" style="width: 100%; max-height: 500px; object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                    <span class="price"><?= number_format((float)$produit['prix'], 2, ',', ' ') ?> €</span>
                    <p><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></p>

                    <div class="quantity-content" style="margin-top: 20px;">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus" onclick="majTotal()">
                                <input type="number" step="1" min="1" id="qtyInput" name="quantity" value="1" class="input-text qty text" size="4" onchange="majTotal()">
                                <input type="button" value="+" class="plus" onclick="majTotal()">
                            </div>
                        </div>
                    </div>

                    <div class="total" style="margin-top: 20px;">
                        <h4>Total : <span id="totalPrix"><?= number_format((float)$produit['prix'], 2, ',', ' ') ?></span> €</h4>
                        <div class="main-border-button" style="margin-top: 15px;">
                            <a href="/categorie/<?= (int)$produit['id_categorie'] ?>">Retour à la catégorie</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function majTotal() {
    var prixUnitaire = <?= (float)$produit['prix'] ?>;
    var input = document.getElementById('qtyInput');
    var qte = parseInt(input.value, 10);
    if (isNaN(qte) || qte < 1) {
        qte = 1;
        input.value = 1;
    }
    var total = (prixUnitaire * qte).toFixed(2).replace('.', ',');
    document.getElementById('totalPrix').textContent = total;
}
</script>
