<?php
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>

<style>
    th:nth-child(1), td:nth-child(1) {width: 70%;}
    th:nth-child(2), td:nth-child(2) {width: 30%;}
    table, form {width: 50%; margin: 20px;}
    form table {width: 100%}
</style>

<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<?php
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/agregationsEtudiantes.php";
$typeUtilisateur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
require __DIR__ . "/listeAvis.php";