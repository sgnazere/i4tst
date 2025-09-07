-- Ce script supprime le module "Courses" de la base de données 'tg_app'.
-- ATTENTION : Cette action est irréversible et supprimera toutes les données de la table 'courses'.

-- Étape 1 : Supprimer la clé étrangère de la table 'finances' qui référence 'courses'.
-- Le nom de la contrainte 'fk_finances_course' a été défini dans le script alter_scripts.sql.
ALTER TABLE `finances` DROP FOREIGN KEY `fk_finances_course`;

-- Étape 2 : Supprimer la colonne 'course_id' de la table 'finances'.
ALTER TABLE `finances` DROP COLUMN `course_id`;

-- Étape 3 : Supprimer la table 'courses'.
DROP TABLE `courses`;

-- Fin du script.
