<?php
use App\Jicursum\Modele\DataObject\Moyenne;
/** @var Moyenne[] $moyennes */
?>
<table>
    <thead>
        <tr>
            <th>Ressources</th>
            <th class='w-25'>Moyenne</th>
        </tr>
    </thead>
    <tbody>
    <?php if(empty($moyennes)) : ?>
        <tr><td colspan='2'>Pas de notes</td></tr>
    <?php endif;
    foreach ($moyennes as $moyenne) : ?>
        <tr>
            <td><?=htmlspecialchars($moyenne->getNumeroRessource())?> <?=htmlspecialchars($moyenne->getNomRessource())?></td>
            <td class='w-25'><?=$moyenne->getNote()?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
