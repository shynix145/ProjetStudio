<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class CompteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findByEmail(string $email): ?Compte
    {
        $sql = 'SELECT * FROM compte WHERE email = :email';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':email', $email);
        $query->execute();

        $ligne = $query->fetch();
        if ($ligne === false) {
            return null;
        }
        return hydrate(Compte::class, $ligne);
    }

    public function findById(int $id): ?Compte
    {
        $sql = 'SELECT * FROM compte WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch();
        if ($ligne === false) {
            return null;
        }
        return hydrate(Compte::class, $ligne);
    }

    // $etudiantId : profil déjà existant avec ce mail (sinon NULL)
    public function creer(string $email, string $motDePasseHache, ?int $etudiantId): void
    {
        $sql = 'INSERT INTO compte (email, mot_de_passe, etudiant_id) VALUES (:email, :mdp, :etudiant_id)';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':email', $email);
        $query->bindValue(':mdp', $motDePasseHache);
        $query->bindValue(':etudiant_id', $etudiantId, $etudiantId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $query->execute();
    }

    public function lierEtudiant(int $compteId, int $etudiantId): void
    {
        $sql = 'UPDATE compte SET etudiant_id = :etudiant_id WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $query->bindValue(':id', $compteId, PDO::PARAM_INT);
        $query->execute();
    }

    // Compte relié à un badge (suppression par l'admin)
    public function findByEtudiantId(int $etudiantId): ?Compte
    {
        $sql = 'SELECT * FROM compte WHERE etudiant_id = :etudiant_id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $query->execute();

        $ligne = $query->fetch();
        if ($ligne === false) {
            return null;
        }
        return hydrate(Compte::class, $ligne);
    }

    // Comptes inscrits qui n'ont pas encore rempli leur profil (page admin)
    public function findSansEtudiant(): array
    {
        $sql = 'SELECT * FROM compte WHERE etudiant_id IS NULL ORDER BY email';
        $query = $this->pdo->prepare($sql);
        $query->execute();

        $comptes = [];
        foreach ($query->fetchAll() as $ligne) {
            $comptes[] = hydrate(Compte::class, $ligne);
        }
        return $comptes;
    }

    public function supprimer(int $id): void
    {
        $sql = 'DELETE FROM compte WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }
}
