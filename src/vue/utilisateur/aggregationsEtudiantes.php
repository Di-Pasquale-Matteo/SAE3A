<?php
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Aggregation;
use App\Jicursum\Modele\Repository\AggregationRepository as AgRepo;

/** @var Etudiant $etudiant */
/** @var Aggregation[] $aggregations */
?>
<table>
    <thead>
    <tr>
        <th>Aggregation</th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>
    <?php

    if(empty($aggregations))
        echo "    <td colspan='2'>Pas d'Aggregations</td>";
    foreach ($aggregations as $aggregation) {
        $numAggregation = $aggregation->getNumero();
        $note = AgRepo::recupererNoteAggregation($numAggregation,$etudiant->getLogin());
        if ($note < 0){
            $note = "pas de résultat";
        }
        echo"<tr>
        <td>$numAggregation {$aggregation->getNom()}</td>
        <td>$note</td>
    </tr>\n";
    }
    ?>
    </tbody>
</table>