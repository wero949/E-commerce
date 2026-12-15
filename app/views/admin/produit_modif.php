<section class="section" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h2>Modifier le produit #<?= (int)$produit['id'] ?></h2>

                <?php if (!empty($erreur)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <form method="POST" action="/admin/produits/<?= (int)$produit['id'] ?>/modifier" enctype="multipart/form-data" style="margin-top: 20px;">
                    <div class="form-group">
                        <label for="nom">Nom du produit *</label>
                        <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($_POST['nom'] ?? $produit['nom']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="id_categorie">Catégorie *</label>
                        <?php $catCourante = (int)($_POST['id_categorie'] ?? $produit['id_categorie']); ?>
                        <select name="id_categorie" id="id_categorie" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <?php $selected = ($catCourante === (int)$cat['id']) ? 'selected' : ''; ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $selected ?>><?= htmlspecialchars($cat['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" step="0.01" min="0.01" name="prix" id="prix" class="form-control" value="<?= htmlspecialchars($_POST['prix'] ?? $produit['prix']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control"><?= htmlspecialchars($_POST['description'] ?? ($produit['description'] ?? '')) ?></textarea>
                    </div>

                    <?php if (!empty($produit['image'])): ?>
                        <div class="form-group">
                            <label>Image actuelle</label><br>
                            <img src="<?= htmlspecialchars($produit['image']) ?>" alt="" style="width: 90px; height: 90px; object-fit: cover;">
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="image">Nouvelle image (optionnel)</label>
                        <input type="file" name="image" id="image" class="form-control-file" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-dark">Mettre à jour</button>
                    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</section>
