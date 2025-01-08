<?php

/** @var string[] $poursuitesEtude*/

if (!empty($poursuitesEtude)): ?>
<h2>Paramétrer les avis automatiques des poursuites d'Études</h2>
<table>
    <tbody>
    <tr>
        <th>Poursuite d'Étude</th>
        <th></th>
    </tr>
    <?php
    foreach ($poursuitesEtude as $poursuite) {
        $poursuiteHTML = htmlspecialchars($poursuite[0]);
        $poursuiteURL = rawurlencode($poursuite[0]); ?>
        <tr>
            <td><?=$poursuiteHTML?></td>
            <td><a class='btn btn-primary' href='controleurFrontal.php?controleur=administrateur&action=afficherFormulaireParametresAvis&poursuiteEtude=<?=$poursuiteURL?>'>Paramétrer</a></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
<?php else: ?>
    <p>Il n'y a aucune poursuite d'études.</p>
<?php endif; ?>