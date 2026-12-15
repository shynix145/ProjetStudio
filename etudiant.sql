-- Active: 1772525806919@@127.0.0.1@3306@adopte_un_etudiant
CREATE DATABASE IF NOT EXISTS adopte_un_etudiant;
USE adopte_un_etudiant;

DROP TABLE IF EXISTS compte;
DROP TABLE IF EXISTS reseau;
DROP TABLE IF EXISTS specialite_competence;
DROP TABLE IF EXISTS etudiant_competence;
DROP TABLE IF EXISTS etudiant;
DROP TABLE IF EXISTS competence;
DROP TABLE IF EXISTS specialite;

CREATE TABLE specialite (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nom   VARCHAR(100) NOT NULL,
    titre VARCHAR(50)  NOT NULL DEFAULT ''   -- grand titre du badge : DESIGNER, DEVELOPER, MARKETING
);

CREATE TABLE etudiant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom  VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    ville VARCHAR(100) NOT NULL DEFAULT '',
    contrat VARCHAR(50) NOT NULL,
    duree_stage VARCHAR(50) NULL,               -- ex. "4 mois" (NULL si alternance seule)
    date_disponibilite DATE NULL,               -- NULL = "Disponible maintenant !"
    niveau VARCHAR(2) NOT NULL,
    description TEXT NOT NULL,
    portfolio_url VARCHAR(255) NOT NULL,
    email     VARCHAR(255) NOT NULL DEFAULT '',
    telephone VARCHAR(20)  NOT NULL DEFAULT '',
    linkedin_url  VARCHAR(255) NOT NULL,
    photo         VARCHAR(255) NOT NULL,
    specialite_id INT NOT NULL,
    FOREIGN KEY (specialite_id) REFERENCES specialite(id)
);

CREATE TABLE competence (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom   VARCHAR(100) NOT NULL,
    type  VARCHAR(20) NOT NULL,
    icone VARCHAR(255) NULL                     -- image du logiciel (Ps, Ai, Figma...), NULL pour une compétence
);

CREATE TABLE etudiant_competence (
    etudiant_id   INT NOT NULL,
    competence_id INT NOT NULL,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id),
    FOREIGN KEY (competence_id) REFERENCES competence(id)
);

-- Quelles compétences / logiciels sont proposés dans le formulaire selon la spécialité
CREATE TABLE specialite_competence (
    specialite_id INT NOT NULL,
    competence_id INT NOT NULL,
    FOREIGN KEY (specialite_id) REFERENCES specialite(id),
    FOREIGN KEY (competence_id) REFERENCES competence(id)
);

-- "Mes réseaux" : un étudiant peut avoir plusieurs réseaux (Instagram, TikTok, X, LinkedIn...)
CREATE TABLE reseau (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50)  NOT NULL,
    pseudo      VARCHAR(100) NOT NULL,
    url         VARCHAR(255) NOT NULL,
    etudiant_id INT NOT NULL,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE CASCADE
);

-- Connexion des élèves : mail scolaire + mot de passe (stocké haché, jamais en clair)
-- etudiant_id reste NULL tant que l'élève n'a pas rempli son profil
CREATE TABLE compte (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    etudiant_id  INT NULL,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE SET NULL
);

INSERT INTO specialite (nom, titre) VALUES
('Création/Design/Marketing Digital', 'DESIGNER'),
('Développement Web', 'DEVELOPER'),
('Création/Design', 'DESIGNER');

-- photo : chemin vu depuis public/ (fichier dans public/images/ -> 'images/lea.jpg')
INSERT INTO etudiant (prenom, nom, age, contrat, niveau, description, portfolio_url, linkedin_url, photo, specialite_id) VALUES
('Léa','Gallou',19,'stage et alternance', 'B2', 'En B2 Création, je cherche un stage et une alternance pour ma B3.',
    'https://portfolio-lea-gallou.vercel.app/', 'https://www.linkedin.com/in/l%C3%A9a-gallou-9453623a6/', 'images/lea.jpg', 1),
('Adem', 'Merhom',19, 'stage et alternance', 'B2', 'En B2 Développement, je cherche un stage et une alternance pour ma B3.',
    'https.//portfolio-b2-seven.vercel.app', 'https://www.linkedin.com/in/adem-merhom-940012364/', 'images/adem.jpg', 2),
