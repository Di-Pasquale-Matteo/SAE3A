<?php

use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
/** @var string $controleur */
$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
?>
<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 30%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 35%;}
</style>

<link rel="stylesheet" href="../ressources/css/styleGeneral.css">
<h1 id="titreListe">
    <span>Liste des étudiants</span>
    <input type="checkbox" id="loupeCheckbox">
    <label for="loupeCheckbox">
        <img src="../ressources/images/Loupe_logo.png" alt="Loupe_logo.png" width="50" id="loupe">
    </label>
    <div id="menuRecherche">
        <div id="contenuMenuRecherche">
            <button id="closeButton">X</button> <!-- Bouton pour fermer le menu -->
            <h2>Recherche</h2>
            <form action="controleurFrontal.php" method="GET">
                <input type="text" placeholder="Rechercher un étudiant...">
                <button type="submit">Rechercher</button>
            </form>
        </div>
    </div>
</h1>

<script>
    document.getElementById('closeButton').addEventListener('click', function() {
        document.getElementById('loupeCheckbox').checked = false; // Décocher la checkbox
    });
</script>

<link rel="stylesheet" href="../ressources/css/styleGeneral.css">
<h1 id="titreListe">
    <span>Liste des étudiants</span>
    <input type="checkbox" id="loupeCheckbox">
    <label for="loupeCheckbox">
        <img src="../ressources/images/Loupe_logo.png" alt="Loupe_logo.png" width="50" id="loupe">
    </label>
    <div id="menuRecherche">
        <div id="contenuMenuRecherche">
            <button id="closeButton">X</button> <!-- Bouton pour fermer le menu -->
            <h2>Recherche</h2>
            <form action="controleurFrontal.php" method="GET">
                <input type="text" placeholder="Rechercher un étudiant...">
                <button type="submit">Rechercher</button>
            </form>
        </div>
    </div>
</h1>

<script>
    document.getElementById('closeButton').addEventListener('click', function() {
        document.getElementById('loupeCheckbox').checked = false; // Décocher la checkbox
    });
</script>

<table>
    <thead>
    <tr>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Numéro d'Étudiant</th>
        <th>Mail</th>
        <th>Accès au profil</th>"
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($etudiants as $etudiant) {
        $prenom = htmlspecialchars($etudiant->getPrenomEtudiant());
        $nom = htmlspecialchars($etudiant->getNomEtudiant());
        $num = htmlspecialchars($etudiant->getNumEtudiant());
        $email = $$etudiant->getEmail();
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