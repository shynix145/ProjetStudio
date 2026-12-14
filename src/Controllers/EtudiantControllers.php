<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CompetenceRepository;
use App\Models\EtudiantRepository;
use App\Models\ReseauRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

class EtudiantControllers
{
    public function index(): void
    {
        $etudiants = (new EtudiantRepository())->findAll();

        // id de la spécialité => l'objet Specialite (nom + titre du badge)
        $specialites = [];
        foreach ((new SpecialiteRepository())->findAll() as $specialite) {
            $specialites[$specialite->getId()] = $specialite;
        }

        // id de l'étudiant => ses réseaux / ses compétences et logiciels (une requête chacun pour tous)
        $reseaux = (new ReseauRepository())->findAllParEtudiant();
        $competences = (new CompetenceRepository())->findAllParEtudiant();

        render('Etudiant/liste', [
            'etudiants' => $etudiants,
            'specialites' => $specialites,
            'reseaux' => $reseaux,
            'competences' => $competences,
            'titre' => 'Les badges'
        ]);
    }

    public function PageErreur(): void
    {
        http_response_code(404);
        render('errors/404', ['titre' => 'Page non trouvée']);
    }
}
