<?php

require_once '../vendor/autoload.php';

use App\Controllers\AccueilControllers;
use App\Controllers\ConnexionControllers;
use App\Controllers\EtudiantControllers;
use App\Controllers\FavorisControllers;
use App\Controllers\ThemeControllers;
use App\Controllers\WizardControllers;

// Session : garde les favoris d'un visiteur d'une page à l'autre (FavorisControllers)
session_start();

$url = $_GET['url'] ?? 'accueil';
$AccueilController = new AccueilControllers;
$EtudiantController = new EtudiantControllers;
$WizardController = new WizardControllers;
$FavorisController = new FavorisControllers;
$ThemeController = new ThemeControllers;
$ConnexionController = new ConnexionControllers;

match ($url) {
    'accueil' => $AccueilController->index(),
    'badges' => $EtudiantController->index(),
    'wizard' => $WizardController->index(),
    'resultats' => $WizardController->resultats(),
    'favoris' => $FavorisController->index(),
    'favori' => $FavorisController->show(),
    'favori-ajouter' => $FavorisController->ajouter(),
    'favori-retirer' => $FavorisController->retirer(),
    'connexion' => $ConnexionController->connexion(),
    'inscription' => $ConnexionController->inscription(),
    'deconnexion' => $ConnexionController->deconnexion(),
    'profil' => $ConnexionController->profil(),
    'theme' => $ThemeController->basculer(),
    default => $EtudiantController->PageErreur()
};
