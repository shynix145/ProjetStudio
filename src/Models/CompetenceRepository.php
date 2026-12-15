<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class CompetenceRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    // Compétences et logiciels de tous les étudiants, rangés par étudiant :
    // [etudiant_id => ['competences' => [Competence...], 'logiciels' => [Competence...]]]
    public function findAllParEtudiant(): array
    {
        $sql = 'SELECT c.*, ec.etudiant_id
                FROM competence c
                INNER JOIN etudiant_competence ec ON ec.competence_id = c.id
                ORDER BY ec.etudiant_id, c.nom';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $resultat = [];
        foreach ($query->fetchAll() as $ligne) {
            $competence = hydrate(Competence::class, $ligne);
            $groupe = $competence->estLogiciel() ? 'logiciels' : 'competences';
            $resultat[$competence->getEtudiantId()][$groupe][] = $competence;
        }

        return $resultat;
    }

    // Choix du formulaire : [specialite_id => [Competence...]] (compétences d'abord, puis logiciels)
    public function findParSpecialite(): array
    {
        $sql = 'SELECT c.*, sc.specialite_id
                FROM competence c
                INNER JOIN specialite_competence sc ON sc.competence_id = c.id
                ORDER BY sc.specialite_id, c.type, c.nom';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $resultat = [];
        foreach ($query->fetchAll() as $ligne) {
            $resultat[(int) $ligne['specialite_id']][] = hydrate(Competence::class, $ligne);
        }
        return $resultat;
    }

    // Les id cochés par un étudiant (pour pré-cocher le formulaire)
    public function findIdsParEtudiant(int $etudiantId): array
    {
        $sql = 'SELECT competence_id FROM etudiant_competence WHERE etudiant_id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':id', $etudiantId, PDO::PARAM_INT);
        $query->execute();

        return array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN));
    }

    // On efface les anciens choix puis on enregistre les nouveaux
    public function remplacerPourEtudiant(int $etudiantId, array $competenceIds): void
    {
        $sql = 'DELETE FROM etudiant_competence WHERE etudiant_id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':id', $etudiantId, PDO::PARAM_INT);
        $query->execute();

        $sql = 'INSERT INTO etudiant_competence (etudiant_id, competence_id) VALUES (:etudiant_id, :competence_id)';
        $query = $this->pdo->prepare($sql);
        foreach ($competenceIds as $competenceId) {
            $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
            $query->bindValue(':competence_id', $competenceId, PDO::PARAM_INT);
            $query->execute();
        }
    }
}
