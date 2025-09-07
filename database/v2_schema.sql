-- Schéma complet de la base de données (Version 2)
-- Base de données : tg_app

CREATE DATABASE IF NOT EXISTS tg_app;
USE tg_app;

-- Table Chauffeurs
CREATE TABLE chauffeurs (
    chauffeur_id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE,
    telephone VARCHAR(20),
    adresse VARCHAR(255),
    numero_permis VARCHAR(50) UNIQUE,
    date_embauche DATE,
    statut ENUM('actif','inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table Vehicules
CREATE TABLE vehicules (
    vehicule_id INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(50) UNIQUE NOT NULL,
    marque VARCHAR(100),
    modele VARCHAR(100),
    annee INT,
    type VARCHAR(50),
    kilometrage INT DEFAULT 0,
    assurance_expiration DATE,
    visite_technique_expiration DATE,
    vignette_expiration DATE,
    statut ENUM('actif','en_maintenance','hors_service') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table Affectations (Chauffeur ↔ Véhicule)
CREATE TABLE affectations (
    affectation_id INT AUTO_INCREMENT PRIMARY KEY,
    chauffeur_id INT,
    vehicule_id INT,
    date_debut DATE,
    date_fin DATE,
    statut ENUM('en_cours','terminee') DEFAULT 'en_cours',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(chauffeur_id),
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(vehicule_id),
    INDEX idx_affectations_chauffeur (chauffeur_id),
    INDEX idx_affectations_vehicule (vehicule_id),
    INDEX idx_affectations_dates (date_debut, date_fin)
);

-- Table Courses
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    chauffeur_id INT,
    vehicule_id INT,
    date_course DATETIME,
    depart VARCHAR(255),
    arrivee VARCHAR(255),
    distance_km DECIMAL(10,2),
    montant DECIMAL(10,2),
    nombre_passagers INT DEFAULT 1,
    carburant_utilise DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(chauffeur_id),
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(vehicule_id),
    INDEX idx_courses_chauffeur (chauffeur_id),
    INDEX idx_courses_vehicule (vehicule_id),
    INDEX idx_courses_date (date_course)
);

-- Table Entretiens (suivi maintenance véhicules)
CREATE TABLE entretiens (
    entretien_id INT AUTO_INCREMENT PRIMARY KEY,
    vehicule_id INT,
    date_entretien DATE,
    type_entretien VARCHAR(100),
    cout DECIMAL(10,2),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(vehicule_id),
    INDEX idx_entretiens_vehicule (vehicule_id),
    INDEX idx_entretiens_date (date_entretien)
);

-- Table Finances (charges diverses, salaires, primes)
CREATE TABLE finances (
    finance_id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('recette','depense') NOT NULL,
    categorie VARCHAR(100),
    montant DECIMAL(10,2) NOT NULL,
    date_operation DATE,
    description TEXT,
    chauffeur_id INT NULL,
    vehicule_id INT NULL,
    course_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(chauffeur_id),
    FOREIGN KEY (vehicule_id) REFERENCES vehicules(vehicule_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    INDEX idx_finances_chauffeur (chauffeur_id),
    INDEX idx_finances_vehicule (vehicule_id),
    INDEX idx_finances_course (course_id),
    INDEX idx_finances_date (date_operation)
);