('Léonin','Charron',20,'stage et alternance','B2', 'En B2 Développement, je cherche un stage et une alternance pour ma B3.',
    'https://portefoliopoke.vercel.app/', 'https://www.linkedin.com/in/leonin-charron-308a873a5/', 'images/leonin.jpg', 2),
('Rina', 'Andre',19, 'stage', 'B1', 'En B1, je cherche un stage.',
    'https://exemple.fr/rina','https://exemple.fr/linkedin-rina', 'images/rina.jpg', 3);

-- icone : chemin vu depuis public/ (images/icones/...). Carré noir du badge : icônes dessinées en blanc
INSERT INTO competence (nom, type, icone) VALUES
('Identité visuelle','competence', 'images/icones/identite-visuelle.svg'),
('Maquettage UX/UI','competence', 'images/icones/maquettage-ux-ui.svg'),
('Figma','logiciel', 'images/icones/figma.svg'),
('Photoshop','logiciel', 'images/icones/photoshop.svg'),
('Intégration HTML/CSS','competence', 'images/icones/integration-html-css.svg'),
('Développement PHP','competence', 'images/icones/developpement-php.svg'),
('Visual Studio Code','logiciel', 'images/icones/visual-studio-code.svg'),
('GitHub','logiciel', 'images/icones/github.svg'),
('Community management','competence', 'images/icones/community-management.svg'),
('Stratégie de contenu','competence', 'images/icones/strategie-de-contenu.svg'),
('Canva','logiciel', 'images/icones/canva.svg'),
('Javascript','competence', 'images/icones/javascript.svg'),
('Gestion Database','competence', 'images/icones/gestion-database.svg'),
('SQL','competence', 'images/icones/sql.svg'),
('Front-end','competence', 'images/icones/front-end.svg'),
('Back-end','competence', 'images/icones/back-end.svg'),
('Illustrator','logiciel', 'images/icones/illustrator.svg'),
('InDesign','logiciel', 'images/icones/indesign.svg');

-- l'id de l'étudiant lié a l'id de la compétence 
INSERT INTO etudiant_competence (etudiant_id, competence_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 17), (1, 18), (1, 9), (1, 10), (1, 11),
(2, 5), (2, 6), (2, 8), (2, 10), (2, 11), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16),
(3, 5), (3, 6), (3, 8), (3, 10), (3, 11), (3, 12), (3, 13), (3, 14), (3, 15), (3, 16),
(4, 1), (4, 2), (4, 3), (4, 17), (4, 18), (4, 5), (4, 11), (4, 12), (4, 14);


-- choix proposés dans le formulaire de profil (specialite_id, competence_id)
-- 1 = Création/Design/Marketing, 3 = Création/Design, 2 = Développement
INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 17), (1, 18), (1, 9), (1, 10), (1, 11),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 17), (3, 18), (3, 11),
(2, 5), (2, 6), (2, 7), (2, 8), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16);

