<?php

use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $avisPoursuitesEtudes */
/** @var string[] $avisPossibles */
/** @var bool $estAdmin */

$avisPossibles = array('Favorable','Très Favorable','Réservé');
if($estAdmin) : ?>
<form method='get' action='controleurFrontal.php'>
    <input type='hidden' name='action' value='modifierAvisPoursuiteEtudes'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='loginEtudiant' value='<?=$etudiant->getLogin()?>'>

    <?php endif;?>
    <table>
        <thead>
        <tr>
            <th>Poursuite d'étude</th>
            <th class='w-25'>Avis du conseil</th>
        </tr>
        </thead>
        <tbody>
        <?php if(empty($avisPoursuitesEtudes)) :?>
            <tr><td colspan='2'>Pas de vœux</td></tr>
        <?php endif;
        $i = 1;
        foreach ($avisPoursuitesEtudes as $item){
        $poursuiteEtude = htmlspecialchars($item[0]);
        $avisActuel = htmlspecialchars($item[1]);?>
        <tr>
            <td><?=$poursuiteEtude?></td>
            <td class='w-25'>
                <?php if ($estAdmin){
                    echo "<select class='form-control' id='choix' name='choix$i'>\n";
                    foreach ($avisPossibles as $avis){
                        $selected = $avis == $avisActuel ? "selected" : "";
                        $value = "$poursuiteEtude:$avis:$selected";
                        echo "                    <option value='$value' $selected>$avis</option>\n";
                    }
                    $i++;
                    echo "</select>";
                } else
                    echo $avisActuel;
        } ?>
            </td>
        </tr>
        </tbody>
    </table>
    <?php if($estAdmin) : ?>
    <input class='btn btn-primary' type='submit' value='Enregistrer les Avis'>
</form>
<?php endif; ?>
