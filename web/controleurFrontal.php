<?php
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Lib\MessageFlash;

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
//require_once '../vendor/autoload.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

if (isset($_REQUEST['controleur'])){
    $controleur = $_REQUEST['controleur'];
}
else{
    if (ConnexionUtilisateur::estConnecte()) {
        $controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
    }
    else{
        $controleur = 'utilisateur';
    }
}


$action = $_REQUEST['action'] ?? "authentification";
$nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($controleur);
//echo "$controleur $action";
if (!class_exists($nomClasseControleur)) {
    MessageFlash::ajouter("warning", "Le controleur {$controleur} n'existe pas");
    ControleurUtilisateur::redirectionVersActionURL("authentification","utilisateur");
}
if (!in_array($action, get_class_methods($nomClasseControleur))){
    MessageFlash::ajouter("warning","L'action $action n'existe pas");
    ControleurUtilisateur::redirectionVersActionURL("authentification","utilisateur");
}
$nomClasseControleur::$action();
