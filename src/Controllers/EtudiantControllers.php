<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\EtudiantRepository;
use App\Models\SpecialiteRepository;

require_once __DIR__ . '/../Helper/function.php';

class EtudiantControllers
{
    public function index(): void
    {
        $etudiants = (new EtudiantRepository())->findAll();

        // id de la spécialité => son nom (évite un JOIN pour l'instant)
        $noms = [];
        foreach ((new SpecialiteRepository())->findAll() as $specialite) {
            $noms[$specialite->getId()] = $specialite->getNom();
        }

        render('Etudiant/liste', [
            'etudiants' => $etudiants,
            'noms' => $noms,
            'titre' => 'Les badges'
        ]);
    }

    public function PageErreur(): void
    {
        http_response_code(404);
        render('errors/404', ['titre' => 'Page non trouvée']);
    }
}
