<?php

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\DataObject\RegroupementAgregation;

/** @var Agregation $agregation */
/** @var array $regroupements */
/** @var array $regroupementsPossibleAjouter */
?>

<table class='w-75'>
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

<table class='w-75'>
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
    foreach ($regroupements as $regroupement) :
        $numeroRegroupement = $regroupement->getNumero();
        $nomRegroupement = $regroupement->getNom();
        $numeroRegroupementHTML = htmlspecialchars($numeroRegroupement);
        $nomRegroupementHTML = htmlspecialchars($nomRegroupement);
        $numeroRegroupementURL = urlencode($numeroRegroupementHTML);?>
        <tr>
            <td><?=$numeroRegroupementHTML?></td>
            <td><?=$nomRegroupementHTML?></td>
            <td class='text-center'><?=$regroupement->getCoefficient()?></td>
            <td><a class='btn btn-danger' href='controleurFrontal.php?controleur=administrateur&action=supprimerRegroupementAgregation&numAgregation=<?=$numeroAgregationURL?>&numRegroupement=<?=$numeroRegroupementURL?>'>Retirer</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Rajouter un regroupement de note</h2>
<form method='<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>' action='controleurFrontal.php' class='formAjout'>

    <input type='hidden' name='action' value='ajouterRegroupementAgregation'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='numAgregation' value='<?=$numeroAgregationHTML?>'>

    <div class="d-flex flex-row">
        <div class="form-floating me-3">
            <input class="form-control text-center" type='number' id='coefficient_id' name='coefficient' placeholder='' value='1' min="0" required>
            <label for='coefficient_id'>Coefficient</label>
        </div>

        <div class="form-floating d-flex flex-row ms-3">
            <select class="form-select" id="floatingSelect" name="numRegroupement">
                <option value="">Choisissez un regroupement de notes</option>
                <?php
                //soit $regroupementsPossibleAjouter un tableau contenant des couples 'numeroRegroupement' et 'nomRessource'
                foreach ($regroupementsPossibleAjouter as $numeroRegroupement) :
                $numeroRegroupementHTML = htmlspecialchars($numeroRegroupement["numeroRegroupement"]);
                $nomRegroupementHTML = htmlspecialchars($numeroRegroupement["numeroRegroupement"] . " " . $numeroRegroupement["nomRessource"]); ?>
                <option value='<?=$numeroRegroupementHTML?>'><?=$nomRegroupementHTML?></option>
                <?php endforeach; ?>
            </select>
            <label for='floatingSelect'>Regroupement : </label>
        </div>

    </div>

    <div>
        <input class="btn btn-primary" type='submit' value='Rajouter le regroupement de notes à cette agrégation'>
    </div>
</form>
