<?php

use App\Jicursum\Controleur\ControleurEtudiant;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>
<style>
    th:nth-child(1), td:nth-child(1) {width: 70%;}
    th:nth-child(2), td:nth-child(2) {width: 30%;}
    table, form {width: 50%}
    form table {width: 100%}
</style>

<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<?php
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/aggregationsEtudiantes.php";

if(ConnexionUtilisateur::getTypeUtilisateurConnecte() == 'administrateur')
    require __DIR__ . "/../administrateur/formulaireEditionAvis.php";
else
    require __DIR__ . "/listeAvis.php";