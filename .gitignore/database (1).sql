-- ============================================================
--  Base de données : Gestion Ventes et Stocks
--  Magasin de périphériques informatiques et électronique
-- ============================================================

CREATE DATABASE IF NOT EXISTS gestion_ventes_stocks
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_ventes_stocks;

-- ============================================================
-- TABLE : utilisateur
-- ============================================================
CREATE TABLE utilisateur (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    motDePasse   VARCHAR(255) NOT NULL,
    role         ENUM('administrateur','vendeur','fournisseur','client') NOT NULL,
    telephone    VARCHAR(20),
    adresse      VARCHAR(255),
    dateCreation DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- ============================================================
-- TABLE : categorie
-- ============================================================
CREATE TABLE categorie (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    description TEXT
);

-- ============================================================
-- TABLE : produit
-- ============================================================
CREATE TABLE produit (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(150) NOT NULL,
    description    TEXT,
    prix           DOUBLE NOT NULL,
    image          VARCHAR(255),
    fournisseur_id INT NOT NULL,
    categorie_id   INT NOT NULL,
    CONSTRAINT fk_produit_fournisseur FOREIGN KEY (fournisseur_id)
        REFERENCES utilisateur(id) ON DELETE RESTRICT,
    CONSTRAINT fk_produit_categorie FOREIGN KEY (categorie_id)
        REFERENCES categorie(id) ON DELETE RESTRICT
);

-- ============================================================
-- TABLE : stock
-- ============================================================
CREATE TABLE stock (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    produit_id  INT NOT NULL UNIQUE,
    quantite    INT NOT NULL DEFAULT 0,
    seuilAlerte INT NOT NULL DEFAULT 5,
    CONSTRAINT fk_stock_produit FOREIGN KEY (produit_id)
        REFERENCES produit(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE : vente
-- ============================================================
CREATE TABLE vente (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    vendeur_id   INT NOT NULL,
    client_id    INT,
    dateVente    DATE NOT NULL DEFAULT (CURRENT_DATE),
    montantTotal DOUBLE NOT NULL DEFAULT 0,
    CONSTRAINT fk_vente_vendeur FOREIGN KEY (vendeur_id)
        REFERENCES utilisateur(id) ON DELETE RESTRICT,
    CONSTRAINT fk_vente_client FOREIGN KEY (client_id)
        REFERENCES utilisateur(id) ON DELETE SET NULL
);

-- ============================================================
-- TABLE : ligne_vente
-- ============================================================
CREATE TABLE ligne_vente (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    vente_id   INT NOT NULL,
    produit_id INT NOT NULL,
    quantite   INT NOT NULL,
    sousTotal  DOUBLE NOT NULL DEFAULT 0,
    CONSTRAINT fk_ligne_vente FOREIGN KEY (vente_id)
        REFERENCES vente(id) ON DELETE CASCADE,
    CONSTRAINT fk_ligne_produit FOREIGN KEY (produit_id)
        REFERENCES produit(id) ON DELETE RESTRICT
);

-- ============================================================
-- DONNÉES DE TEST
-- mot de passe = "password123"
-- ============================================================

INSERT INTO utilisateur (nom, email, motDePasse, role, telephone, adresse) VALUES
('Admin Principal',   'admin@gmail.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur', '0600000001', 'Casablanca'),
('Youssef Vendeur',   'youssef@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendeur',        '0600000002', 'Casablanca'),
('TechDistrib Maroc', 'techdistrib@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'fournisseur',    '0600000003', 'Tanger'),
('Karim Client',      'karim@gmail.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client',         '0600000004', 'Rabat');

INSERT INTO categorie (nom, description) VALUES
('Claviers',          'Claviers mecaniques, membranaires, sans fil'),
('Souris',            'Souris gaming, bureautique, sans fil'),
('Ecrans',            'Moniteurs LED, IPS, gaming'),
('Casques & Audio',   'Casques gaming, haut-parleurs, micros'),
('Webcams',           'Cameras HD et 4K pour PC'),
('Stockage',          'SSD, disques durs externes, cles USB'),
('Cartes graphiques', 'GPU pour gaming et conception'),
('Accessoires',       'Tapis de souris, hub USB, cables');

INSERT INTO produit (nom, description, prix, image, fournisseur_id, categorie_id) VALUES
('Clavier Redragon K552',     'Switches rouges, RGB',            350.00, 'clavier_redragon.jpg', 3, 1),
('Clavier Logitech MK270',    'Combo sans fil',                  280.00, 'logitech_mk270.jpg',   3, 1),
('Souris Razer DeathAdder',   '6400 DPI, filaire',               450.00, 'razer_death.jpg',      3, 2),
('Souris Logitech M185',      '1000 DPI, sans fil',              120.00, 'logitech_m185.jpg',    3, 2),
('Ecran Samsung 24 FHD',      '1080p, 75Hz, IPS',               1800.00, 'samsung_24.jpg',       3, 3),
('Ecran LG 27 QHD 144Hz',     '2560x1440, FreeSync',            3200.00, 'lg_27.jpg',            3, 3),
('Casque HyperX Cloud II',    'Son 7.1, micro detachable',       650.00, 'hyperx.jpg',           3, 4),
('Webcam Logitech C920',      '1080p, autofocus',                550.00, 'c920.jpg',             3, 5),
('SSD Samsung 870 EVO 500Go', 'SATA III, 560 Mo/s',             700.00, 'ssd_samsung.jpg',      3, 6),
('Disque Dur WD 1To',         'USB 3.0, portable',               480.00, 'wd_1to.jpg',           3, 6),
('RTX 3060 12Go ASUS',        'GPU gaming DLSS',                4500.00, 'rtx3060.jpg',          3, 7),
('Tapis XXL RGB Corsair',     '900x400mm',                       220.00, 'tapis.jpg',            3, 8);

INSERT INTO stock (produit_id, quantite, seuilAlerte) VALUES
(1,30,5),(2,25,5),(3,20,4),(4,40,8),(5,15,3),
(6,10,2),(7,18,4),(8,12,3),(9,35,6),(10,22,5),(11,8,2),(12,50,10);

