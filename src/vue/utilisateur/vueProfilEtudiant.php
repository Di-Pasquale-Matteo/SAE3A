<?php

use App\Jicursum\Controleur\ControleurEtudiant;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\Repository\EtudiantRepository;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>
<style>
    table, form {width: 50%}
    form table {width: 100%}
</style>

<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<?php
$moyennes = EtudiantRepository::recupererMoyennes($etudiant);
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/aggregationsEtudiantes.php";
$estAdmin = ConnexionUtilisateur::getTypeUtilisateurConnecte() == 'administrateur';
require __DIR__ . "/listeAvis.php";