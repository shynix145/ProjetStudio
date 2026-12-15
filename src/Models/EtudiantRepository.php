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

    // Pour rattacher un nouveau compte à un profil déjà en base (même email)
    public function findByEmail(string $email): ?Etudiant
    {
        $sql = 'SELECT * FROM etudiant WHERE email = :email';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':email', $email);
        $query->execute();

        $ligne = $query->fetch();
        if ($ligne === false) {
            return null;
        }
        return hydrate(Etudiant::class, $ligne);
    }

    // $d = les champs du formulaire déjà validés ; renvoie l'id du nouvel étudiant
    public function creer(array $d): int
    {
        $sql = 'INSERT INTO etudiant (prenom, nom, age, ville, contrat, duree_stage, date_disponibilite, niveau,
                    description, portfolio_url, email, telephone, linkedin_url, photo, specialite_id)
                VALUES (:prenom, :nom, :age, :ville, :contrat, :duree_stage, :date_disponibilite, :niveau,
                    :description, :portfolio_url, :email, :telephone, :linkedin_url, :photo, :specialite_id)';
        $query = $this->pdo->prepare($sql);
        $query->execute($d);

        return (int) $this->pdo->lastInsertId();
    }

    public function modifier(int $id, array $d): void
    {
        $sql = 'UPDATE etudiant SET prenom = :prenom, nom = :nom, age = :age, ville = :ville, contrat = :contrat,
                    duree_stage = :duree_stage, date_disponibilite = :date_disponibilite, niveau = :niveau,
                    description = :description, portfolio_url = :portfolio_url, email = :email,
                    telephone = :telephone, linkedin_url = :linkedin_url, photo = :photo,
                    specialite_id = :specialite_id
                WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->execute($d + ['id' => $id]);
    }
}
