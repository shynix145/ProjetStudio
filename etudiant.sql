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
    description VARCHAR(150) NOT NULL,
    portfolio_url VARCHAR(255) NOT NULL,
    email     VARCHAR(255) NOT NULL DEFAULT '',
    telephone VARCHAR(20)  NOT NULL DEFAULT '',
    linkedin_url  VARCHAR(255) NOT NULL,
    photo         VARCHAR(255) NOT NULL,
    specialite_id INT NOT NULL,
    valide        TINYINT(1) NOT NULL DEFAULT 0,  -- 0 = en attente d'un admin, 1 = visible sur le site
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
-- est_admin = 1 : peut valider les profils (page ?url=admin). Se donne à la main, après l'inscription :
--   UPDATE compte SET est_admin = 1 WHERE email = 'prenom.nom@lamanu-student.fr';
CREATE TABLE compte (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    etudiant_id  INT NULL,
    est_admin    TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id) ON DELETE SET NULL
);

INSERT INTO specialite (nom, titre) VALUES
('Création/Design/Marketing Digital', 'DESIGNER'),
('Développement Web', 'DEVELOPER'),
('Création/Design', 'DESIGNER');

-- Aucun badge de départ : chaque élève crée le sien avec le formulaire du site
-- (?url=inscription puis ?url=profil), puis un admin le valide (?url=admin).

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

-- choix proposés dans le formulaire de profil (specialite_id, competence_id)
-- 1 = Création/Design/Marketing, 3 = Création/Design, 2 = Développement
INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 17), (1, 18), (1, 9), (1, 10), (1, 11),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 17), (3, 18), (3, 11),
(2, 5), (2, 6), (2, 7), (2, 8), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16);

