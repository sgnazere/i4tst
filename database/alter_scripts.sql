-- Scripts pour mettre à jour la base de données de v1 à v2.
-- À exécuter sur la base de données 'tg_app' que vous avez déjà créée.

-- Ajout de la colonne 'updated_at' à toutes les tables
ALTER TABLE `chauffeurs` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `vehicules` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `affectations` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `courses` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `entretiens` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE `finances` ADD COLUMN `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Ajout de la colonne 'nombre_passagers' à la table 'courses'
ALTER TABLE `courses` ADD COLUMN `nombre_passagers` INT NOT NULL DEFAULT 1 AFTER `montant`;

-- Ajout de la colonne 'course_id' à la table 'finances' pour lier une dépense à une course
ALTER TABLE `finances` ADD COLUMN `course_id` INT NULL AFTER `vehicule_id`;
ALTER TABLE `finances` ADD CONSTRAINT `fk_finances_course` FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`);

-- Ajout des indexes pour améliorer les performances
-- Table affectations
CREATE INDEX idx_affectations_chauffeur ON affectations(chauffeur_id);
CREATE INDEX idx_affectations_vehicule ON affectations(vehicule_id);
CREATE INDEX idx_affectations_dates ON affectations(date_debut, date_fin);

-- Table courses
CREATE INDEX idx_courses_chauffeur ON courses(chauffeur_id);
CREATE INDEX idx_courses_vehicule ON courses(vehicule_id);
CREATE INDEX idx_courses_date ON courses(date_course);

-- Table entretiens
CREATE INDEX idx_entretiens_vehicule ON entretiens(vehicule_id);
CREATE INDEX idx_entretiens_date ON entretiens(date_entretien);

-- Table finances
CREATE INDEX idx_finances_chauffeur ON finances(chauffeur_id);
CREATE INDEX idx_finances_vehicule ON finances(vehicule_id);
CREATE INDEX idx_finances_course ON finances(course_id);
CREATE INDEX idx_finances_date ON finances(date_operation);

-- Note: Les clés primaires et les clés uniques sont déjà indexées par défaut.
-- Fin des scripts de mise à jour.
