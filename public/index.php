<?php

require_once '../vendor/autoload.php';

use App\Controllers\AccueilControllers;
use App\Controllers\AdminControllers;
use App\Controllers\ConnexionControllers;
use App\Controllers\EtudiantControllers;
use App\Controllers\FavorisControllers;
use App\Controllers\LegalControllers;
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
$AdminController = new AdminControllers;
$LegalController = new LegalControllers;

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
    'compte-supprimer' => $ConnexionController->supprimer(),
    'theme' => $ThemeController->basculer(),
    'admin' => $AdminController->index(),
    'admin-valider' => $AdminController->valider(),
    'admin-masquer' => $AdminController->masquer(),
    'admin-supprimer' => $AdminController->supprimer(),
    'mentions-legales' => $LegalController->index(),
    default => $EtudiantController->PageErreur()
};
