<?php
use App\Jicursum\Controleur\ControleurUtilisateur;

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
require_once '../vendor/autoload.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

$controleur = $_GET['controleur'] ?? $_POST['controleur'] ?? 'utilisateur';
$nomDeClasseControleur = "App\Jicursum\Controleur\Controleur" . ucfirst($controleur);

$action = $_GET['action'] ?? $_POST['action'] ?? "afficherAccueil";
//echo "$controleur $action";
if (class_exists($nomDeClasseControleur)) {
    if (!in_array($action, get_class_methods($nomDeClasseControleur)))
        $nomDeClasseControleur::afficherErreur("La page n'existe pas");
    else
        $nomDeClasseControleur::$action();
} else
    ControleurUtilisateur::afficherErreur("Controleur " . $nomDeClasseControleur . " non trouve");