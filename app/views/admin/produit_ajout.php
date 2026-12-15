<section class="section" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <h2>Ajouter un produit</h2>

                <?php if (!empty($erreur)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <form method="POST" action="/admin/produits/ajout" enctype="multipart/form-data" style="margin-top: 20px;">
                    <div class="form-group">
                        <label for="nom">Nom du produit *</label>
                        <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="id_categorie">Catégorie *</label>
                        <select name="id_categorie" id="id_categorie" class="form-control" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($categories as $cat): ?>
                                <?php $selected = ((int)($_POST['id_categorie'] ?? 0) === (int)$cat['id']) ? 'selected' : ''; ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $selected ?>><?= htmlspecialchars($cat['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" step="0.01" min="0.01" name="prix" id="prix" class="form-control" value="<?= htmlspecialchars($_POST['prix'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Image produit</label>
                        <input type="file" name="image" id="image" class="form-control-file" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-dark">Enregistrer</button>
                    <a href="/admin/produits" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</section>
