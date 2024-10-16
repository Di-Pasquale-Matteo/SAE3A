<?php

use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
?>
<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 30%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 35%;}
</style>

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
        $email = $e->getEmail();
        if ($email == null || $email == "") {
            $email = "Pas d'email";
        }
        echo "        <tr>
            <td><a href='controleurFrontal.php?action=afficherNotes&login=".rawurlencode($e->getLogin())."'>$prenom</a></td>
            <td>$nom</td>
            <td>$num</td>
            <td>$email</td>
        </tr>\n";
    }
    ?>
    </tbody>
</table>