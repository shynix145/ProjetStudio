-- ============================================================
-- Mise à jour d'une base DÉJÀ créée (sans perdre les données)
-- pour la validation des profils par les admins.
-- Plus simple si les données ne comptent pas : réimporter etudiant.sql.
-- ============================================================
USE adopte_un_etudiant;

-- 1. Profils : en attente (0) ou validé (1). Ceux déjà en base restent visibles.
ALTER TABLE etudiant ADD valide TINYINT(1) NOT NULL DEFAULT 0 AFTER specialite_id;
UPDATE etudiant SET valide = 1;

-- 2. Comptes. La table n'existe pas encore ? -> lancer le CREATE TABLE.
--    Elle existe déjà ? -> lancer seulement l'ALTER TABLE juste en dessous.
CREATE TABLE IF NOT EXISTS compte (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    etudiant_id  INT NULL,
    est_admin    TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE SET NULL
);
-- ALTER TABLE compte ADD est_admin TINYINT(1) NOT NULL DEFAULT 0;

-- 3. Choix proposés dans le formulaire de profil (si la table n'existe pas encore)
CREATE TABLE IF NOT EXISTS specialite_competence (
    specialite_id INT NOT NULL,
    competence_id INT NOT NULL,
    FOREIGN KEY (specialite_id) REFERENCES specialite(id),
    FOREIGN KEY (competence_id) REFERENCES competence(id)
);
-- à lancer seulement si la table vient d'être créée (sinon les lignes seraient en double)
-- INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
-- (1, 1), (1, 2), (1, 3), (1, 4), (1, 17), (1, 18), (1, 9), (1, 10), (1, 11),
-- (3, 1), (3, 2), (3, 3), (3, 4), (3, 17), (3, 18), (3, 11),
-- (2, 5), (2, 6), (2, 7), (2, 8), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16);

-- 4. Donner les droits admin à un compte (après son inscription sur le site)
-- UPDATE compte SET est_admin = 1 WHERE email = 'prenom.nom@lamanu-student.fr';
