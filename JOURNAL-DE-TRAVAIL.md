# Journal de travail : TD E-commerce FlightPHP

> [!info] Consigne de rendu
> Fichier à remplir pendant le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.  
> Chaque ligne doit permettre d'identifier qui a fait quoi, quand, avec quel commit et quel prompt.

---

## 1. Identification

| Champ | Valeur |
| :--- | :--- |
| **Promotion / groupe** | P19 A |
| **Date du TD** | 15/12/2026 |
| **Dépôt Git (URL)** | `https://192.168.20.5/ETU005037/ecommerce-20261215.git` |
| **Branche rendue** | `main` |
| **Dernier commit rendu (hash)** | `414b77b` |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Andriambelomahefa | Maminirintsoa Tino | 5037 | `andriambelomahefa@gmail.com` | `[pseudo_etu5037] <andriambelomahefa@gmail.com>` |
| 2 | Randriamiharinjara | Sanda | 4730 | `sandarandriamiharinjara10@gmail.com` | `wero949 <sandarandriamiharinjara10@gmail.com>` |

> [!note] Configuration Git
> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

| Étape | Tâche                                                             | Responsable principal | Aide apportée par | Statut    | Commits (hash courts) |
| :---- | :---------------------------------------------------------------- | :-------------------- | :---------------- | :-------- | :-------------------- |
| 0     | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU 5037 (Tino)       | Gemini            | `terminé` | `cb43b7b`             |
| 1     | Table `categorie`, menu issu de la base                           | ETU 5037 (Tino)       | Gemini            | `terminé` | `68f5b0c`             |
| 2     | Table `produit`, liste des produits d'une catégorie               | ETU 5037 (Tino)       | Gemini            | `terminé` | `3429ead`             |
| 3     | Fiche produit                                                     | ETU 4730 (Sanda)      | Gemini            | `terminé` | `[hash_etape3]`       |
| 4     | Backoffice : ajout et liste                                       | ETU 4730 (Sanda)      | Gemini            | `terminé` | `[hash_etape4]`       |
| 5     | Backoffice : modification                                         | ETU 4730 (Sanda)      | Gemini            | `terminé` | `[hash_etape5]`       |
| 6     | Backoffice : suppression, photos multiples                        | ETU 4730 (Sanda)      | Gemini            | `terminé` | `3c9f65a`, `197f5e`   |
| 7     | CRUD catégorie, validations                                       | ETU 4730 (Sanda)      |                   | `à faire` |                       |

---

## 3. Journal chronologique

| Date       | Début | Fin   | Auteur                               | Étape | Travail réalisé                                                                                                                                                                             | Fichiers touchés                                                                                                                                                 | Commit(s)           | Résultat |
| :--------- | :---- | :---- | :----------------------------------- | :---- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | :--------------------------------------------------------------------------------------------------------------------------------------------------------------- | :------------------ | :------- |
| 15/12/2026 | 14:30 | 15:15 | Andriambelomahefa Maminirintsoa Tino | 0     | Installation FlightPHP via Composer, copie des assets, découpage en `layout.php`, `header.php`, `footer.php`, `home.php` avec chemins `/assets/...` et config `public/index.php`            | `composer.json`, `public/index.php`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`              | `cb43b7b`           | `OK`     |
| 15/12/2026 | 15:15 | 15:35 | Andriambelomahefa Maminirintsoa Tino | 1     | Création `sql/schema.sql` et `data/shop.db`, table `categorie` (`Men's`, `Women's`, `Kid's`), modèle `categorie.php`, boucle menu dans `header.php`                                         | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/views/partials/header.php`                                                                    | `68f5b0c`           | `OK`     |
| 15/12/2026 | 15:35 | 15:50 | Andriambelomahefa Maminirintsoa Tino | 2     | Table `produit` et 9 produits de test, modèle `produit.php`, vue `produits.php`, route `/categorie/@id`                                                                                     | `sql/schema.sql`, `data/shop.db`, `app/models/produit.php`, `app/views/produits.php`, `public/index.php`                                                         | `3429ead`           | `OK`     |
| 15/12/2026 | 16:25 | 16:28 | Randriamiharinjara Sanda             | 3     | Mise en place de `getProduitById()`, vue `app/views/fiche.php` avec calcul dynamique du total selon la quantité et route `GET /produit/@id`                                                 | `app/models/produit.php`, `app/views/fiche.php`, `public/index.php`                                                                                              | `[hash_etape3]`     | `OK`     |
| 15/12/2026 | 16:28 | 16:31 | Randriamiharinjara Sanda             | 4     | Mise en place de `ajouterProduit()`, vues `app/views/admin/produits.php` et `app/views/admin/produit_ajout.php`, upload image et routes `GET`/`POST /admin/produits/ajout`                  | `app/models/produit.php`, `app/views/admin/produits.php`, `app/views/admin/produit_ajout.php`, `public/index.php`, `public/uploads`                              | `[hash_etape4]`     | `OK`     |
| 15/12/2026 | 16:31 | 16:35 | Randriamiharinjara Sanda             | 5     | Mise en place de `modifierProduit()`, vue `app/views/admin/produit_modif.php`, conservation de l'image et routes `GET`/`POST /admin/produits/@id/modifier`                                  | `app/models/produit.php`, `app/views/admin/produit_modif.php`, `public/index.php`                                                                                | `[hash_etape5]`     | `OK`     |
| 15/12/2026 | 16:35 | 17:12 | Randriamiharinjara Sanda             | 6     | Ajout de `photo_produit`, upload de photos multiples, galerie sur `fiche.php`, suppression en `POST`, mise à jour du journal en `P19 A` et push vers GitHub (`origin`) et GitLab (`gitlab`) | `sql/schema.sql`, `data/shop.db`, `app/models/produit.php`, `app/views/fiche.php`, `app/views/admin/*`, `public/index.php`, `JOURNAL-DE-TRAVAIL.md`, `README.md` | `3c9f65a`, `197f5e` | `OK`     |

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1
- **Date et heure :** 15/12/2026 15:25
- **Auteur :** Randriamiharinjara Sanda
- **Outil et modèle :** Gemini
- **Étape concernée :** 0
- **Objectif visé :** Créer l'arborescence `app/` et le découpage des vues (`layout.php`, `home.php`, `produits.php`, `fiche.php`).

**Prompt envoyé :**
```text
donne la creation de app et les page de dedans je les remplie juste apre