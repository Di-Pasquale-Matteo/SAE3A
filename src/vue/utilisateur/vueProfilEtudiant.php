<?php
use App\Jicursum\Modele\DataObject\Etudiant;
use App\JiCursum\Modele\Repository\EtudiantRepository;

/** @var Etudiant[] $etudiant */
?>
<link rel="stylesheet" href="../ressources/css/styleListe.css">
<h1>Moyennes de chaque UE par semestre  </h1>
<table>
    <thead>
    <tr>
        <th>UE</th>
        <th>Semestre 1</th>
        <th>Semestre 2</th>
        <th>Semestre 3</th>
        <th>Semestre 4</th>
        <th>Semestre 5</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $moyennes = EtudiantRepository::recupererMoyennes($etudiant);
    $index = 0;
    $somme1 = 0;
    $somme2 = 0;
    $somme3 = 0;
    $somme4 = 0;
    $somme5 = 0;
    for($i = 0; $i < 6; $i++) {
        echo "<tr>
            <td>UE" . $i+1 . "</td>";
        echo "<td>" . $moyennes[5*$i]->getNote() . "</td>";
        $somme1 += $moyennes[5*$i]->getNote();
        echo "<td>" . $moyennes[5*$i+1]->getNote() . "</td>";
        $somme2 += $moyennes[5*$i+1]->getNote();
        echo "<td>" . $moyennes[5*$i+2]->getNote() . "</td>";
        $somme3 += $moyennes[5*$i+2]->getNote();
        echo "<td>" . $moyennes[5*$i+3]->getNote() . "</td>";
        $somme4 += $moyennes[5*$i+3]->getNote();
        echo "<td>" . $moyennes[5*$i+4]->getNote() . "</td>";
        $somme5 += $moyennes[5*$i+4]->getNote();

        echo "</tr>\n";
    }
    ?>
    </tbody>
</table>