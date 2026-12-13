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
}
