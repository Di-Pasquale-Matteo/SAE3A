<?php
/** @var Ecole $ecole */
/** @var string $etudiantLogin */

use App\Jicursum\Modele\DataObject\Ecole;

$login = $ecole->getLogin();
$loginHTML = htmlspecialchars($login);
$loginURL = rawurlencode($login);
$prefix = "controleurFrontal.php?controleur=etudiant&etudiantLogin=$etudiantLogin&loginEcole=$loginURL&action=";
?>
<style>h2{font-size:3em;} .lienBouton{font-size:2em;}</style>
<h2>Demande d'accès de la part de l'École '<em><?=$loginHTML?></em>'</h2>
<div>
    <a class='lienBouton' style='background-color: var(--bleu-de-soutien); margin-right:5vw;' href='<?=$prefix.'accepterDemandeAcces'?>'>Accepter</a>
    <a class='lienBouton' style='background-color: var(--rouge-um)' href='<?=$prefix.'refuserDemandeAcces'?>'>Refuser</a>
</div>