<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Helper/function.php';

class AccueilControllers
{
    public function index(): void
    {
        // l'accueil est un écran plein (dégradé) : pas d'en-tête
        render('Accueil/home', [
            'titre' => 'Accueil',
            'sansEntete' => true,
        ]);
    }
}
