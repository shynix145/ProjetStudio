<?php

require_once '../vendor/autoload.php';

use App\Controllers\AccueilControllers;
use App\Controllers\EtudiantControllers;

$url = $_GET['url'] ?? 'accueil';
$AccueilController = new AccueilControllers;
$EtudiantController = new EtudiantControllers;

match ($url) {
    'accueil' => $AccueilController->index(),
    'badges' => $EtudiantController->index(),
    default => $EtudiantController->PageErreur()
};
