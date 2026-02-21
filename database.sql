-- =============================================
--  Quincaillerie Pro — Base de données complète
--  Importer dans phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS quincaillerie_pro
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quincaillerie_pro;

-- =============================================
-- TABLES
-- =============================================

CREATE TABLE IF NOT EXISTS client (
    client_id      INT PRIMARY KEY AUTO_INCREMENT,
    client_nom     VARCHAR(50) NOT NULL,
    client_prenom  VARCHAR(50) NOT NULL,
    client_adresse VARCHAR(150),
    client_tel     VARCHAR(20),
    client_email   VARCHAR(100),
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS employe (
    employe_id      INT PRIMARY KEY AUTO_INCREMENT,
    employe_nom     VARCHAR(50) NOT NULL,
    employe_prenom  VARCHAR(50) NOT NULL,
    employe_poste   VARCHAR(60),
    employe_tel     VARCHAR(20),
    employe_email   VARCHAR(100),
    employe_salaire DECIMAL(10,2),
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fournisseur (
    fournisseur_id     INT PRIMARY KEY AUTO_INCREMENT,
    fournisseur_nom    VARCHAR(80) NOT NULL,
    fournisseur_prenom VARCHAR(50),
    fournisseur_tel    VARCHAR(20),
    fournisseur_email  VARCHAR(100),
    fournisseur_ville  VARCHAR(80)
);

CREATE TABLE IF NOT EXISTS marque (
    marque_id  INT PRIMARY KEY AUTO_INCREMENT,
    marque_nom VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produit (
    produit_id       INT PRIMARY KEY AUTO_INCREMENT,
    produit_nom      VARCHAR(120) NOT NULL,
    produit_quantite INT          NOT NULL DEFAULT 0,
    produit_prix     DECIMAL(10,2) NOT NULL,
    marque_id        INT,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (marque_id) REFERENCES marque(marque_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS commande (
    commande_id         INT PRIMARY KEY AUTO_INCREMENT,
    commande_client_id  INT NOT NULL,
    commande_produit_id INT NOT NULL,
    commande_quantite   INT NOT NULL DEFAULT 1,
    commande_date       DATE NOT NULL,
    commande_statut     ENUM('en_attente','confirmee','livree','annulee') DEFAULT 'en_attente',
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (commande_client_id)  REFERENCES client(client_id)  ON DELETE CASCADE,
    FOREIGN KEY (commande_produit_id) REFERENCES produit(produit_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS facture (
    facture_id         INT PRIMARY KEY AUTO_INCREMENT,
    facture_commande_id INT NOT NULL UNIQUE,
    facture_client_id  INT NOT NULL,
    facture_date       DATE NOT NULL,
    facture_total      DECIMAL(10,2) NOT NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (facture_commande_id) REFERENCES commande(commande_id) ON DELETE CASCADE,
    FOREIGN KEY (facture_client_id)   REFERENCES client(client_id)     ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS paiement (
    paiement_id         INT PRIMARY KEY AUTO_INCREMENT,
    paiement_facture_id INT NOT NULL UNIQUE,
    paiement_mode       ENUM('especes','carte','virement','cheque') NOT NULL,
    paiement_montant    DECIMAL(10,2) NOT NULL,
    paiement_date       DATE NOT NULL,
    paiement_note       VARCHAR(200),
    paiement_statut     ENUM('paye','en_attente','annule') DEFAULT 'paye',
    created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paiement_facture_id) REFERENCES facture(facture_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS stock (
    stock_id         INT PRIMARY KEY AUTO_INCREMENT,
    stock_produit_id INT NOT NULL UNIQUE,
    stock_alerte_min INT DEFAULT 5,
    updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (stock_produit_id) REFERENCES produit(produit_id) ON DELETE CASCADE
);

-- =============================================
-- DONNÉES DE TEST
-- =============================================

INSERT INTO client (client_nom,client_prenom,client_adresse,client_tel,client_email) VALUES
('Dupont',  'Jean',   '123 Rue de Paris',              '0123456789', 'jean.dupont@email.com'),
('Martin',  'Sophie', '456 Avenue des Champs',          '0987654321', 'sophie.martin@email.com'),
('Durand',  'Lucas',  '789 Boulevard Saint-Germain',    '0147258396', 'lucas.durand@email.com'),
('Petit',   'Emma',   '321 Rue de Lyon',                '0156784321', 'emma.petit@email.com'),
('Leroy',   'Noah',   '654 Rue de Marseille',           '0167895432', 'noah.leroy@email.com');

INSERT INTO employe (employe_nom,employe_prenom,employe_poste,employe_tel,employe_email,employe_salaire) VALUES
('Moreau',  'Alice',  'Manager',     '0123456789', 'alice@quinc.com',  2500.00),
('Bernard', 'Paul',   'Vendeur',     '0987654321', 'paul@quinc.com',   1800.00),
('Garnier', 'Claire', 'Caissière',   '0147258396', 'claire@quinc.com', 1700.00),
('Simon',   'Julien', 'Magasinier',  '0178901234', 'julien@quinc.com', 1600.00);

INSERT INTO fournisseur (fournisseur_nom,fournisseur_prenom,fournisseur_tel,fournisseur_email,fournisseur_ville) VALUES
('Bricorama Fournitures', 'Pierre Bernard', '0123456789', 'pierre@bricorama.com', 'Paris'),
('Tools & Co',            'Marie Lemoine',  '0987654321', 'marie@toolsco.com',    'Lyon'),
('Acier Pro',             'Julien Gautier', '0147258396', 'julien@acierpro.com',  'Marseille');

INSERT INTO marque (marque_nom) VALUES
('Bosch'), ('Stanley'), ('Makita'), ('DeWalt'), ('Facom'), ('Knipex');

INSERT INTO produit (produit_nom,produit_quantite,produit_prix,marque_id) VALUES
('Vis acier 4x40mm (boîte 100)',  200,  5.50, 1),
('Clé à molette 300mm',            45, 15.00, 2),
('Tournevis cruciforme PH2',       75,  8.99, 3),
('Perceuse visseuse 18V',          28, 99.99, 4),
('Scie égoïne 550mm',              18, 45.00, 5),
('Marteau menuisier 500g',         60, 18.50, 2),
('Niveau à bulle 60cm',             8, 12.00, 1),
('Mètre ruban 5m',                 80,  6.99, 3),
('Pince universelle 200mm',        35, 22.00, 6),
('Coffret embouts 32 pièces',       5, 29.90, 4);

INSERT INTO commande (commande_client_id,commande_produit_id,commande_quantite,commande_date,commande_statut) VALUES
(1,1,5,'2024-10-01','livree'),
(2,2,1,'2024-10-02','livree'),
(3,3,3,'2024-10-03','confirmee'),
(4,4,1,'2024-10-04','en_attente'),
(5,5,2,'2024-10-05','en_attente');

INSERT INTO facture (facture_commande_id,facture_client_id,facture_date,facture_total) VALUES
(1,1,'2024-10-01',27.50),
(2,2,'2024-10-02',15.00),
(3,3,'2024-10-03',26.97);

INSERT INTO paiement (paiement_facture_id,paiement_mode,paiement_montant,paiement_date,paiement_note,paiement_statut) VALUES
(1,'especes', 27.50,'2024-10-01','Payé en main propre','paye'),
(2,'carte',   15.00,'2024-10-02','CB Visa','paye'),
(3,'virement',26.97,'2024-10-03','Réf: VIR2024103','paye');

INSERT INTO stock (stock_produit_id,stock_alerte_min) VALUES
(1,20),(2,10),(3,15),(4,5),(5,5),(6,10),(7,10),(8,20),(9,10),(10,5);
