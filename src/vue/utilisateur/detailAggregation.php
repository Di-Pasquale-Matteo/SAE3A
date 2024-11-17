<?php

use App\Jicursum\Configuration\ConfigurationSite;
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
        <th>Coefficient</th>
        <th>Retirer</th>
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
            <td>{$regroupement->getCoefficient()}</td>
            <td><a class='lienBouton' href='controleurFrontal.php?controleur=administrateur&action=supprimerRegroupementAggregation&numAggregation=$numeroAggregationURL&numRegroupement=$numeroRegroupementURL'>❌</a></td>
        </tr>
        ";
    }
    ?>
    </tbody>
</table>

<h2>Rajouter un regroupement de note</h2>
<form method='<?php echo (ConfigurationSite::getDebug()? 'get' : 'post') ?>' action='controleurFrontal.php' class='verticalMargin'>

    <input type='hidden' name='action' value='ajouterRegroupementAggregation'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='numAggregation' value='<?=$numeroAggregationHTML?>'>

    <div class='textfield'>
        <input type='number' min="1" id='coefficient_id' name='coefficient' placeholder='' required>
        <label for='coefficient_id'>Coefficient</label>
    </div>

    <div>
        <label for='regroupement_id'>Regroupement : </label>
        <select id="regroupement_id" name="numRegroupement">
            <option value="">--Choisissez un regroupement de notes--</option>
            <?php
            /** @var RegroupementAgregation $regroupement */
            foreach ($regroupementsPossibleAjouter as $numeroRegroupement) {
                $numeroRegroupementHTML = htmlspecialchars($numeroRegroupement);
                echo "<option value='$numeroRegroupementHTML'>$numeroRegroupementHTML</option>";
            }
            ?>
        </select>
    </div>

    <div>
        <input type='submit' value='Rajouter le regroupement de notes à cette agrégation'>
    </div>
</form>