-- réseaux de chaque étudiant (etudiant_id = id de l'étudiant)
-- pour l'instant : les LinkedIn déjà connus, ajouter Instagram / TikTok / X sur le même modèle
INSERT INTO reseau (nom, pseudo, url, etudiant_id) VALUES
('LinkedIn', 'Léa Gallou',      'https://www.linkedin.com/in/l%C3%A9a-gallou-9453623a6/', 1),
('LinkedIn', 'Adem Merhom',     'https://www.linkedin.com/in/adem-merhom-940012364/',     2),
('LinkedIn', 'Léonin Charron',  'https://www.linkedin.com/in/leonin-charron-308a873a5/',  3),
('LinkedIn', 'Rina Andre',      'https://exemple.fr/linkedin-rina',                       4);

-- ville, durée de stage, disponibilité, email, téléphone : à remplir pour chaque étudiant
-- (en attendant : ville / email / téléphone vides, durée et date à NULL = "Disponible maintenant !")
-- exemple :
-- UPDATE etudiant SET ville = 'Chartres', duree_stage = '4 mois', date_disponibilite = '2026-04-27',
--        email = 'prenom.nom@exemple.fr', telephone = '01.02.03.04.05' WHERE id = 1;


-- ============================================================
-- Base DÉJÀ créée ? Lancer seulement ces lignes dans phpMyAdmin
-- ============================================================
-- ALTER TABLE etudiant
--     ADD ville              VARCHAR(100) NOT NULL DEFAULT '' AFTER age,
--     ADD duree_stage        VARCHAR(50)  NULL     AFTER contrat,
--     ADD date_disponibilite DATE         NULL     AFTER duree_stage,
--     ADD email              VARCHAR(255) NOT NULL DEFAULT '' AFTER portfolio_url,
--     ADD telephone          VARCHAR(20)  NOT NULL DEFAULT '' AFTER email;
-- ALTER TABLE specialite ADD titre VARCHAR(50) NOT NULL DEFAULT '' AFTER nom;
-- ALTER TABLE competence ADD icone VARCHAR(255) NULL AFTER type;
-- UPDATE specialite SET titre = 'DESIGNER'  WHERE id IN (1, 3);
-- UPDATE specialite SET titre = 'DEVELOPER' WHERE id = 2;

-- Base DÉJÀ créée ? Pour la connexion, lancer seulement ceci :
-- CREATE TABLE compte (
--     id           INT AUTO_INCREMENT PRIMARY KEY,
--     email        VARCHAR(255) NOT NULL UNIQUE,
--     mot_de_passe VARCHAR(255) NOT NULL,
--     etudiant_id  INT NULL,
--     FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE SET NULL
-- );

-- Base DÉJÀ créée ? Pour les compétences du formulaire, lancer seulement ceci :
-- CREATE TABLE specialite_competence (
--     specialite_id INT NOT NULL,
--     competence_id INT NOT NULL,
--     FOREIGN KEY (specialite_id) REFERENCES specialite(id),
--     FOREIGN KEY (competence_id) REFERENCES competence(id)
-- );
-- INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
-- (1, 1), (1, 2), (1, 3), (1, 4), (1, 9), (1, 10), (1, 11),
-- (3, 1), (3, 2), (3, 3), (3, 4), (3, 11),
-- (2, 5), (2, 6), (2, 7), (2, 8), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16);

-- Base DÉJÀ créée ? Pour les icônes des compétences, lancer seulement ceci :
-- UPDATE competence SET icone = 'images/icones/identite-visuelle.svg' WHERE nom = 'Identité visuelle';
-- UPDATE competence SET icone = 'images/icones/maquettage-ux-ui.svg' WHERE nom = 'Maquettage UX/UI';
-- UPDATE competence SET icone = 'images/icones/figma.svg' WHERE nom = 'Figma';
-- Suite Adobe devient Photoshop + Illustrator + InDesign (3 logiciels, comme sur le Figma) :
-- UPDATE competence SET nom = 'Photoshop', icone = 'images/icones/photoshop.svg' WHERE id = 4;
-- INSERT INTO competence (nom, type, icone) VALUES ('Illustrator','logiciel','images/icones/illustrator.svg'), ('InDesign','logiciel','images/icones/indesign.svg');
-- INSERT INTO etudiant_competence (etudiant_id, competence_id) VALUES (1,17),(1,18),(4,17),(4,18);
-- INSERT INTO specialite_competence (specialite_id, competence_id) VALUES (1,17),(1,18),(3,17),(3,18);
-- UPDATE competence SET icone = 'images/icones/integration-html-css.svg' WHERE nom = 'Intégration HTML/CSS';
-- UPDATE competence SET icone = 'images/icones/developpement-php.svg' WHERE nom = 'Développement PHP';
-- UPDATE competence SET icone = 'images/icones/visual-studio-code.svg' WHERE nom = 'Visual Studio Code';
-- UPDATE competence SET icone = 'images/icones/github.svg' WHERE nom = 'GitHub';
-- UPDATE competence SET icone = 'images/icones/community-management.svg' WHERE nom = 'Community management';
-- UPDATE competence SET icone = 'images/icones/strategie-de-contenu.svg' WHERE nom = 'Stratégie de contenu';
-- UPDATE competence SET icone = 'images/icones/canva.svg' WHERE nom = 'Canva';
-- UPDATE competence SET icone = 'images/icones/javascript.svg' WHERE nom = 'Javascript';
-- UPDATE competence SET icone = 'images/icones/gestion-database.svg' WHERE nom = 'Gestion Database';
-- UPDATE competence SET icone = 'images/icones/sql.svg' WHERE nom = 'SQL';
-- UPDATE competence SET icone = 'images/icones/front-end.svg' WHERE nom = 'Front-end';
-- UPDATE competence SET icone = 'images/icones/back-end.svg' WHERE nom = 'Back-end';
