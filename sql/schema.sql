PRAGMA foreign_keys = ON;

CREATE TABLE categorie (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nom TEXT NOT NULL UNIQUE,
 description TEXT NOT NULL,
 image TEXT NOT NULL
);

CREATE TABLE produit (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nom TEXT NOT NULL,
 prix REAL NOT NULL CHECK (prix >= 0),
 description TEXT NOT NULL,
 photo TEXT NOT NULL,
 categorie_id INTEGER NOT NULL REFERENCES categorie(id) ON DELETE RESTRICT
);

CREATE INDEX idx_produit_categorie ON produit(categorie_id);
INSERT INTO categorie (nom, description, image) VALUES
('Femmes','Des détails soignés, du jour au soir.','women-01.jpg'),
('Hommes','Des basiques solides et quelques audaces.','men-02.jpg'),
('Enfants','Confortable, résistant, prêt pour la récré.','kid-01.jpg'),
('Accessoires','Sacs, casquettes et petits détails.','baner-right-image-04.jpg');
INSERT INTO produit (nom,prix,description,photo,categorie_id) VALUES
('New Green Jacket',75.00,'Veste verte, coupe droite. Une pièce facile à porter au quotidien.','assets/images/women-01.jpg',1),
('Classic Dress',45.00,'Robe simple et élégante, du jour au soir.','assets/images/women-02.jpg',1),
('Spring Collection',130.00,'Ensemble de printemps aux lignes épurées.','assets/images/women-03.jpg',1),
('Classic Spring',120.00,'Tenue de printemps aux finitions soignées.','assets/images/men-01.jpg',2),
('Air Force 1 X',90.00,'Basket basse blanche, talon et semelle noirs. Un classique revisité.','assets/images/men-02.jpg',2),
('Love Nana 20',150.00,'Sweat à capuche confortable, pensé pour tous les jours.','assets/images/men-03.jpg',2),
('School Collection',80.00,'Tenue d’école confortable et résistante.','assets/images/kid-01.jpg',3),
('Summer Cap',12.00,'Casquette légère pour les journées ensoleillées.','assets/images/kid-02.jpg',3),
('Classic Kid',30.00,'Tenue enfant facile à porter et à entretenir.','assets/images/kid-03.jpg',3);
