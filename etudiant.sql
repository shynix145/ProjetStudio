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

INSERT INTO competence (nom, type) VALUES
('Identité visuelle','competence'),  
('Maquettage UX/UI','competence'),
('Figma','logiciel'),
('Suite Adobe','logiciel'),
('Intégration HTML/CSS','competence'),
('Développement PHP','competence'),
('Visual Studio Code','logiciel'), 
('GitHub','logiciel'),   
('Community management','competence'), 
('Stratégie de contenu','competence'), 
('Canva','logiciel'),
('Javascript','competence'),
('Gestion Database','competence'),
('SQL','competence'),
('Front-end','competence'),
('Back-end','competence');

-- l'id de l'étudiant lié a l'id de la compétence 
INSERT INTO etudiant_competence (etudiant_id, competence_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 9), (1, 10), (1, 11),
(2, 5), (2, 6), (2, 8), (2, 10), (2, 11), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16),
(3, 5), (3, 6), (3, 8), (3, 10), (3, 11), (3, 12), (3, 13), (3, 14), (3, 15), (3, 16),
(4, 1), (4, 2), (4, 3), (4, 5), (4, 11), (4, 12), (4, 14);


-- choix proposés dans le formulaire de profil (specialite_id, competence_id)
-- 1 = Création/Design/Marketing, 3 = Création/Design, 2 = Développement
INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 9), (1, 10), (1, 11),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 11),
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

-- icônes des logiciels (images à mettre dans public/images/logiciels/)
-- exemple :
-- UPDATE competence SET icone = 'images/logiciels/figma.svg' WHERE nom = 'Figma';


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
