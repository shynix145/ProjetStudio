-- Séparer Design et Marketing (à lancer UNE fois sur une base déjà créée : en ligne, chez Adem...)
-- 1 = Marketing Digital (MARKETING, turquoise), 2 = Développement Web (DEVELOPER, bleu), 3 = Création/Design (DESIGNER, rose)
UPDATE specialite SET nom = 'Marketing Digital', titre = 'MARKETING' WHERE id = 1;

-- compétences / logiciels proposés aux élèves Marketing dans le formulaire de profil
DELETE FROM specialite_competence WHERE specialite_id = 1;
INSERT INTO specialite_competence (specialite_id, competence_id) VALUES
(1, 9), (1, 10), (1, 11), (1, 3), (1, 4);
