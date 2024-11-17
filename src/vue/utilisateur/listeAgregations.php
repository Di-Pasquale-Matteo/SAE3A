<?php

use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Agregation;

/** @var Agregation[] $agregations */
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>

<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 50%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 15%;}
</style>

<link rel="stylesheet" href="../ressources/css/styleGeneral.css">

<h1>Liste des agrégations</h1>
<table>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th class="columnImage">Voir les détails et modifier</th>
        <th class="columnImage">Supprimer</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($agregations as $agregation) {
        $numero = htmlspecialchars($agregation->getNumero());
        $nom = htmlspecialchars($agregation->getNom());
        $numeroURL = rawurlencode($agregation->getNumero());
        echo "<tr>
        <td>$numero</td>
        <td>$nom</td>
        <td class='columnImage'><a href='controleurFrontal.php?controleur=$controleur&action=afficherContenuAgregation&numAgregation=$numeroURL'>
        <img src='../ressources/images/loupe&crayon.png' alt='loupe&crayon.png' width='30' id='loupeEtCrayon'> 
        </a></td>
        <td class='columnImage'><a href='controleurFrontal.php?controleur=$controleur&action=supprimerAgregation&numAgregation=$numeroURL'>
        <img src='../ressources/images/supprimer_logo.png' alt='supprimer_logo.png' width='30'>
        </a></td>";
    }
    ?>
    </tbody>
</table>

<div class="formBase">
    <h3>Créer une agrégation</h3>

    <form method="get" action="controleurFrontal.php">
        <input type="hidden" name="action" value="ajouterAgregation">
        <input type='hidden' name='controleur' value='<?=$controleur?>'>

        <div class="textfield">
            <input type="text" id="numAgregation_id" name="numAgregation" placeholder="" required>
            <label for="numAgregation_id">Numéro</label>
        </div>

        <div class="textfield">
            <input type="text" id="nomAgregation_id" name="nomAgregation" placeholder="">
            <label for="nomAgregation_id">Nom</label>
        </div>

        <input type='submit' value='Créer'>
    </form>
</div>

