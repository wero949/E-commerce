# Journal de travail : TD E-commerce FlightPHP

> [!info] Consigne de rendu
> Fichier à remplir pendant le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.  
> Chaque ligne doit permettre d'identifier qui a fait quoi, quand, avec quel commit et quel prompt.

---

## 1. Identification

| Champ                           | Valeur                                      |
| :------------------------------ | :------------------------------------------ |
| **Promotion / groupe**          | P19                                         |
| **Date du TD**                  | 15/12/2026                                  |
| **Dépôt Git (URL)**             | `https://github.com/wero949/E-commerce.git` |
| **Branche rendue**              | `main`                                      |
| **Dernier commit rendu (hash)** | `[dernier_hash]`                            |

### Membres du groupe

| N°  | Nom                | Prénom | Numéro d'étudiant | E-mail                                | Identifiant Git (pseudo et e-mail des commits)  |
| :-- | :----------------- | :----- | :---------------- | :------------------------------------ | :---------------------------------------------- |
| 1   | Randriamiharinjara | Sanda  | 4730              | `sandarandriamiharinjara10@gmail.com` | `wero949 <sandarandriamiharinjara10@gmail.com>` |

> [!note] Configuration Git
> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

| Étape | Tâche                                                             | Responsable principal | Aide apportée par | Statut    | Commits (hash courts) |
| :---- | :---------------------------------------------------------------- | :-------------------- | :---------------- | :-------- | :-------------------- |
| 0     | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU 4730              | Gemini            | `terminé` | `cb43b7b`             |
| 1     | Table `categorie`, menu issu de la base                           | ETU 4730              | Gemini            | `terminé` | `68f5b0c`             |
| 2     | Table `produit`, liste des produits d'une catégorie               | ETU 4730              | Gemini            | `terminé` | `3429ead`             |
| 3     | Fiche produit                                                     | ETU 4730              | Gemini            | `terminé` | `[hash_etape3]`       |
| 4     | Backoffice : ajout et liste                                       | ETU 4730              | Gemini            | `terminé` | `[hash_etape4]`       |
| 5     | Backoffice : modification                                         | ETU 4730              | Gemini            | `terminé` | `[hash_etape5]`       |
| 6     | Backoffice : suppression, photos multiples                        | ETU 4730              |                   | `à faire` |                       |
| 7     | CRUD catégorie, validations                                       | ETU 4730              |                   | `à faire` |                       |

---

## 3. Journal chronologique

| Date       | Début | Fin   | Auteur                   | Étape   | Travail réalisé                                                                                                                                                                  | Fichiers touchés                                                                                                                                                                                | Commit(s)                                         | Résultat |
| :--------- | :---- | :---- | :----------------------- | :------ | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :------------------------------------------------ | :------- |
| 15/12/2026 | 14:30 | 15:15 | Sanda Randriamiharinjara | 0       | Installation FlightPHP via Composer, copie des assets, découpage en `layout.php`, `header.php`, `footer.php`, `home.php` avec chemins `/assets/...` et config `public/index.php` | `composer.json`, `public/index.php`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`                                             | `cb43b7b`                                         | `OK`     |
| 15/12/2026 | 15:15 | 15:35 | Sanda Randriamiharinjara | 1       | Création `sql/schema.sql` et `data/shop.db`, table `categorie` (`Men's`, `Women's`, `Kid's`), modèle `categorie.php`, boucle menu dans `header.php`                              | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/views/partials/header.php`                                                                                                   | `68f5b0c`                                         | `OK`     |
| 15/12/2026 | 15:35 | 15:50 | Sanda Randriamiharinjara | 2       | Table `produit` et 9 produits de test, modèle `produit.php`, vue `produits.php`, route `/categorie/@id`                                                                          | `sql/schema.sql`, `data/shop.db`, `app/models/produit.php`, `app/views/produits.php`, `public/index.php`                                                                                        | `3429ead`                                         | `OK`     |
| 15/12/2026 | 16:25 | 16:35 | Sanda Randriamiharinjara | 3, 4, 5 | Fiche produit avec calcul dynamique du total, backoffice liste/ajout/modification produit avec upload d'image et routes associées                                                | `app/models/produit.php`, `app/views/fiche.php`, `app/views/admin/produits.php`, `app/views/admin/produit_ajout.php`, `app/views/admin/produit_modif.php`, `public/index.php`, `public/uploads` | `[hash_etape3]`, `[hash_etape4]`, `[hash_etape5]` | `OK`     |

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1
- **Date et heure :** 15/12/2026 16:28
- **Auteur :** Sanda Randriamiharinjara
- **Outil et modèle :** Gemini
- **Étape concernée :** 5
- **Objectif visé :** Mettre en place la modification d'un produit dans le backoffice.

**Prompt envoyé :**
```text
donne les commande ,pour pouvoir finir le 3,4,5
```

