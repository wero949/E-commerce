# Journal de travail : TD E-commerce FlightPHP

> [!info] Consigne de rendu
> Fichier à remplir pendant le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.  
> Chaque ligne doit permettre d'identifier qui a fait quoi, quand, avec quel commit et quel prompt.

---

## 1. Identification

| Champ | Valeur |
| :--- | :--- |
| **Promotion / groupe** | P19 |
| **Date du TD** | 15/12/2026 |
| **Dépôt Git (URL)** | `https://github.com/wero949/E-commerce.git` |
| **Branche rendue** | `main` |
| **Dernier commit rendu (hash)** | `3429ead` |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Randriamiharinjara | Sanda | 4730 | `sandarandriamiharinjara10@gmail.com` | `wero949 <sandarandriamiharinjara10@gmail.com>` |

> [!note] Configuration Git
> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | ETU 4730 | Gemini | `terminé` | `cb43b7b` |
| 1 | Table `categorie`, menu issu de la base | ETU 4730 | Gemini | `terminé` | `68f5b0c` |
| 2 | Table `produit`, liste des produits d'une catégorie | ETU 4730 | Gemini | `terminé` | `3429ead` |
| 3 | Fiche produit | ETU 4730 | Gemini | `en cours` | `3429ead` |
| 4 | Backoffice : ajout et liste | ETU 4730 |  | `à faire` |  |
| 5 | Backoffice : modification | ETU 4730 |  | `à faire` |  |
| 6 | Backoffice : suppression, photos multiples | ETU 4730 |  | `à faire` |  |
| 7 | CRUD catégorie, validations | ETU 4730 |  | `à faire` |  |

---

## 3. Journal chronologique

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 15/12/2026 | 14:30 | 15:15 | Sanda Randriamiharinjara | 0 | Installation FlightPHP via Composer, copie des assets, découpage en `layout.php`, `header.php`, `footer.php`, `home.php` avec chemins `/assets/...` et config `public/index.php` | `composer.json`, `public/index.php`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php` | `cb43b7b` | `OK` |
| 15/12/2026 | 15:15 | 15:35 | Sanda Randriamiharinjara | 1 | Création `sql/schema.sql` et `data/shop.db`, table `categorie` (`Men's`, `Women's`, `Kid's`), modèle `categorie.php`, boucle menu dans `header.php` | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/views/partials/header.php` | `68f5b0c` | `OK` |
| 15/12/2026 | 15:35 | 15:50 | Sanda Randriamiharinjara | 2 & 3 | Table `produit` et 9 produits de test, modèle `produit.php`, vues `produits.php` et `fiche.php`, routes `/categorie/@id` et `/produit/@id` | `sql/schema.sql`, `data/shop.db`, `app/models/produit.php`, `app/views/produits.php`, `app/views/fiche.php`, `public/index.php` | `3429ead` | `partiel` |

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1
- **Date et heure :** 15/12/2026 15:25
- **Auteur :** Sanda Randriamiharinjara
- **Outil et modèle :** Gemini
- **Étape concernée :** 0
- **Objectif visé :** Créer l'arborescence `app/` et le découpage des vues (`layout.php`, `home.php`, `produits.php`, `fiche.php`).

**Prompt envoyé :**
```text
donne la creation de app et les page de dedans je les remplie juste apre
```

**Réponse de l'IA (résumé) :**
L'IA a fourni les commandes `mkdir -p` et `touch` pour créer les dossiers `app/models`, `app/views/partials`, `app/views/admin` et les vues séparées avec les chemins absolus en `/assets/...`.

- **Utilisation de la réponse :** `utilisée telle quelle`
- **Modifications faites par l'étudiant et raison :** Aucune modification.
- **Vérification :** Contrôle de l'arborescence avec `find app -type f | sort` et lancement du serveur PHP.
- **Fichier(s) et commit concernés :** `app/views/layout.php`, `app/views/home.php`, `app/views/produits.php`, `app/views/fiche.php` (`cb43b7b`)
- **Explication personnelle :** Le fichier `layout.php` centralise les liens CSS/JS depuis la racine `/assets/` et injecte le header, le contenu et le footer afin d'éviter la duplication de code sur chaque vue.

