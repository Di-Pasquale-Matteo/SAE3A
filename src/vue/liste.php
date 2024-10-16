<?php

use App\Jicursum\Lib\ConnexionUtilisateur;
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
    $controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
    foreach ($etudiants as $etudiant) {
        $prenom = htmlspecialchars($etudiant->getPrenomEtudiant());
        $nom = htmlspecialchars($etudiant->getNomEtudiant());
        $num = htmlspecialchars($etudiant->getNumEtudiant());
        $mail = htmlspecialchars($etudiant->getMailEtudiant());
        $prenomHTML = htmlspecialchars($prenom);
        $loginURL = rawurlencode($etudiant->getLogin());
        echo "        <tr>
            <td><a href='controleurFrontal.php?controleur=$controleur&action=afficherNotes&login=$loginURL'>$prenomHTML</a></td>
            <td>$nom</td>
            <td>$num</td>
            <td>$mail</td>
        </tr>\n";
    }
    ?>
    </tbody>
</table>