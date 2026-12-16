<?php

declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Helper/function.php';

class LegalControllers
{
    // Page obligatoire : mentions légales (loi LCEN) + données personnelles et cookies (RGPD)
    public function index(): void
    {
        render('Legal/mentions', [
            'titre' => 'Mentions légales et confidentialité',
        ]);
    }
}
