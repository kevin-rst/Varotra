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
