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
}
