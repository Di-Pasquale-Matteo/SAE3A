<?php
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
$nomPrenomEtudiant = htmlspecialchars($etudiant->getPrenomEtudiant()." ".$etudiant->getNomEtudiant());
?>
<h1>Profil de <?=$nomPrenomEtudiant?></h1>

<div id="vueProfilEtudiant" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center py-2">
<?php
require __DIR__ . "/listeMoyennes.php";
require __DIR__ . "/agregationsEtudiantes.php";
$typeUtilisateur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
require __DIR__ . "/listeAvis.php";
?>
</div>
