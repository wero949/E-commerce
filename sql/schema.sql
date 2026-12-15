PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    note INTEGER NOT NULL DEFAULT 5,
    description TEXT NOT NULL DEFAULT '',
    photo TEXT NOT NULL DEFAULT 'men-01.jpg',
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
);

INSERT OR IGNORE INTO categorie (id, nom) VALUES
    (1, 'Men'),
    (2, 'Women'),
    (3, 'Kids');

INSERT OR IGNORE INTO produit (id, categorie_id, nom, prix, note, description, photo) VALUES
    (1, 1, 'Classic Spring', 120.00, 5, 'Veste legere de mi-saison coupe classique.', 'men-01.jpg'),
    (2, 1, 'Air Force 1 X', 90.00, 4, 'Sneaker urbaine confortable au quotidien.', 'men-02.jpg'),
    (3, 1, 'Love Nana 20', 150.00, 5, 'Haut imprime tendance collection homme.', 'men-03.jpg'),
    (4, 2, 'New Green Jacket', 75.00, 5, 'Veste verte elegante coupe fluide.', 'women-01.jpg'),
    (5, 2, 'Classic Dress', 45.00, 4, 'Robe simple et polyvalente pour toutes occasions.', 'women-02.jpg'),
    (6, 2, 'Spring Collection', 130.00, 5, 'Ensemble de saison leger et moderne.', 'women-03.jpg'),
    (7, 3, 'School Collection', 80.00, 5, 'Tenue pratique et resistante pour l ecole.', 'kid-01.jpg'),
    (8, 3, 'Summer Cap', 12.00, 4, 'Casquette legere pour les journees ensoleillees.', 'kid-02.jpg'),
    (9, 3, 'Classic Kid', 30.00, 5, 'Haut confortable adapte aux enfants.', 'kid-03.jpg');

INSERT OR IGNORE INTO photo_produit (id, produit_id, fichier) VALUES
    (1, 1, 'men-01.jpg'),
    (2, 1, 'single-product-01.jpg'),
    (3, 2, 'men-02.jpg'),
    (4, 4, 'women-01.jpg'),
    (5, 7, 'kid-01.jpg');

CREATE TABLE IF NOT EXISTS photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_produit INTEGER NOT NULL,
    chemin TEXT NOT NULL,
    FOREIGN KEY (id_produit) REFERENCES produit(id) ON DELETE CASCADE
);
