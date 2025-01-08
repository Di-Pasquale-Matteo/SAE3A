<?php
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\Agregation;
use App\Jicursum\Modele\Repository\AgregationRepository as AgRepo;

/** @var Etudiant $etudiant */
/** @var Agregation[] $agregations */
/** @var array $notesAgregations */
?>
<table>
    <thead>
    <tr>
        <th>Agregation</th>
        <th>Note</th>
    </tr>
    </thead>
    <tbody>
    <?php if(empty($agregations)) : ?>
    <tr>
        <td colspan='2'>Pas d'Agregations</td>
    </tr>
    <?php endif;
    foreach ($agregations as $agregation) :
        $numAgregation = $agregation->getNumero();
        $note = $notesAgregations[$numAgregation];
        if ($note < 0)
            $note = "pas de résultat";?>
        <tr>
            <td><?=$numAgregation?> <?=$agregation->getNom()?></td>
            <td><?=$note?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
