<?php
use App\JiCursum\Modele\Repository\EtudiantRepository;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
?>

<table>
    <thead>
    <tr>
        <th>Ressources</th>
        <th>Moyenne</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $moyennes = EtudiantRepository::recupererMoyennes($etudiant);
    if(empty($moyennes))
        echo "<td colspan='2'>Pas de notes</td>";
    foreach ($moyennes as $moyenne) {
        echo "<tr> <td>" . $moyenne->getNumeroRessource() . " " . $moyenne->getNomRessource() . "</td>";
        echo "<td>" . $moyenne->getNote() . "</td>";
        echo "</tr>\n";
    }

    ?>
    </tbody>
</table>