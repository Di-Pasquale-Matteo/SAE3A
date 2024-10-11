<?php
use App\Jicursum\Controleur\ControleurUtilisateur;
use App\Jicursum\Lib\ConnexionUtilisateur;

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
//require_once '../vendor/autoload.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

if (isset($_GET['controleur'])){
    $controleur = $_GET['controleur'];
}
else{
    if (ConnexionUtilisateur::estConnecte()) {
        $controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
    }
    else{
        $controleur = 'utilisateur';
    }
}


$action = $_GET['action'] ?? $_POST['action'] ?? "authentification";
$nomClasseControleur = 'App\Jicursum\Controleur\\Controleur' . ucfirst($controleur);
//echo "$controleur $action";
if (class_exists($nomClasseControleur)) {
    if (in_array($action, get_class_methods($nomClasseControleur)))
        $nomClasseControleur::$action();
    else
        $nomClasseControleur::afficherErreur("Action invalide");
} else
    ControleurUtilisateur::afficherErreur("Controleur " . $nomClasseControleur . " non trouve");