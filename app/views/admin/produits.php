<section class="section" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="container">
        <div class="row" style="margin-bottom: 20px;">
            <div class="col-lg-6">
                <h2>Backoffice — Produits</h2>
            </div>
            <div class="col-lg-6 text-right">
                <a href="/admin/produits/ajout" class="btn btn-dark">+ Ajouter un produit</a>
            </div>
        </div>

        <?php if (!empty($_GET['ajout']) && $_GET['ajout'] === 'ok'): ?>
            <div class="alert alert-success">Produit ajouté avec succès.</div>
        <?php endif; ?>
        <?php if (!empty($_GET['modif']) && $_GET['modif'] === 'ok'): ?>
            <div class="alert alert-success">Produit modifié avec succès.</div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td>
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="" style="width: 60px; height: 60px; object-fit: cover;">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['nom']) ?></td>
                            <td><?= htmlspecialchars($p['categorie_nom'] ?? '-') ?></td>
                            <td><?= number_format((float)$p['prix'], 2, ',', ' ') ?> €</td>
                            <td>
                                <a href="/admin/produits/<?= (int)$p['id'] ?>/modifier" class="btn btn-sm btn-primary">Modifier</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
