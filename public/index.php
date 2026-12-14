<?php

require_once '../vendor/autoload.php';

use App\Controllers\AccueilControllers;
use App\Controllers\EtudiantControllers;
use App\Controllers\WizardControllers;

$url = $_GET['url'] ?? 'accueil';
$AccueilController = new AccueilControllers;
$EtudiantController = new EtudiantControllers;
$WizardController = new WizardControllers;

match ($url) {
    'accueil' => $AccueilController->index(),
    'badges' => $EtudiantController->index(),
    'wizard' => $WizardController->index(),
    'resultats' => $WizardController->resultats(),
    default => $EtudiantController->PageErreur()
};
