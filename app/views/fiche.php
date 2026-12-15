cd ~/wero/web/web/ecommerce

cat << 'EOF' > app/views/fiche.php
<?php
$nomProduit = htmlspecialchars((string) ($produit['nom'] ?? ''), ENT_QUOTES, 'UTF-8');
$descriptionProduit = nl2br(htmlspecialchars((string) ($produit['description'] ?? ''), ENT_QUOTES, 'UTF-8'));
$prixUnitaire = (float) ($produit['prix'] ?? 0);
$note = max(1, min(5, (int) ($produit['note'] ?? 5)));

$photos = $photos ?? [];
if (empty($photos) && !empty($produit['photo'])) {
    $photos[] = ['fichier' => $produit['photo']];
}
if (empty($photos)) {
    $photos[] = ['fichier' => 'single-product-01.jpg'];
}
?>

<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= $nomProduit ?></h2>
                    <span>Détails du produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <?php foreach ($photos as $ph): ?>
                        <?php
                        $fichier = basename((string) ($ph['fichier'] ?? 'single-product-01.jpg'));
                        $src = file_exists(__DIR__ . '/../../public/uploads/' . $fichier)
                            ? '/uploads/' . htmlspecialchars($fichier, ENT_QUOTES, 'UTF-8')
                            : '/assets/images/' . htmlspecialchars($fichier, ENT_QUOTES, 'UTF-8');
                        ?>
                        <img src="<?= $src ?>" alt="<?= $nomProduit ?>">
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= $nomProduit ?></h4>
                    <span class="price">$<?= number_format($prixUnitaire, 2, '.', '') ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < $note; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <p><?= $descriptionProduit ?></p>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus">
                                <input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode="">
                                <input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <div class="total">
                        <h4>Total : <span id="total-prix">$<?= number_format($prixUnitaire, 2, '.', '') ?></span></h4>
                        <div class="main-border-button">
                            <a href="/categorie/<?= (int) ($produit['categorie_id'] ?? 1) ?>">Retour à la catégorie</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const prixUnitaire = <?= json_encode($prixUnitaire) ?>;
    const qtyInput = document.querySelector('.quantity input.qty');
    const totalEl = document.getElementById('total-prix');

    function majTotal() {
        if (!qtyInput || !totalEl) return;
        const qte = Math.max(1, parseInt(qtyInput.value, 10) || 1);
        totalEl.textContent = '$' + (prixUnitaire * qte).toFixed(2);
    }

    if (qtyInput) {
        qtyInput.addEventListener('change', majTotal);
        qtyInput.addEventListener('input', majTotal);
        document.querySelectorAll('.quantity .plus, .quantity .minus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setTimeout(majTotal, 0);
            });
        });
    }
})();
</script>
