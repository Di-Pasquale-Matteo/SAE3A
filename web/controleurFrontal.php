<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

use App\Jicursum\Controleur\ControleurUtilisateur;

$action = $_GET['action'] ?? $_POST['action'] ?? "afficherAccueil";
// Appel de la méthode statique $action de ControleurUtilisateur
try {
    ControleurUtilisateur::$action();
} catch (\Throwable $e) {
    ControleurUtilisateur::afficherErreur("L'action ne correspond à aucune page");
}