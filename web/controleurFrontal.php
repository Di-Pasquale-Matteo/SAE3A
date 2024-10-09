<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

use App\Jicursum\Controleur\ControleurEtudiant;
use App\Jicursum\Controleur\ControleurUtilisateur;

if (!isset($_GET['controleur'])) {
    $_GET['controleur'] = "utilisateur";
}

$controleur = $_GET['controleur'];
$nomDeClasseControleur = "App\Jicursum\Controleur\Controleur" . ucfirst($controleur);

if (!class_exists($nomDeClasseControleur)){
    ControleurEtudiant::afficherErreur("Classe non valide");
    echo $nomDeClasseControleur;
}
else {
    if (!isset($_GET['action'])) {
        $_GET['action'] = "afficherListe";
    }
    $action = $_GET['action'];
// Appel de la méthode statique $action de ControleurUtilisateur
    $methodes = get_class_methods($nomDeClasseControleur);
    if (!in_array($action, $methodes)) {
        $nomDeClasseControleur::afficherErreur("Action non valide ".$action);
    } else
        $nomDeClasseControleur::$action();
}
?>
