<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CompetenceRepository;
use App\Models\EtudiantRepository;
use App\Models\ReseauRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

// Favoris : les id des étudiants "coupés" sont gardés dans la session PHP
// ($_SESSION['favoris'], dans l'ordre de la découpe). La session est démarrée
// dans public/index.php.
class FavorisControllers
{
    // ?url=favoris : la liste des favoris
    public function index(): void
    {
        $etudiants = (new EtudiantRepository())->findByIds($this->lire());

        render('Favoris/liste', [
            'etudiants' => $etudiants,
            'specialites' => $this->specialites(),
            'competences' => (new CompetenceRepository())->findAllParEtudiant(),
            'message' => $this->prendreMessage(),
            'titre' => 'Favoris'
        ]);
    }

    // ?url=favori&id=3 : le badge complet d'un étudiant (comme show() dans Bibliothèque)
    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $etudiant = (new EtudiantRepository())->findById($id);

        if ($etudiant === null) {
            (new EtudiantControllers())->PageErreur();
            return;
        }

        render('Favoris/detail', [
            'etudiant' => $etudiant,
            'estFavori' => in_array($id, $this->lire(), true),
            'specialites' => $this->specialites(),
            'reseaux' => (new ReseauRepository())->findAllParEtudiant(),
            'competences' => (new CompetenceRepository())->findAllParEtudiant(),
            'titre' => 'Badge de ' . $etudiant->getPrenom()
        ]);
    }

    // POST ?url=favori-ajouter : appelé par js/decoupe.js quand on coupe un badge.
    // Pas de page à afficher : on répond juste par un code HTTP.
    public function ajouter(): void
    {
        $id = $this->idEnvoye();
        if ($id === null) {
            http_response_code(400);   // requête invalide
            return;
        }

        $favoris = $this->lire();
        if (!in_array($id, $favoris, true)) {
            $favoris[] = $id;
            $_SESSION['favoris'] = $favoris;
        }
        http_response_code(204);       // OK, rien à renvoyer
    }

    // POST ?url=favori-retirer : bouton × de la liste ou "Retirer des favoris" du badge
    public function retirer(): void
    {
        $id = $this->idEnvoye();
        if ($id !== null) {
            $_SESSION['favoris'] = array_values(array_diff($this->lire(), [$id]));

            $etudiant = (new EtudiantRepository())->findById($id);
            if ($etudiant !== null) {
                $_SESSION['message'] = $etudiant->getPrenom() . ' ne fait plus partie de vos favoris.';
            }
        }

        // Post / Redirect / Get : on revient sur la liste (un F5 ne renvoie pas le formulaire)
        header('Location: ?url=favoris');
        exit;
    }

    // Les id en session (toujours des entiers)
    private function lire(): array
    {
        return array_map('intval', $_SESSION['favoris'] ?? []);
    }

    // L'id envoyé en POST, s'il est valide et que l'étudiant existe ; sinon null
    private function idEnvoye(): ?int
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!is_int($id) || (new EtudiantRepository())->findById($id) === null) {
            return null;
        }
        return $id;
    }

    // Message "flash" : affiché une seule fois, puis effacé
    private function prendreMessage(): ?string
    {
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);
        return $message;
    }

    // id de la spécialité => l'objet Specialite
    private function specialites(): array
    {
        $specialites = [];
        foreach ((new SpecialiteRepository())->findAll() as $specialite) {
            $specialites[$specialite->getId()] = $specialite;
        }
        return $specialites;
    }
}
