<?php
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\Repository\AgregationRepository as AgRepo;

/** @var Etudiant $etudiant */
/** @var Agregation[] $agregations */
?>
<table>
    <thead>
    <tr>
        <th>Agregation</th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if(empty($agregations))
        echo "    <td colspan='2'>Pas d'Agregations</td>";
    foreach ($agregations as $agregation) {
        $numAgregation = $agregation->getNumero();
        $note = AgRepo::recupererNoteAgregation($numAgregation,$etudiant->getLogin());
        if ($note < 0){
            $note = "pas de résultat";
        }
        echo"<tr>
        <td>$numAgregation {$agregation->getNom()}</td>
        <td>$note</td>
    </tr>\n";
    }
    ?>
    </tbody>
</table>
