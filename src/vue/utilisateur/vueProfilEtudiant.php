<?php
use App\Jicursum\Modele\DataObject\Etudiant;
use App\JiCursum\Modele\Repository\EtudiantRepository;
use App\JiCursum\Modele\DataObject\Moyenne;

/** @var Etudiant[] $etudiant */
?>
<link rel="stylesheet" href="../ressources/css/styleListe.css">
<h1>Moyennes de chaque ressource par semestre  </h1>
<table>
    <thead>
    <tr>
        <th>Ressources </th>
        <th>Moyenne </th>
    </tr>
    </thead>
    <tbody>
    <?php
    $moyennes = EtudiantRepository::recupererMoyennes($etudiant);
        if ($moyennes != NULL) {
            foreach ($moyennes as $moyenne) {
                echo "<tr> <td>" . $moyenne->getNumeroRessource() . " " . $moyenne->getNomRessource() . "</td>";
                echo "<td>" . $moyenne->getNote() . "</td>";
                echo "</tr>\n";
            }
        }
    ?>
    </tbody>
</table>