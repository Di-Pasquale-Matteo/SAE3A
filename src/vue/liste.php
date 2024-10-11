<?php
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
?>
<link rel="stylesheet" href="../ressources/css/styleListe.css">
<h1>Liste des Étudiants</h1>
<table>
    <thead>
    <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Numéro d'Étudiant</th>
        <th>Mail</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($etudiants as $index => $e) {
        $prenom = htmlspecialchars($e->getPrenomEtudiant());
        $nom = htmlspecialchars($e->getNomEtudiant());
        $num = htmlspecialchars($e->getNumEtudiant());
        $mail = htmlspecialchars($e->getMailEtudiant());
        echo "        <tr>
            <td><a href='controleurFrontal.php?action=afficherNotes&etudiantLogin=".rawurlencode($e->getLogin())."'>$prenom</a></td>
            <td>$nom</td>
            <td>$num</td>
            <td>$mail</td>
        </tr>\n";
    }
    ?>
    </tbody>
</table>