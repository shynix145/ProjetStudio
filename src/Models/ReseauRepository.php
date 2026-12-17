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

    // Formulaire de profil : remplace le LinkedIn de l'étudiant (un seul par étudiant).
    // Les autres réseaux (Instagram, TikTok...) ne sont pas touchés.
    public function remplacerLinkedin(int $etudiantId, string $url, string $pseudo): void
    {
        $sql = "DELETE FROM reseau WHERE etudiant_id = :etudiant_id AND nom = 'LinkedIn'";
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $query->execute();

        // LinkedIn laissé vide (facultatif) : on s'arrête là, il n'apparaît plus dans "Mes réseaux"
        if ($url === '') {
            return;
        }

        $sql = "INSERT INTO reseau (nom, pseudo, url, etudiant_id) VALUES ('LinkedIn', :pseudo, :url, :etudiant_id)";
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':pseudo', $pseudo);
        $query->bindValue(':url', $url);
        $query->bindValue(':etudiant_id', $etudiantId, PDO::PARAM_INT);
        $query->execute();
    }
}
