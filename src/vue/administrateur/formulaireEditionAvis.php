<?php

use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var string[] $poursuitesEtude */
/** @var string[] $choixPossibles */

$choixPossibles = array('Favorable','Défavorable','Mhh ouais','Azi prends');
$choixActuel = $choixPossibles[array_rand($choixPossibles)];
?>
<link rel='stylesheet' href='../../ressources/css/styleFormulaires.css'>
<form method='get' action='controleurFrontal.php'>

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
if(empty($poursuitesEtude[0]))
    echo "    <td colspan='2'>Pas de vœux</td>";
else{
    $i = 1;
    foreach ($poursuitesEtude as $item){
        $poursuiteEtude = htmlspecialchars($item[0]);
        $avis = htmlspecialchars($item[1]);
        echo "
        <tr>
            <td>$poursuiteEtude</td>
            <td>
                <select id='choix' name='choix$i'>";
        foreach ($choixPossibles as $choix){
            $selected = $choix == $choixActuel ? "selected" : "";
            $modifie = !($selected == "selected");
            $value = "$poursuiteEtude:$choix:$modifie";
            echo "<option value='$value' $selected>$choix</option>";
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

