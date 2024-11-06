<?php

use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Aggregation;

/** @var Aggregation[] $aggregations */
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>

<link rel="stylesheet" href="../ressources/css/styleGeneral.css">

<h1>Liste des agrégations</h1>
<table>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th>Voir les détails et modifier</th>
        <th>Supprimer</th>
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
        <td><a href='controleurFrontal.php?controleur=$controleur&action=afficherContenuAggregation&numAggregation=$numeroURL'>Details</a></td>
        <td><a href='controleurFrontal.php?controleur=$controleur&action=supprimerAggregation&numAggregation=$numeroURL'>Supprimer</a></td>";
    }
    ?>
    </tbody>
</table>

<div class="formBase">
    <h3>Créer une agrégation</h3>

    <form method="get" action="controleurFrontal.php">
        <input type="hidden" name="action" value="ajouterAggregation">
        <input type='hidden' name='controleur' value='<?=$controleur?>'>

        <div class="textfield">
            <input type="text" id="numAggregation_id" name="numAggregation" placeholder="" required>
            <label for="numAggregation_id">Numéro</label>
        </div>

        <div class="textfield">
            <input type="text" id="nomAggregation_id" name="nomAggregation" placeholder="">
            <label for="nomAggregation_id">Nom</label>
        </div>

        <input type='submit' value='Créer'>
    </form>
</div>

