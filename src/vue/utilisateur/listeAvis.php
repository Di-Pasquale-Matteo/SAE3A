<?php

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $avisPoursuitesEtudes */
/** @var bool $typeUtilisateur */
/** @var array $avisPossibles */

$estAdmin = $typeUtilisateur == 'administrateur';
$estEtudiant = $typeUtilisateur == 'etudiant';

if($estAdmin) : ?>
<form method='<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>' action='controleurFrontal.php'>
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
            <tr><td colspan='2'>Pas de poursuites d'étude</td></tr>
        <?php endif;
        $i = 1;
        foreach ($avisPoursuitesEtudes as $item) :
            $poursuiteEtude = htmlspecialchars($item[0]);
            if ($item[2] || $estAdmin){
                $avisActuel = htmlspecialchars($item[1]);
            }
            else{
                $avisActuel = 'Aucun Avis';
            }
        ?>
            <tr>
                <td><?=$poursuiteEtude?></td>
                <td class='w-25'>
                    <?php if ($estAdmin) :?>
                    <select class='form-control' id='choix<?=$i?>' name='choix<?=$i?>'>
                    <?php foreach ($avisPossibles as $avis) :
                        $selected = $avis == $avisActuel ? "selected" : "";
                        $value = "$poursuiteEtude:$avis";?>
                        <option value='<?=$value?>' <?=$selected?>><?=$avis?></option>
                    <?php endforeach; ?>
                    </select>
                    <label for="choix<?=$i?>"></label>
                    <?php else :
                    echo $avisActuel;
                    endif;
                    $i++;?>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

<?php if($estAdmin) : ?>
    <input class='btn btn-primary' type='submit' value='Enregistrer les Avis'>
</form>
<?php endif;?>
<a class='btn btn-primary m-3' href='controleurFrontal.php?controleur=utilisateur&action=genererPdf&loginEtudiant=<?=urlencode($etudiant->getLogin())?>'><h2>Voir les avis de poursuite : Pdf</h2></a>
