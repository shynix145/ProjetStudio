<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CompetenceRepository;
use App\Models\CompteRepository;
use App\Models\EtudiantRepository;
use App\Models\ReseauRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

// Espace admin : les profils créés par les élèves n'apparaissent sur le site
// qu'une fois validés ici (colonne etudiant.valide).
// Accès : compte connecté avec compte.est_admin = 1 (donné à la main en SQL).
class AdminControllers
{
    // ?url=admin : profils en attente (badge complet) + profils visibles
    public function index(): void
    {
        $this->verifierAdmin();

        $enAttente = [];
        $valides = [];
        foreach ((new EtudiantRepository())->findAll() as $etudiant) {
            if ($etudiant->estValide()) {
                $valides[] = $etudiant;
            } else {
                $enAttente[] = $etudiant;
            }
        }

        $specialites = [];
        foreach ((new SpecialiteRepository())->findAll() as $specialite) {
            $specialites[$specialite->getId()] = $specialite;
        }

        $message = $_SESSION['message_admin'] ?? null;
        unset($_SESSION['message_admin']);

        render('Admin/liste', [
            'enAttente' => $enAttente,
            'valides' => $valides,
            'specialites' => $specialites,
            'sansBadge' => (new CompteRepository())->findSansEtudiant(),
            'reseaux' => (new ReseauRepository())->findAllParEtudiant(),
            'competences' => (new CompetenceRepository())->findAllParEtudiant(),
            'message' => $message,
            'jeton' => jetonCsrf(),
            'titre' => 'Espace admin'
        ]);
    }

    // POST ?url=admin-valider : le profil devient visible sur le site
    public function valider(): void
    {
        $this->changer(1, ' est maintenant visible sur le site.');
    }

    // POST ?url=admin-masquer : le profil disparaît du site et repasse en attente
    public function masquer(): void
    {
        $this->changer(0, ' est masqué et repasse en attente.');
    }

    // POST ?url=admin-supprimer : supprime un badge et le compte qui va avec,
    // ou un compte qui n'a pas encore de badge (champ "compte").
    public function supprimer(): void
    {
        $this->verifierAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !jetonValide()) {
            $this->retour('Action refusée, recharge la page et réessaie.');
        }

        $comptes = new CompteRepository();
        $etudiants = new EtudiantRepository();
        $etudiantId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $compteId = filter_input(INPUT_POST, 'compte', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        $etudiant = is_int($etudiantId) ? $etudiants->findById($etudiantId) : null;
        if ($etudiant !== null) {
            $compte = $comptes->findByEtudiantId($etudiant->getId());
            $nom = $etudiant->getPrenom() . ' ' . $etudiant->getNom();
        } else {
            $compte = is_int($compteId) ? $comptes->findById($compteId) : null;
            $nom = $compte?->getEmail() ?? '';
        }

        if ($etudiant === null && $compte === null) {
            $this->retour('Ce profil n\'existe plus.');
        }
        // un admin ne se supprime pas d'ici, et ne supprime pas un autre admin
        // (sinon on pourrait perdre l'accès à l'espace admin)
        if ($compte !== null && $compte->estAdmin()) {
            $this->retour($nom . ' est admin : retire d\'abord son droit admin dans phpMyAdmin.');
        }

        if ($etudiant !== null) {
            supprimerPhoto($etudiant->getPhoto());
            $etudiants->supprimer($etudiant->getId());
        }
        if ($compte !== null) {
            $comptes->supprimer($compte->getId());
        }
        $this->retour($nom . ' a été supprimé.');
    }

    // Message puis retour sur la page admin (Post / Redirect / Get)
    private function retour(string $message): never
    {
        $_SESSION['message_admin'] = $message;
        header('Location: ?url=admin');
        exit;
    }

    private function changer(int $valide, string $texte): void
    {
        $this->verifierAdmin();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $etudiants = new EtudiantRepository();
        $etudiant = is_int($id) ? $etudiants->findById($id) : null;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !jetonValide() || $etudiant === null) {
            $_SESSION['message_admin'] = 'Action refusée, recharge la page et réessaie.';
        } else {
            $etudiants->changerValidation($id, $valide);
            $_SESSION['message_admin'] = $etudiant->getPrenom() . ' ' . $etudiant->getNom() . $texte;
        }

        // Post / Redirect / Get : un F5 ne renvoie pas l'action
        header('Location: ?url=admin');
        exit;
    }

    // Relit le compte en base à chaque fois : si le droit admin est retiré, l'accès est coupé tout de suite
    private function verifierAdmin(): void
    {
        $compte = (new CompteRepository())->findById((int) ($_SESSION['compte_id'] ?? 0));
        if ($compte === null) {
            header('Location: ?url=connexion');
            exit;
        }
        if (!$compte->estAdmin()) {
            http_response_code(403);
            render('errors/403', ['titre' => 'Accès refusé']);
            exit;
        }
    }
}
