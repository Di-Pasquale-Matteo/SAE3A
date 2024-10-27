<?php
/** @var Ecole $compteAttente */
use App\Jicursum\Modele\DataObject\Ecole;

$login = $compteAttente->getLogin();
$loginHTML = htmlspecialchars($login);
$loginURL = rawurlencode($login);

$prefix = "controleurFrontal.php?controleur=administrateur&login=$loginURL&action=";
?>
<style>h2{font-size:3em;} .lienBouton{font-size:2em;}</style>
<h2>Demande de création de la part de l'École '<em><?=$loginHTML?></em>'</h2>
<div>
    <a class='lienBouton' style='background-color: var(--bleu-de-soutien); margin-right:5vw;' href='<?=$prefix.'accepterDemande'?>'>Accepter</a>
    <a class='lienBouton' style='background-color: var(--rouge-um)' href='<?=$prefix.'refuserDemande'?>'>Refuser</a>
</div>
