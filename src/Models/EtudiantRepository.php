<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class EtudiantRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findAll(): array
    {
        $sql = 'SELECT * FROM etudiant ORDER BY id';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $etudiants = [];
        foreach ($query->fetchAll() as $ligne) {
            $etudiants[] = hydrate(Etudiant::class, $ligne);
        }

        return $etudiants;
    }

    public function findById(int $id): ?Etudiant
    {
        $sql = 'SELECT * FROM etudiant WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch();
        if ($ligne === false) {
            return null;
        }
        return hydrate(Etudiant::class, $ligne);
    }

    // Plusieurs étudiants d'un coup (les favoris), dans l'ordre des id donnés
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        // un ? par id : WHERE id IN (?, ?, ?)
        $marqueurs = implode(', ', array_fill(0, count($ids), '?'));
        $sql = "SELECT * FROM etudiant WHERE id IN ($marqueurs)";
        $query = $this->pdo->prepare($sql);
        foreach (array_values($ids) as $position => $id) {
            $query->bindValue($position + 1, $id, PDO::PARAM_INT);
        }
        $query->execute();

        // id => étudiant, puis on remet dans l'ordre demandé
        $parId = [];
        foreach ($query->fetchAll() as $ligne) {
            $parId[(int) $ligne['id']] = hydrate(Etudiant::class, $ligne);
        }

        $etudiants = [];
        foreach ($ids as $id) {
            if (isset($parId[$id])) {
                $etudiants[] = $parId[$id];
            }
        }
        return $etudiants;
    }
}
