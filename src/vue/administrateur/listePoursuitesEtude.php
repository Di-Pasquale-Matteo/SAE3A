<?php

/** @var string[] $poursuitesEtude*/

if (!empty($poursuitesEtude)): ?>
<table>
    <tbody>
    <?php
    foreach ($poursuitesEtude as $unePoursuiteEtude) {
        $unePoursuiteEtudeHTML = htmlspecialchars($unePoursuiteEtude[0]);
        $unePoursuiteEtudeURL = rawurlencode($unePoursuiteEtude[0]);

        echo "<tr>
            
            <td><a href='controleurFrontal.php?controleur=administrateur&action=afficherFormulaireParametresAvis&poursuiteEtude=$unePoursuiteEtudeURL'>
            $unePoursuiteEtudeHTML</a>
            </td>
            
            </tr>";
    }
    ?>
    </tbody>
</table>
<?php else: ?>
    <p>Il n'y a aucune poursuite.</p>
<?php endif; ?>