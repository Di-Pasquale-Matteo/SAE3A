<?php

use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Etudiant;

/** @var Etudiant[] $etudiants */
$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>
<!--suppress HtmlUnknownTarget -->
<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 30%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 35%;}
</style>
<link rel="stylesheet" href="../ressources/css/styleGeneral.css">

    <!-- Bouton de recherche -->
    <div class="search-container position-sticky d-flex justify-content-end">
        <button class="search-btn btn btn-dark h2">🔍Rechercher</button>
    </div>
    <!-- Overlay de recherche -->
    <div class="overlay justify-content-center align-items-center w-100 h-100 position-fixed" id="search-overlay">
        <form class="search-box" action="controleurFrontal.php?action=afficherListeRecherche" method="GET">
            <input type="hidden" name="action" value="afficherListeRecherche">
            <div class="d-flex align-items-center">
                <label for="search-input" >🔍</label>
                <input class="form-control fw-bold ms-2" id="search-input" type="text" name="recherche" placeholder="Rechercher..." required>
            </div>
            <button type="submit" class="btn btn-primary fw-bold">Rechercher</button>
        </form>
    </div>

    <h1 id="titreListe">Liste des étudiants</h1>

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
            echo "<td><button class='btn btn-secondary' onclick=\"window.location.href='controleurFrontal.php?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
        }
        else{
            $action = "afficherNotes";
            $texte = "Voir le profil";
            echo "<td><button class='btn btn-primary' onclick=\"window.location.href='controleurFrontal.php?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
        }
        echo "</tr>\n";
    }
    ?>
    </tbody>
</table>
<?php else: ?>
    <p>Aucun étudiant trouvé.</p>
<?php endif; ?>
<script src="../ressources/js/script.js"></script>
<script>
    chargerBarreDeRecherche();
</script>
