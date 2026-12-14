-- Active: 1770213399978@@127.0.0.1@8889
CREATE DATABASE IF NOT EXISTS adopte_un_etudiant;
USE adopte_un_etudiant;

CREATE TABLE specialite (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE etudiant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom  VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    contrat VARCHAR(50) NOT NULL,
    niveau VARCHAR(2) NOT NULL, 
    description TEXT NOT NULL,
    portfolio_url VARCHAR(255) NOT NULL,
    linkedin_url  VARCHAR(255) NOT NULL,
    photo         VARCHAR(255) NOT NULL,
    specialite_id INT NOT NULL,
    FOREIGN KEY (specialite_id) REFERENCES specialite(id)
);

CREATE TABLE competence (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL
);

CREATE TABLE etudiant_competence (
    etudiant_id   INT NOT NULL,
    competence_id INT NOT NULL,
    FOREIGN KEY (etudiant_id) REFERENCES etudiant(id),
    FOREIGN KEY (competence_id) REFERENCES competence(id)
);

INSERT INTO specialite (nom) VALUES
('Création/Design/Marketing Digital'),
('Développement Web'),
('Création/Design');

-- photo : chemin depuis le dossier public/ (les images sont dans public/images/)
INSERT INTO etudiant (prenom, nom, age, contrat, niveau, description, portfolio_url, linkedin_url, photo, specialite_id) VALUES
('Léa','Gallou',19,'stage et alternance', 'B2', 'En B2 Création, je cherche un stage et une alternance pour ma B3.',
    'https://portfolio-lea-gallou.vercel.app/', 'https://www.linkedin.com/in/l%C3%A9a-gallou-9453623a6/', 'public/images/lea.jpg', 1),
('Adem', 'Merhom',19, 'stage et alternance', 'B2', 'En B2 Développement, je cherche un stage et une alternance pour ma B3.',
    'https.//portfolio-b2-seven.vercel.app', 'https://www.linkedin.com/in/adem-merhom-940012364/', 'public/images/adem.jpg', 2),
('Léonin','Charron',20,'stage et alternance','B2', 'En B2 Développement, je cherche un stage et une alternance pour ma B3.',
    'https://portefoliopoke.vercel.app/', 'https://www.linkedin.com/in/leonin-charron-308a873a5/', 'public/images/leonin.jpg', 2),
('Rina', 'Andre',19, 'stage', 'B1', 'En B1, je cherche un stage.',
    'https://exemple.fr/rina','https://exemple.fr/linkedin-rina', 'public/images/rina.jpg', 3);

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
