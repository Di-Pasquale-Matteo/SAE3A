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
        <th class='w-25'>Note</th>
    </tr>
    </thead>
    <tbody>
    <?php if(empty($aggregations)) : ?>
        <tr><td colspan='2'>Pas d'Aggregations</td></tr>
    <?php endif;
    foreach ($aggregations as $aggregation) :
        $numAggregation = $aggregation->getNumero();
        $note = AgRepo::recupererNoteAggregation($numAggregation,$etudiant->getLogin());
        if ($note < 0)
            $note = "pas de résultat";
        ?>
        <tr>
            <td><?=$numAggregation?> <?=$aggregation->getNom()?></td>
            <td class='w-25'><?=$note?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>