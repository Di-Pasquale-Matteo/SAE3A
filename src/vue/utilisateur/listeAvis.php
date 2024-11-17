<?php

use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $avisPoursuitesEtudes */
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
    if(empty($avisPoursuitesEtudes[0])) {
        echo "    <td colspan='2'>Pas d'avis</td>";
    }
    else
        foreach ($avisPoursuitesEtudes as $item){
            $poursuiteEtude = htmlspecialchars($item[0]);
            $avis = $item[2]? htmlspecialchars($item[1]) : "pas d'avis";
            echo "
        <tr>
            <td>$poursuiteEtude</td>
            <td>$avis</td>
        </tr>\n";
        }
    ?>
    </tbody>
</table>


