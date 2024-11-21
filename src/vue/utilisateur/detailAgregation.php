<?php

use App\Jicursum\Modele\DataObject\Aggregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;

/** @var Aggregation $aggregation */
/** @var array $regroupements */
/** @var array $regroupementsPossibleAjouter */
?>

<table>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th>Auteur</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <?php
        $numeroAggregation = $aggregation->getNumero();
        $numeroAggregationHTML = htmlspecialchars($numeroAggregation);
        $numeroAggregationURL = urlencode($numeroAggregation);
        $nomAggregationHTML = htmlspecialchars($aggregation->getNom());
        $loginAuteurHTML = htmlspecialchars($aggregation->getLoginAuteur());
        ?>
        <td><?= $numeroAggregationHTML ?></td>
        <td><?= $nomAggregationHTML ?></td>
        <td><?= $loginAuteurHTML ?></td>
    </tr>
    </tbody>
</table>

<table>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th class="text-center">Coefficient</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php
    /** @var RegroupementAgregation $regroupement */
    foreach ($regroupements as $regroupement) {
        $numeroRegroupement = $regroupement->getNumero();
        $nomRegroupement = $regroupement->getNom();
        $numeroRegroupementHTML = htmlspecialchars($numeroRegroupement);
        $nomRegroupementHTML = htmlspecialchars($nomRegroupement);
        $numeroRegroupementURL = urlencode($numeroRegroupementHTML);
        echo "
        <tr>
            <td>$numeroRegroupementHTML</td>
            <td>$nomRegroupementHTML</td>
            <td class='text-center'>{$regroupement->getCoefficient()}</td>
            <td><a class='btn btn-danger' href='controleurFrontal.php?controleur=administrateur&action=supprimerRegroupementAggregation&numAggregation=$numeroAggregationURL&numRegroupement=$numeroRegroupementURL'>Retirer</a></td>
        </tr>
        ";
    }
    ?>
    </tbody>
</table>

<h2>Rajouter un regroupement de note</h2>
<form method='get' action='controleurFrontal.php' class='formAjout'>

    <input type='hidden' name='action' value='ajouterRegroupementAggregation'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='numAggregation' value='<?=$numeroAggregationHTML?>'>

    <div class="d-flex flex-row">
        <div class="form-floating me-3">
            <input class="form-control text-center" type='number' id='coefficient_id' name='coefficient' placeholder='' value='1' min="0" required>
            <label for='coefficient_id'>Coefficient</label>
        </div>

        <div class="form-floating d-flex flex-row ms-3">
            <select class="form-select" id="floatingSelect" name="numRegroupement">
                <option value="">Choisissez un regroupement de notes</option>
                <?php
                /** @var RegroupementAgregation $regroupement */
                foreach ($regroupementsPossibleAjouter as $numeroRegroupement) {
                    $numeroRegroupementHTML = htmlspecialchars($numeroRegroupement);
                    echo "<option value='$numeroRegroupementHTML'>$numeroRegroupementHTML</option>";
                }
                ?>
            </select>
            <label for='floatingSelect'>Regroupement : </label>
        </div>

    </div>

    <div>
        <input class="btn btn-primary" type='submit' value='Rajouter le regroupement de notes à cette agrégation'>
    </div>
</form>
