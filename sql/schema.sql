CREATE TABLE categorie (
id INTEGER PRIMARY KEY AUTOINCREMENT,
nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL CHECK (note BETWEEN 1 AND 5),
    photo TEXT,
    categorie_id INTEGER NOT NULL REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',  5, 'assets/images/men-01.jpg', 1),
('Air Force 1 X',   90.00, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',  4, 'assets/images/men-02.jpg', 1),
('Love Nana ''20', 150.00, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',  5, 'assets/images/men-03.jpg', 1),
('New Green Jacket', 75.00, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 5, 'assets/images/women-01.jpg', 2),
('Classic Dress',    45.00, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 4, 'assets/images/women-02.jpg', 2),
('Spring Collection',130.00,'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 3, 'assets/images/women-03.jpg', 2),
('School Collection', 80.00,'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 4, 'assets/images/kid-01.jpg', 3),
('Summer Cap',        12.00,'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 5, 'assets/images/kid-02.jpg', 3),
('Classic Kid',       30.00,'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 4, 'assets/images/kid-03.jpg', 3);


UPDATE produit SET photo = '/assets/images/classic-spring.jpg'    WHERE id = 1;
UPDATE produit SET photo = '/assets/images/air-force-1-x.jpg'     WHERE id = 2;
UPDATE produit SET photo = '/assets/images/love-nana-20.jpg'      WHERE id = 3;
UPDATE produit SET photo = '/assets/images/new-green-jacket.jpg'  WHERE id = 4;
UPDATE produit SET photo = '/assets/images/classic-dress.jpg'     WHERE id = 5;
UPDATE produit SET photo = '/assets/images/spring-collection.jpg' WHERE id = 6;
UPDATE produit SET photo = '/assets/images/school-collection.jpg' WHERE id = 7;
UPDATE produit SET photo = '/assets/images/summer-cap.jpg'        WHERE id = 8;
UPDATE produit SET photo = '/assets/images/classic-kid.jpg'       WHERE id = 9;