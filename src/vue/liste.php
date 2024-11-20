<?php

use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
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
            <img src="../ressources/images/Close_icon.png" alt="Close_icon.png" width="40" id="closeImg"> <!-- Bouton pour fermer le menu -->
            <h3>Recherche</h3>
            <form action="controleurFrontal.php" method="GET">
                <div class='textfield'>
                    <input type='text' id='recherche' name='recherche' placeholder='' required>
                    <label for='recherche'>Rechercher un étudiant</label>
                </div>
                <input type="hidden" name="action" value="afficherListe">
                <button type="submit" id="boutonRecherche">Rechercher</button>
            </form>
        </div>
    </div>
</h1>

<script>
    document.getElementById('closeImg').addEventListener('click', function() {
        document.getElementById('loupeCheckbox').checked = false; // Décocher la checkbox
    });
</script>

<?php if (!empty($etudiants)): ?>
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
    foreach ($etudiants as $tableauEtudiant) {
        // note pour la Xieme agregation  = $tableauEtudiant[1][x][0]
        // nbDeNotes manquantes pour la Xieme agregation = $tableauEtudiant[1][0][1];
        /** @var Etudiant $etudiant */
        $etudiant = $tableauEtudiant[0];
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
<?php else: ?>
    <p>Aucun étudiant trouvé.</p>
<?php endif; ?>