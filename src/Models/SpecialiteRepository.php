<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class SpecialiteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findAll(): array
    {
        $sql = 'SELECT * FROM specialite ORDER BY id';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $specialites = [];
        foreach ($query->fetchAll() as $ligne) {
            $specialites[] = hydrate(Specialite::class, $ligne);
        }

        return $specialites;
    }
}