**Réponse de l'IA (résumé) :**
L'IA a fourni la fonction `modifierProduit()` dans `app/models/produit.php`, la vue `app/views/admin/produit_modif.php`, les routes `GET` et `POST /admin/produits/@id/modifier` dans `public/index.php` ainsi que les commandes de vérification et de commit Git.

- **Utilisation de la réponse :** `utilisée telle quelle`
- **Modifications faites par l'étudiant et raison :** Aucune modification.
- **Vérification :** Vérification syntaxique avec `php -l` et commit Git.
- **Fichier(s) et commit concernés :** `app/models/produit.php`, `app/views/admin/produit_modif.php`, `public/index.php` (`[hash_etape5]`)
- **Explication personnelle :** La route `GET` préremplit le formulaire avec les valeurs actuelles du produit en base et la route `POST` exécute un `UPDATE` préparé avec conservation de l'image existante si aucune nouvelle image n'est envoyée.

---

### Récapitulatif des prompts

| N°  | Auteur                   | Étape | Utilisation (`telle quelle`, `modifiée`, `rejetée`) | Commit          |
| :-- | :----------------------- | :---- | :-------------------------------------------------- | :-------------- |
| 1   | Sanda Randriamiharinjara | 5     | `telle quelle`                                      | `[hash_etape5]` |

---

## 5. Difficultés rencontrées

| Date       | Auteur                   | Étape | Problème (message d'erreur exact)                                                                   | Cause trouvée                                                               | Solution appliquée                                                           | Source utilisée |
| :--------- | :----------------------- | :---- | :-------------------------------------------------------------------------------------------------- | :-------------------------------------------------------------------------- | :--------------------------------------------------------------------------- | :-------------- |
| 15/12/2026 | Sanda Randriamiharinjara | 0     | Chemins relatifs `assets/...` cassés sur les URLs imbriquées et dossier `public/assets/assets` créé | Résolution relative par le navigateur sur `/categorie/1` et copie imbriquée | Passage de tous les chemins CSS/JS/images en absolu (`/assets/...`)          | IA              |
| 15/12/2026 | Sanda Randriamiharinjara | 1     | Catégories nommées `Men`, `Women`, `Kids` au lieu de `Men's`, `Women's`, `Kid's`                    | Différence entre le jeu de données initial et l'énoncé                      | Mise à jour via `UPDATE` SQLite dans `data/shop.db` et dans `sql/schema.sql` | IA              |
| 15/12/2026 | Sanda Randriamiharinjara | 0–2   | `remote: Permission to wero949/E-commerce.git denied to wero949 (403)`                              | Token GitHub classic généré sans le scope `repo` coché                      | Création d'un token classic avec `repo` coché et `git push -u origin main`   | IA              |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Résultat de `git shortlog -sne --all` :
```bash
[Coller ici le résultat de git shortlog -sne --all]
```

| Membre                   | Nombre de commits | Part estimée du travail (%) | Parties réalisées                                                                                   |
| :----------------------- | :---------------- | :-------------------------- | :-------------------------------------------------------------------------------------------------- |
| Sanda Randriamiharinjara | 6                 | 100 %                       | Étapes 0 à 5 (FlightPHP, vues, SQLite, modèles, fiche produit, backoffice ajout/liste/modification) |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question                                                                                     | Réponse de l'étudiant 1                                                                                                                                                                                           |
| :------------------------------------------------------------------------------------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ?      | Sans le `/` initial, le navigateur cherche les fichiers à partir du dossier de l'URL courante (ex. `/produit/assets/...`), ce qui provoque une erreur 404. Le `/` force le chargement depuis la racine `public/`. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | La requête préparée sépare le code SQL des valeurs fournies par l'utilisateur, ce qui empêche les failles d'injection SQL et sécurise le typage des paramètres.                                                   |
| Pourquoi la suppression d'un produit passe-t-elle par `POST` et non par un lien simple ?     |                                                                                                                                                                                                                   |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ?                        |                                                                                                                                                                                                                   |

---

## 7. Auto-évaluation

| Étape | Terminé (`oui`, `partiel`, `non`) | Reste à faire ou limites connues                               |
| :---- | :-------------------------------- | :------------------------------------------------------------- |
| 0     | `oui`                             | Structure, layout et chemins `/assets` opérationnels.          |
| 1     | `oui`                             | Menu dynamique alimenté depuis la table `categorie`.           |
| 2     | `oui`                             | Liste des produits par catégorie fonctionnelle.                |
| 3     | `oui`                             | Fiche produit et calcul du total selon la quantité en place.   |
| 4     | `oui`                             | Liste et ajout de produits dans le backoffice fonctionnels.    |
| 5     | `oui`                             | Modification de produit dans le backoffice fonctionnelle.      |
| 6     | `non`                             | Suppression en `POST` et gestion des photos multiples à faire. |
| 7     | `non`                             | CRUD catégorie et validations avancées à faire.                |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées