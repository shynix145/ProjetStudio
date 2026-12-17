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

    // Tous les profils, validés ou non (page admin)
    public function findAll(): array
    {
        return $this->lister('SELECT * FROM etudiant ORDER BY id');
    }

    // Seulement les profils validés par un admin : ce que voit le public (swipe, wizard)
    public function findAllValides(): array
    {
        return $this->lister('SELECT * FROM etudiant WHERE valide = 1 ORDER BY id');
    }

    private function lister(string $sql): array
    {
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

    // Un profil visible par le public (page d'un favori) : null s'il n'est pas validé
    public function findValideById(int $id): ?Etudiant
    {
        $etudiant = $this->findById($id);
        return $etudiant !== null && $etudiant->estValide() ? $etudiant : null;
    }

    // Plusieurs étudiants d'un coup (les favoris), dans l'ordre des id donnés
    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        // un ? par id : WHERE id IN (?, ?, ?)
        $marqueurs = implode(', ', array_fill(0, count($ids), '?'));
        $sql = "SELECT * FROM etudiant WHERE valide = 1 AND id IN ($marqueurs)";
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

    // Un profil modifié repasse en attente : un admin doit revoir les changements
    public function modifier(int $id, array $d): void
    {
        $sql = 'UPDATE etudiant SET prenom = :prenom, nom = :nom, age = :age, ville = :ville, contrat = :contrat,
                    duree_stage = :duree_stage, date_disponibilite = :date_disponibilite, niveau = :niveau,
                    description = :description, portfolio_url = :portfolio_url, email = :email,
                    telephone = :telephone, linkedin_url = :linkedin_url, photo = :photo,
                    specialite_id = :specialite_id, valide = 0
                WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->execute($d + ['id' => $id]);
    }

    // Page admin : 1 = valider (visible sur le site), 0 = masquer (repasse en attente)
    public function changerValidation(int $id, int $valide): void
    {
        $sql = 'UPDATE etudiant SET valide = :valide WHERE id = :id';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':valide', $valide, PDO::PARAM_INT);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }

    // Supprime le badge et ses compétences.
    // Les réseaux partent avec (ON DELETE CASCADE) ; compte.etudiant_id repasse à NULL (ON DELETE SET NULL).
    public function supprimer(int $id): void
    {
        $this->pdo->beginTransaction();

        $query = $this->pdo->prepare('DELETE FROM etudiant_competence WHERE etudiant_id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $query = $this->pdo->prepare('DELETE FROM etudiant WHERE id = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $this->pdo->commit();
    }
}
