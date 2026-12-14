<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Helper/function.php';

class AccueilControllers
{
    public function index(): void
    {
        render('Accueil/home',
         ['titre' => 'Accueil']);
    }
}
