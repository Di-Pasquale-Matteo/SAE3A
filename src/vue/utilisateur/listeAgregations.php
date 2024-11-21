<?php

use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Aggregation;

/** @var Aggregation[] $aggregations */
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>
<!--suppress HtmlUnknownTarget -->
<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 50%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 15%;}
</style>
<link rel='stylesheet' href='../ressources/css/styleGeneral.css'>

<h1>Liste des agrégations</h1>
<table class='mb-5'>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th class='text-center'>Voir les détails et modifier</th>
        <th class='text-center'>Supprimer</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($aggregations as $aggregation) {
        $numero = htmlspecialchars($aggregation->getNumero());
        $nom = htmlspecialchars($aggregation->getNom());
        $numeroURL = rawurlencode($aggregation->getNumero());
        echo "<tr>
        <td>$numero</td>
        <td>$nom</td>
        <td class='text-center'><a href='controleurFrontal.php?controleur=$controleur&action=afficherContenuAggregation&numAggregation=$numeroURL'>
        <img src='../ressources/images/edit.svg' alt='Bouton détails ou modifier' id='loupeEtCrayon' class='hoverInvert'> 
        </a></td>
        <td class='text-center'><a href='controleurFrontal.php?controleur=$controleur&action=supprimerAggregation&numAggregation=$numeroURL'>
        <img src='../ressources/images/trash.svg' alt='Bouton supprimer' width='50'>
        </a></td>";
    }
    ?>
    </tbody>
</table>

<div class='d-flex flex-column align-items-center'>
    <h3>Créer une agrégation</h3>

    <form method='get' action='controleurFrontal.php' class='d-flex flex-row align-items-center formAjout'>
        <input type='hidden' name='action' value='ajouterAggregation'>
        <input type='hidden' name='controleur' value='<?=$controleur?>'>

        <div class='form-floating'>
            <input type='text' class='form-control' id='numAggregation' name='numAggregation' placeholder=''>
            <label for='numAggregation'>Numéro</label>
        </div>

        <div class='form-floating'>
            <input type='text' class='form-control' id='nomAggregation_id' name='nomAggregation' placeholder=''>
            <label for='nomAggregation_id'>Nom</label>
        </div>

        <input class='btn btn-primary' type='submit' value='Créer'>
    </form>
</div>

<style>
    tr:hover td .hoverInvert{
        filter: invert();
    }
</style>
