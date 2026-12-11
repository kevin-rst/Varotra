INSERT INTO role (libelle) VALUES ("admin"), ("gestionnaire"), ("utilisateur");

-- mdp: okokOKOK1!
INSERT INTO user (
    nom, email, mot_de_passe, role_id
) VALUES
(
    'Kevin',
    'admin@gmail.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    1
),
(
    'Manoa',
    'user@gmail.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    3
),
(
    'Rija',
    'rija@gmail.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    2
);

INSERT INTO customer (
    nom, email, telephone, adresse
) VALUES
(
    'Jean Dupont',
    'jeanDupont@gmail.com',
    '0330000000',
    'Ambohimalaza Miray'
);


INSERT INTO customer (
    nom, email, telephone, adresse
) VALUES
(
    'Maria',
    'maria@gmail.com',
    '0330000001',
    'Ambohimalaza Miray'
);

INSERT INTO category (libelle) VALUES ("Électronique"), ("Vêtements"), ("Maison"), ("Livres");

INSERT INTO product (
    nom, description, prix_unitaire, category_id
) VALUES
(
    'Smartphone',
    'Un smartphone haut de gamme avec un écran AMOLED et un appareil photo de 108 MP.',
    999.99,
    1
),
(
    'T-shirt',
    'Un t-shirt en coton confortable et respirant.',
    19.99,
    2
),
(
    'Chaise de bureau',
    'Une chaise de bureau ergonomique avec support lombaire.',
    149.99,
    3
),
(
    'Roman policier',
    'Un roman policier captivant avec des rebondissements inattendus.',
    14.99,
    4
);

INSERT INTO customer (
    nom, email, telephone, adresse
) VALUES
(
    'Alice Martin',
    'alice.martin@gmail.com',
    '0330000001',
    'Analakely'
),
(
    'Bob Dupuis',
    'bob.dupuis@gmail.com',
    '0330000002',
    'Isoraka'
);

INSERT INTO order_collection (
    customer_id, date_commande, montant_total
) VALUES
(
    1,
    '2023-10-01 10:00:00',
    1034.97
),
(
    2,
    '2023-10-02 14:30:00',
    34.98
);  

INSERT INTO order_line (
    order_id, product_id, quantite, prix_unitaire
) VALUES
(
    5,
    1,
    1,
    999.99
),
(
    5,
    2,
    2,
    19.99
),
(
    6,
    3,
    1,
    149.99
),
(
    6,
    4,
    1,
    14.99
);

INSERT INTO order_status (libelle) VALUES ("Creee"), ("Validee"), ("Annulee");

INSERT INTO order_history (
    order_id, status_id, date_status, user_id
) VALUES
(
    5,
    1,
    datetime('now'),
    2
),
(
    6,
    1,
    datetime('now'),
    3
);