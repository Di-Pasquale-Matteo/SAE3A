<?php

use App\Jicursum\Controleur\ControleurEtudiant;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>
<style>
    th:nth-child(1), td:nth-child(1) {width: 70%;}
    th:nth-child(2), td:nth-child(2) {width: 30%;}
    table {width: 50%}
</style>


<link rel="stylesheet" href="../ressources/css/styleListe.css">
<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<?php
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/aggregationsEtudiantes.php";
require __DIR__ . "/listeAvis.php";