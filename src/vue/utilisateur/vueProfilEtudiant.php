<?php
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>

<style>
    table, form {width: 50%;}
    form table {width: 100%}
</style>

<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<?php
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/agregationsEtudiantes.php";
$typeUtilisateur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
require __DIR__ . "/listeAvis.php";