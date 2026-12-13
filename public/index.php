<?php

require_once '../vendor/autoload.php';

use App\Controllers\EtudiantControllers;

$url = $_GET['url'] ?? 'accueil';
$EtudiantController = new EtudiantControllers;

match ($url) {
    'accueil' => $EtudiantController->index(),
    default => $EtudiantController->PageErreur()
};
