CREATE DATABASE Cooperative;
USE Cooperative;

CREATE TABLE coop_chauffeur(
	id INT PRIMARY KEY AUTO_INCREMENT,
	nom VARCHAR(100)
);

CREATE TABLE coop_vehicule(
	id INT PRIMARY KEY AUTO_INCREMENT,
	num_immatriculation VARCHAR(100)
);

CREATE TABLE coop_trajet(
	id INT PRIMARY KEY AUTO_INCREMENT,
	id_chauffeur INT,
	id_vehicule INT,
	date_debut DATETIME,
	date_fin DATETIME,
	point_depart VARCHAR(100),
	point_arrive VARCHAR(100), 
	recette DECIMAL(15,2),
	carburant DECIMAL(15,2),
	distance DECIMAL(15,2),
	etat ENUM("aller", "retour"),

	FOREIGN KEY (id_chauffeur) REFERENCES coop_chauffeur (id),
	FOREIGN KEY (id_vehicule) REFERENCES coop_vehicule (id)
);

CREATE TABLE coop_panne(
	id INT PRIMARY KEY AUTO_INCREMENT,
	id_vehicule INT,
	date_panne DATE,

	FOREIGN KEY (id_vehicule) REFERENCES coop_vehicule (id) 
);

CREATE TABLE coop_versement_min(
	id INT PRIMARY KEY AUTO_INCREMENT,
	id_vehicule INT,
	versement_min DECIMAL(15,2),

	FOREIGN KEY (id_vehicule) REFERENCES coop_vehicule (id)
);

CREATE TABLE coop_parametre_salaire(
	id INT PRIMARY KEY AUTO_INCREMENT,
	taux_min DECIMAL(5,2),
	taux_max DECIMAL(5,2)
);


I)
	1. SELECT 
	cc.nom,
	cv.num_immatriculation,
	DATE(ct.date_debut) as date,
	SUM(ct.recette) as recettes,
	SUM(ct.carburant) as carburants,
	SUM(ct.distance) as distances
	FROM coop_trajet ct 
	JOIN coop_vehicule cv ON ct.id_vehicule = cv.id
	JOIN coop_chauffeur cc ON ct.id_chauffeur = cc.id
	GROUP BY cc.id, cv.id, DATE(ct.date_debut);

	2. SELECT 
	cv.num_immatriculation,
	SUM(ct.recette-ct.carburant) as benefice
	FROM coop_trajet ct 
	JOIN coop_vehicule cv ON ct.id_vehicule = cv.id
	GROUP BY ct.id_vehicule; 

	3. SELECT 
	DATE(date_debut) as date,
	SUM(recette-carburant) as benefice
	FROM coop_trajet 
	GROUP BY DATE(date_debut);

	4. SELECT
	ct1.*, (ct1.recette-ct1.carburant) as benefice
	FROM coop_trajet ct1
	WHERE ct1.recette-ct1.carburant = (SELECT MAX(ct2.recette-ct2.carburant) FROM coop_trajet ct2 WHERE DATE(ct2.date_debut) = DATE(ct1.date_debut));

II)
	1. SELECT
	*
	FROM coop_vehicule cv
	WHERE cv.id NOT IN ();

	2. SELECT
	id_vehicule,
	MONTH(date_panne) as mois,
	YEAR(date_panne) as annee,
	COUNT(id) as nb_panne,
	(COUNT(id)/25)*100 as taux_panne
	FROM coop_panne
	GROUP BY id_vehicule, MONTH(date_panne), YEAR(date_panne);

III)
	1. SELECT
	ct.id_chauffeur,
	DATE(date_debut) as date,
	SUM(ct.recette-ct.carburant) as versement,
	CASE WHEN cvm.versement_min < SUM(ct.recette-ct.carburant) THEN SUM(ct.recette-ct.carburant) * 0.25 WHEN cvm.versement_min > SUM(ct.recette-ct.carburant) THEN SUM(ct.recette-ct.carburant) * 0.08 END as salaire
	FROM coop_trajet ct 
	JOIN coop_versement_min cvm ON ct.id_vehicule = cvm.id_vehicule
	GROUP BY id_chauffeur, DATE(date_debut);
