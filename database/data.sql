-- Insertion des chauffeurs
INSERT INTO coop_chauffeur (nom) VALUES
('Mohamed Ali'),
('Fatima Zahra'),
('Jean Dupont'),
('Sophie Martin'),
('Ahmed Hassan');

-- Insertion des véhicules
INSERT INTO coop_vehicule (num_immatriculation) VALUES
('AB-123-CD'),
('EF-456-GH'),
('IJ-789-KL'),
('MN-012-OP'),
('QR-345-ST');

-- Insertion des paramètres de salaire
INSERT INTO coop_parametre_salaire (taux_min, taux_max) VALUES
(0.08, 0.25);

-- Insertion des versements minimums par véhicule
INSERT INTO coop_versement_min (id_vehicule, versement_min) VALUES
(1, 200.00),
(2, 180.00),
(3, 220.00),
(4, 190.00),
(5, 210.00);

-- Insertion des pannes
INSERT INTO coop_panne (id_vehicule, date_panne) VALUES
(2, '2024-01-20'),
(2, '2024-01-15'),
(4, '2024-01-20'),
(1, '2024-02-10');


-- Insertion des trajets pour janvier 2024
-- Jour 1: 2024-01-02 - Chaque chauffeur garde le même véhicule toute la journée
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 1 avec véhicule 1 toute la journée
(1, 1, '2024-01-02 08:00:00', '2024-01-02 10:30:00', 'Paris', 'Lyon', 450.00, 60.00, 465.0, 'aller'),
(1, 1, '2024-01-02 15:00:00', '2024-01-02 17:30:00', 'Lyon', 'Paris', 420.00, 58.00, 465.0, 'retour'),
-- Chauffeur 2 avec véhicule 2 toute la journée
(2, 2, '2024-01-02 07:30:00', '2024-01-02 09:45:00', 'Marseille', 'Nice', 280.00, 35.00, 200.0, 'aller'),
(2, 2, '2024-01-02 14:00:00', '2024-01-02 16:15:00', 'Nice', 'Marseille', 260.00, 32.00, 200.0, 'retour');

-- Jour 2: 2024-01-03 - Chauffeurs différents avec véhicules différents
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 1 avec véhicule 3 toute la journée
(1, 3, '2024-01-03 08:30:00', '2024-01-03 11:00:00', 'Paris', 'Lille', 320.00, 45.00, 225.0, 'aller'),
(1, 3, '2024-01-03 13:00:00', '2024-01-03 15:30:00', 'Lille', 'Paris', 310.00, 43.00, 225.0, 'retour'),
(1, 3, '2024-01-03 17:00:00', '2024-01-03 19:30:00', 'Paris', 'Versailles', 120.00, 18.00, 25.0, 'aller'),
-- Chauffeur 3 avec véhicule 5 toute la journée
(3, 5, '2024-01-03 09:00:00', '2024-01-03 12:30:00', 'Bordeaux', 'Toulouse', 290.00, 40.00, 245.0, 'aller'),
(3, 5, '2024-01-03 14:30:00', '2024-01-03 18:00:00', 'Toulouse', 'Bordeaux', 280.00, 38.00, 245.0, 'retour');

-- Jour 3: 2024-01-04
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 2 avec véhicule 2 toute la journée
(2, 2, '2024-01-04 08:00:00', '2024-01-04 12:00:00', 'Marseille', 'Montpellier', 380.00, 50.00, 170.0, 'aller'),
(2, 2, '2024-01-04 14:00:00', '2024-01-04 18:00:00', 'Montpellier', 'Marseille', 370.00, 48.00, 170.0, 'retour'),
-- Chauffeur 4 avec véhicule 1 toute la journée
(4, 1, '2024-01-04 07:00:00', '2024-01-04 10:30:00', 'Lyon', 'Grenoble', 220.00, 30.00, 110.0, 'aller'),
(4, 1, '2024-01-04 12:30:00', '2024-01-04 16:00:00', 'Grenoble', 'Lyon', 210.00, 28.00, 110.0, 'retour');

-- Jour 4: 2024-01-05 - Chauffeur 3 garde le même véhicule toute la journée
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 3 avec véhicule 3 toute la journée
(3, 3, '2024-01-05 06:00:00', '2024-01-05 09:30:00', 'Bordeaux', 'Bayonne', 240.00, 32.00, 190.0, 'aller'),
(3, 3, '2024-01-05 11:00:00', '2024-01-05 14:00:00', 'Bayonne', 'Bordeaux', 230.00, 30.00, 190.0, 'retour'),
(3, 3, '2024-01-05 16:00:00', '2024-01-05 18:30:00', 'Bordeaux', 'Libourne', 90.00, 15.00, 40.0, 'aller');

