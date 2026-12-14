<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class ReseauRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    // Tous les réseaux, rangés par étudiant : [etudiant_id => [Reseau, Reseau...]]
    public function findAllParEtudiant(): array
    {
        $sql = 'SELECT * FROM reseau ORDER BY etudiant_id, nom';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $reseaux = [];
        foreach ($query->fetchAll() as $ligne) {
            $reseau = hydrate(Reseau::class, $ligne);
            $reseaux[$reseau->getEtudiantId()][] = $reseau;
        }

        return $reseaux;
    }

    // Les réseaux d'un seul étudiant (pour une future page détail)
    public function findByEtudiant(int $etudiantId): array
    {
        $sql = 'SELECT * FROM reseau WHERE etudiant_id = :etudiant_id ORDER BY nom';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $query->execute();

        $reseaux = [];
        foreach ($query->fetchAll() as $ligne) {
            $reseaux[] = hydrate(Reseau::class, $ligne);
        }

        return $reseaux;
    }
}
