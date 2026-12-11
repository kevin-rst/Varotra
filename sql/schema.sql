-- sqlite3 varotra.db

PRAGMA foreign_keys = ON;

CREATE TABLE role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(20) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    pending_email VARCHAR(50) DEFAULT NULL,
    email_verified_at DATETIME DEFAULT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INTEGER NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    FOREIGN KEY (role_id) REFERENCES role(id)
);

CREATE TABLE customer (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(20) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    telephone VARCHAR(15) NOT NULL UNIQUE,
    adresse VARCHAR(100) NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    deleted_at DATE
);

CREATE TABLE category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(50) NOT NULL UNIQUE,
    seuil_stock_bas INTEGER NOT NULL DEFAULT 10
);

CREATE TABLE product (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(50) NOT NULL,
    description TEXT,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    category_id INTEGER NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    actif BOOLEAN NOT NULL DEFAULT 1 CHECK (actif IN (0, 1)),
    deleted_at DATE,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

CREATE TABLE order_status (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE order_collection (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    user_id INTEGER,
    date_commande DATETIME NOT NULL,
    date_livraison_prevue DATETIME DEFAULT NULL,
    montant_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customer(id),
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE order_line (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES order_collection(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);

CREATE TABLE order_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    status_id INTEGER NOT NULL,
    date_status DATETIME NOT NULL,
    user_id INTEGER NOT NULL,
    FOREIGN KEY (order_id) REFERENCES order_collection(id),
    FOREIGN KEY (status_id) REFERENCES order_status(id),
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    action VARCHAR(255) NOT NULL,
    date_action DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE suppression_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    product_id INTEGER NOT NULL,
    date_action DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);

CREATE TABLE suppression_client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    customer_id INTEGER NOT NULL,
    date_action DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id),
    FOREIGN KEY (customer_id) REFERENCES customer(id)
);

CREATE TABLE password_reset (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE email_verification (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    email VARCHAR(50) NOT NULL,
    token_hash VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE user_preference (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    language VARCHAR(10) NOT NULL DEFAULT 'fr',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

CREATE VIEW v_product AS
SELECT 
    p.id, p.nom, p.description, p.prix_unitaire, p.actif, c.id AS category_id, c.libelle AS category, p.stock, p.deleted_at
FROM product p
JOIN category c ON p.category_id = c.id;

CREATE VIEW v_order AS
SELECT o.id, o.customer_id, o.date_commande, o.date_livraison_prevue, o.montant_total, c.nom AS customer_name, c.email AS customer_email
FROM order_collection o
JOIN customer c ON o.customer_id = c.id;

ALTER TABLE product ADD COLUMN deleted_at DATE;
ALTER TABLE customer ADD COLUMN deleted_at DATE;