-- Jour 5: 2024-01-08
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 5 avec véhicule 4 toute la journée
(5, 4, '2024-01-08 08:30:00', '2024-01-08 11:00:00', 'Nantes', 'Rennes', 190.00, 26.00, 115.0, 'aller'),
(5, 4, '2024-01-08 13:00:00', '2024-01-08 15:30:00', 'Rennes', 'Nantes', 185.00, 25.00, 115.0, 'retour'),
-- Chauffeur 1 avec véhicule 2 toute la journée
(1, 2, '2024-01-08 09:00:00', '2024-01-08 13:30:00', 'Paris', 'Strasbourg', 520.00, 70.00, 500.0, 'aller'),
(1, 2, '2024-01-08 15:30:00', '2024-01-08 20:00:00', 'Strasbourg', 'Paris', 510.00, 68.00, 500.0, 'retour');

-- Jour avec véhicule en panne: 2024-01-15 (véhicule 2 est en panne)
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 2 avec véhicule 3 toute la journée (car véhicule 2 en panne)
(2, 3, '2024-01-15 08:00:00', '2024-01-15 10:30:00', 'Marseille', 'Aix-en-Provence', 120.00, 18.00, 30.0, 'aller'),
(2, 3, '2024-01-15 12:00:00', '2024-01-15 14:30:00', 'Aix-en-Provence', 'Marseille', 115.00, 17.00, 30.0, 'retour'),
(2, 3, '2024-01-15 16:00:00', '2024-01-15 17:30:00', 'Marseille', 'Cassis', 80.00, 12.00, 25.0, 'aller');

-- Jour 2024-01-16 - Chauffeur 2 peut réutiliser un véhicule différent
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 2 avec véhicule 1 toute la journée
(2, 1, '2024-01-16 08:00:00', '2024-01-16 12:00:00', 'Marseille', 'Toulon', 150.00, 22.00, 70.0, 'aller'),
(2, 1, '2024-01-16 14:00:00', '2024-01-16 17:00:00', 'Toulon', 'Marseille', 145.00, 21.00, 70.0, 'retour');

-- Février 2024
-- Jour 1: 2024-02-01
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 1 avec véhicule 1 toute la journée
(1, 1, '2024-02-01 07:00:00', '2024-02-01 10:00:00', 'Paris', 'Reims', 280.00, 40.00, 145.0, 'aller'),
(1, 1, '2024-02-01 12:00:00', '2024-02-01 15:00:00', 'Reims', 'Paris', 270.00, 38.00, 145.0, 'retour'),
-- Chauffeur 4 avec véhicule 5 toute la journée
(4, 5, '2024-02-01 08:30:00', '2024-02-01 11:00:00', 'Lyon', 'Geneve', 350.00, 48.00, 160.0, 'aller'),
(4, 5, '2024-02-01 13:30:00', '2024-02-01 16:00:00', 'Geneve', 'Lyon', 340.00, 46.00, 160.0, 'retour');

-- Trajet long distance sur deux jours différents
-- Jour 2024-02-05
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 1 avec véhicule 1 toute la journée
(1, 1, '2024-02-05 06:00:00', '2024-02-05 14:00:00', 'Paris', 'Marseille', 850.00, 120.00, 775.0, 'aller');

-- Jour 2024-02-06 (jour suivant, même chauffeur peut prendre un véhicule différent)
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 1 avec véhicule 3 toute la journée
(1, 3, '2024-02-06 08:00:00', '2024-02-06 16:00:00', 'Marseille', 'Paris', 820.00, 115.00, 775.0, 'retour');

-- Trajet avec véhicule ayant eu une panne précédemment (véhicule 1)
-- Jour 2024-02-12
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 3 avec véhicule 1 toute la journée (véhicule réparé)
(3, 1, '2024-02-12 09:00:00', '2024-02-12 12:30:00', 'Bordeaux', 'Limoges', 210.00, 32.00, 220.0, 'aller'),
(3, 1, '2024-02-12 14:30:00', '2024-02-12 18:00:00', 'Limoges', 'Bordeaux', 200.00, 30.00, 220.0, 'retour');

-- Jour 2024-01-10 - Exemple avec plusieurs trajets courts
INSERT INTO coop_trajet (id_chauffeur, id_vehicule, date_debut, date_fin, point_depart, point_arrive, recette, carburant, distance, etat) VALUES
-- Chauffeur 5 avec véhicule 4 toute la journée
(5, 4, '2024-01-10 07:00:00', '2024-01-10 08:30:00', 'Nantes', 'Angers', 100.00, 15.00, 90.0, 'aller'),
(5, 4, '2024-01-10 10:00:00', '2024-01-10 11:30:00', 'Angers', 'Nantes', 95.00, 14.00, 90.0, 'retour'),
(5, 4, '2024-01-10 13:00:00', '2024-01-10 14:30:00', 'Nantes', 'Saint-Nazaire', 85.00, 13.00, 65.0, 'aller'),
(5, 4, '2024-01-10 16:00:00', '2024-01-10 17:30:00', 'Saint-Nazaire', 'Nantes', 80.00, 12.00, 65.0, 'retour');