---

### Prompt n° 2
- **Date et heure :** 15/12/2026 15:38
- **Auteur :** Sanda Randriamiharinjara
- **Outil et modèle :** Gemini
- **Étape concernée :** 1, 2, 3
- **Objectif visé :** Initialiser la base SQLite `data/shop.db`, écrire les modèles PDO (`categorie.php`, `produit.php`), le menu dynamique et les routes FlightPHP.

**Prompt envoyé :**
```text
comment faire cela
```

**Réponse de l'IA (résumé) :**
L'IA a fourni le script `sql/schema.sql`, les fonctions préparées PDO dans `categorie.php` et `produit.php`, la boucle `foreach` dans `header.php` et les routes `/categorie/@id` et `/produit/@id` dans `public/index.php`.

- **Utilisation de la réponse :** `utilisée après modification`
- **Modifications faites par l'étudiant et raison :** Renommage des catégories (`Men's`, `Women's`, `Kid's`) dans SQLite et `sql/schema.sql` pour correspondre exactement aux noms demandés dans l'énoncé.
- **Vérification :** Interrogation de `data/shop.db` avec `sqlite3` et test HTTP sur `localhost:8000`.
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `app/models/produit.php`, `app/views/partials/header.php`, `public/index.php` (`68f5b0c`, `3429ead`)
- **Explication personnelle :** Les modèles isolent les requêtes SQL préparées avec PDO et renvoient des tableaux associatifs PHP aux routes et aux vues.

---

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (`telle quelle`, `modifiée`, `rejetée`) | Commit |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Sanda Randriamiharinjara | 0 | `telle quelle` | `cb43b7b` |
| 2 | Sanda Randriamiharinjara | 1, 2, 3 | `modifiée` | `68f5b0c`, `3429ead` |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 15/12/2026 | Sanda Randriamiharinjara | 0 | Chemins relatifs `assets/...` cassés sur les URLs imbriquées et dossier `public/assets/assets` créé | Résolution relative par le navigateur sur `/categorie/1` et copie imbriquée | Passage de tous les chemins CSS/JS/images en absolu (`/assets/...`) | IA |
| 15/12/2026 | Sanda Randriamiharinjara | 1 | Catégories nommées `Men`, `Women`, `Kids` au lieu de `Men's`, `Women's`, `Kid's` | Différence entre le jeu de données initial et l'énoncé | Mise à jour via `UPDATE` SQLite dans `data/shop.db` et dans `sql/schema.sql` | IA |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Résultat de `git shortlog -sne --all` :
```bash
     3  wero949 <sandarandriamiharinjara10@gmail.com>
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
| :--- | :--- | :--- | :--- |
| Sanda Randriamiharinjara | 3 | 100 % | Étapes 0 à 2 (FlightPHP, vues, SQLite, modèles, routes) et push GitHub |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 |
| :--- | :--- |
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | Sans le `/` initial, le navigateur cherche les fichiers à partir du dossier de l'URL courante (ex. `/produit/assets/...`), ce qui provoque une erreur 404. Le `/` force le chargement depuis la racine `public/`. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | La requête préparée sépare le code SQL des valeurs fournies par l'utilisateur, ce qui empêche les failles d'injection SQL et sécurise le typage des paramètres. |
| Pourquoi la suppression d'un produit passe-t-elle par `POST` et non par un lien simple ? |  |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? |  |

---

## 7. Auto-évaluation

| Étape | Terminé (`oui`, `partiel`, `non`) | Reste à faire ou limites connues |
| :--- | :--- | :--- |
| 0 | `oui` | Structure, layout et chemins `/assets` opérationnels. |
| 1 | `oui` | Menu dynamique alimenté depuis la table `categorie`. |
| 2 | `oui` | Liste des produits par catégorie fonctionnelle. |
| 3 | `partiel` | Vérifier la 404 sur un ID inexistant et la variation du total avec la quantité. |
| 4 | `non` | Backoffice : ajout et liste des produits. |
| 5 | `non` | Backoffice : modification d'un produit. |
| 6 | `non` | Backoffice : suppression en `POST` et photos multiples. |
| 7 | `non` | CRUD catégorie et validations. |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées