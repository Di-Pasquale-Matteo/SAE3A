<?php

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $avisPoursuitesEtudes */
/** @var string[] $avisPossibles */

$avisPossibles = array('Favorable','Très Favorable','Réservé');
?>
<link rel='stylesheet' href='../../ressources/css/styleFormulaires.css'>
<form method='<?php echo (ConfigurationSite::getDebug()? 'get' : 'post') ?>' action='controleurFrontal.php'>

    <input type='hidden' name='action' value='modifierAvisPoursuiteEtudes'>
    <input type='hidden' name='controleur' value='administrateur'>
    <input type='hidden' name='loginEtudiant' value='<?=$etudiant->getLogin()?>'>

    <table>
        <thead>
        <tr>
            <th>Poursuite d'étude</th>
            <th>Avis du conseil</th>
        </tr>
        </thead>
        <tbody>
        <?php
if(empty($avisPoursuitesEtudes[0]))
    echo "    <td colspan='2'>Pas de vœux</td>";
else{
    $i = 1;
    foreach ($avisPoursuitesEtudes as $item){
        $poursuiteEtude = htmlspecialchars($item[0]);
        $avisActuel = htmlspecialchars($item[1]);
        echo "
        <tr>    
            <td>$poursuiteEtude</td>
            <td>
                <select id='choix' name='choix$i'>\n";
        foreach ($avisPossibles as $avis){
            $selected = $avis == $avisActuel ? "selected" : "";
            $value = "$poursuiteEtude:$avis:$selected";
            echo "                    <option value='$value' $selected>$avis</option>\n";
        }
        $i++;
}
echo "
                </select>
            </td>
        </tr>\n";
            }
?>
        </tbody>
    </table>

    <input type='submit' value='Enregistrer les Avis'>
</form>

