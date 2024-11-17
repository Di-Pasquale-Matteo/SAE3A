<?php

use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;

/** @var Agregation $agregation */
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
        $numeroAgregation = $agregation->getNumero();
        $numeroAgregationHTML = htmlspecialchars($numeroAgregation);
        $numeroAgregationURL = urlencode($numeroAgregation);
        $nomAgregationHTML = htmlspecialchars($agregation->getNom());
        $loginAuteurHTML = htmlspecialchars($agregation->getLoginAuteur());
        ?>
        <td><?= $numeroAgregationHTML ?></td>
        <td><?= $nomAgregationHTML ?></td>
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
            <td><a class='lienBouton' href='controleurFrontal.php?controleur=administrateur&action=supprimerRegroupementAgregation&numAgregation=$numeroAgregationURL&numRegroupement=$numeroRegroupementURL'>❌</a></td>
        </tr>
        ";
    }
    ?>
    </tbody>
</table>

<h2>Rajouter un regroupement de note</h2>
<form method='get' action='controleurFrontal.php' class='verticalMargin'>

    <input type='hidden' name='action' value='ajouterRegroupementAgregation'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='numAgregation' value='<?=$numeroAgregationHTML?>'>

    <div class='textfield'>
        <input type='number' id='coefficient_id' name='coefficient' placeholder='' required>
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
