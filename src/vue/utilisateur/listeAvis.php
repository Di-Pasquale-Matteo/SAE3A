<?php

use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $poursuitesEtude */
/** @var string[] $avis */
?>
<table>
    <thead>
    <tr>
        <th>Poursuite d'étude</th>
        <th>Avis du conseil</th>
    </tr>
    </thead>
    <tbody>
    <?php
    for ($i = 0; $i < count($poursuitesEtude); $i++) {
        $poursuiteHTML = htmlspecialchars($poursuitesEtude[$i]);
        $avisHTML = htmlspecialchars($avis[$i]);
        echo"<tr>
    <td>$poursuiteHTML</td>
    <td>$avisHTML</td>
    </tr>\n";
    }
    ?>
    </tbody>
</table>


