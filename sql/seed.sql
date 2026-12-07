INSERT INTO role (libelle) VALUES ("admin"), ("gestionnaire"), ("utilisateur"), ("visiteur");

-- mdp: okokOKOK1!
INSERT INTO user (
    nom, email, mot_de_passe, role_id
) VALUES
(
    'Kevin',
    'admin@biblio.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    1
),
(
    'Manoa',
    'user@biblio.com',
    '$2y$10$x8AOA3m9MP/a6sSJMLixcujgU3xIOuL2pS42zxwKgtM2jp1f6zhTK',
    3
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
