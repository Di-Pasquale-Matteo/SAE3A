<?php

use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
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
        <th>Accès au profil</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($etudiants as $etudiant) {
        $prenom = htmlspecialchars($etudiant->getPrenomEtudiant());
        $nom = htmlspecialchars($etudiant->getNomEtudiant());
        $num = htmlspecialchars($etudiant->getNumEtudiant());
        $email = $etudiant->getEmail();
        if ($email == null || $email == "") {
            $email = "Pas d'email";
        }
        $prenomHTML = htmlspecialchars($prenom);
        $loginEtudiant = $etudiant->getLogin();
        $loginEtudiantURL = rawurlencode($loginEtudiant);
        echo "        <tr>
            <td>$prenomHTML</td>
            <td>$nom</td>
            <td>$num</td>
            <td>$email</td>";
        if ($estEcole && !ControleurEcole::possedeAutorisationAccesCompteEtudiant($loginEtudiant) ){
            $loginEcoleURL = rawurlencode(ConnexionUtilisateur::getLoginUtilisateurConnecte());
            $action = "demanderAccesProfil&loginEcole=$loginEcoleURL";
            $texte = "Demander l'accès";
        }
        else{
            $action = "afficherNotes";
            $texte = "Voir le profil";
        }
        echo "<td><button onclick=\"window.location.href='controleurFrontal.php?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>
       </tr>\n";
    }
    ?>
    </tbody>
</table>