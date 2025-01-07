<?php

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Agregation;

/** @var string[] $agregationPoursuiteSelectionne*/
/** @var Agregation[] $agregations */
/** @var string[] $avis */
/** @var string $poursuiteEtude */

$poursuiteEtudeURL = rawurlencode($poursuiteEtude);
$poursuiteEtudeHTML = htmlspecialchars($poursuiteEtude);
?>
<!--suppress HtmlUnknownTarget -->
<script>
    // Génère les options du select pour "avis" en JavaScript (incluses depuis PHP)
    const avisOptionsHtml = `
            <?php foreach ($avis as $unAvis): ?>
            <option value="<?= $unAvis ?>">
                <?= htmlspecialchars($unAvis) ?>
            </option>
            <?php endforeach; ?>
        `;
</script>
<script src="../ressources/js/modules/scriptParametre.js" defer>
    import {initDynamicFields} from "../../../ressources/js/scriptParametre";
    initDynamicFields()</script>
<h3 class="text-center">Paramétrage de l'avis automatique de <br><em><?=$poursuiteEtudeHTML?></em></h3>
<form method='<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>' action="controleurFrontal.php">
    <div>
        <label for="numeroAgregation">Agrégation : </label>
        <select class="form-control" id="numeroAgregation" name="numeroAgregation" required>
            <option value="" disabled selected>Veuillez sélectionner une agrégation</option>
            <?php foreach ($agregations as $agregation) { ?>
                <option value="<?=$agregation->getNumero()?>" <?=$agregation->getNumero() == $agregationPoursuiteSelectionne[0] ? ' selected' : '' ?>>
                    <?=htmlspecialchars($agregation->getNumero())?> <?=htmlspecialchars($agregation->getNom())?>
                </option>
            <?php } ?>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>Avis</th>
                <th>Valeur minimum</th>
            </tr>
        </thead>

        <tbody id="conteneurDivs">
            <tr>
                <td>
                    <select class='form-control' name="labelAvis1">
                        <?php foreach ($avis as $unAvis): ?>
                            <option value="<?=$unAvis?>">
                                <?=htmlspecialchars($unAvis)?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <input class='form-control' type="number" name="valeurMin1" max="20" min="0.01" step="0.01" required>
                </td>
            </tr>
        </tbody>
    </table>

    <div>
        <label for='labelAvisFin'>Avis si la note de l'étudiant ne dépasse aucun seuil : </label>
        <select class='form-control' name="labelAvisFin" id="labelAvisFin">
            <?php foreach ($avis as $unAvis): ?>
                <option value="<?=$unAvis?>">
                    <?=htmlspecialchars($unAvis)?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="divButton">
        <button class='btn btn-danger m-3' type="button" id="ajouterDivBtn">Ajouter un paramètre</button>
        <button class='btn btn-danger m-3' type="button" id="retirerDivBtn">Retirer un paramètre</button>
    </div>

    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="stockerParametresAvis">
    <input type="hidden" name="poursuiteEtude" value='<?=$poursuiteEtude?>'>

    <input class="btn btn-primary" type="submit" value="Enregistrer les paramètres">
</form>
