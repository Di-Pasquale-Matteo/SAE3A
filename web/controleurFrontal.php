<?php
// NE PAS UTILISER SE FICHIER DANS LA STORY


require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

// initialisation en activant l'affichage de débogage
$chargeurDeClasse = new App\Jicursum\Lib\Psr4AutoloaderClass();
$chargeurDeClasse->register();
// enregistrement d'une association "espace de nom" → "dossier"
$chargeurDeClasse->addNamespace('App\Jicursum', __DIR__ . '/../src');

use App\Jicursum\Controleur\ControleurEcole;

if (!isset($_GET['action'])){
    echo "1";
    ControleurEcole::afficherFormulaireCreationCompte();
}
else {
    $action = $_GET['action'];
    if (!isset($_GET['controleur'])) {
        echo "2";
        ControleurEcole::afficherFormulaireCreationCompte();
    } else {
        $controleur = $_GET['controleur'];
        $nomDeClasseControleur = "App\Jicursum\Controleur\Controleur" . ucfirst($controleur);

        if (method_exists($nomDeClasseControleur, $action)) {
// Appeler la méthode statique si elle existe
            $nomDeClasseControleur::$action();
        } else {
            echo "3";
            ControleurEcole::afficherFormulaireCreationCompte();
        }
    }

}