<?php

/** @var string[] $regroupementPoursuiteSelectionne*/
/** @var string[] $regroupements */
/** @var string[] $avis */
/** @var string $poursuiteEtude */

$poursuiteEtudeURL = rawurlencode($poursuiteEtude);
?>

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
<script src="../ressources/js/scriptParametre.js" defer></script>

<form method='get' action="controleurFrontal.php">
    <div>
        <label for="numeroRegroupement">Regroupement : </label>
        <select class="form-control" id="numeroRegroupement" name="numeroRegroupement" required>
            <?php foreach ($regroupements as $regroupement): ?>
                <option value="<?= $regroupement[0] ?>"
                    <?= $regroupement[0] == $regroupementPoursuiteSelectionne[0] ? ' selected' : '' ?>>
                    <?= htmlspecialchars($regroupement[0]) ?>
                </option>
            <?php endforeach; ?>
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
                    <input class='form-control' type="number" name="valeurMin1" max="20" min="0" step="0.01" required>
                </td>
            </tr>
        </tbody>
    </table>

    <div>
        <label>Avis si la note de l'étudiant ne dépasse aucun seuil : </label>
        <select class='form-control' name="labelAvisFin">
            <?php foreach ($avis as $unAvis): ?>
                <option value="<?=$unAvis?>">
                    <?=htmlspecialchars($unAvis)?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="divButton">
        <button type="button" id="ajouterDivBtn">Ajouter un paramètre</button>
        <button type="button" id="retirerDivBtn">Retirer un paramètre</button>
    </div>

    <input type="hidden" name="controleur" value="administrateur">
    <input type="hidden" name="action" value="stockerParametresAvis">
    <input type="hidden" name="poursuiteEtude" value='<?=$poursuiteEtude?>'>

    <input class="btn btn-primary" type="submit" value="Enregistrer les paramètres">
</form>
