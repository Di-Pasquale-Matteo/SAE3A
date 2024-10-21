<?php

use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
?>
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
            <td><a href='controleurFrontal.php?action=afficherNotes&login=" . rawurlencode($e->getLogin()) . "'>$prenom</a></td>
            <td>$nom</td>
            <td>$num</td>
            <td>$mail</td>
        </tr>\n";
    }
    ?>
    </tbody>
</table>