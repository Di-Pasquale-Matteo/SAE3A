<?php
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Controleur\ControleurEcole;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\AgregationEtudiant;
use App\Jicursum\Modele\DataObject\Etudiant;
use App\Jicursum\Modele\DataObject\NoteAgregationsEtudiant;

/** @var NoteAgregationsEtudiant[] $etudiants
 *  @var int $numeroPage
 *  @var boolean $pagePrecedente
 *  @var boolean $pageSuivante */
$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
$urlAbsolu = ConfigurationSite::getURLAbsolue()
?>
<!--suppress HtmlUnknownTarget -->
<!-- Bouton de recherche -->
<div class="search-container position-sticky d-flex justify-content-end">
    <button class="search-btn btn btn-dark h2">🔍Rechercher</button>
</div>
<!-- Overlay de recherche -->
<div class="overlay justify-content-center align-items-center w-100 h-100 position-fixed" id="search-overlay">
    <form class="search-box" action="controleurFrontal.php?action=afficherListe" method="GET">
        <input type="hidden" name="action" value="afficherListe">
        <div class="d-flex align-items-center">
            <label for="search-input" >🔍</label>
            <input class="form-control fw-bold ms-2" id="search-input" type="text" name="recherche" placeholder="Rechercher..." required>
        </div>
        <button type="submit" class="btn btn-primary fw-bold">Rechercher</button>
    </form>
</div>

    <h1 id="titreListe" >Liste des étudiants</h1>

<?php if (!empty($etudiants)): ?>
<div class='w-75'>
    <table class='w-100'>
        <thead>
        <tr>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Numéro d'Étudiant</th>
            <th>Mail</th>
            <th>Parcours</th>
            <th>Accès au profil</th>
            <?php
            foreach (current(array_values($etudiants))->getTabAgregationEtudiant() as $tabAgregEtudiant) {
                echo "<th>".$tabAgregEtudiant->getNomAgregation()."</th>";
            } ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($etudiants as $donnesEtudiant) :
            /** @var Etudiant $etudiant */
            $etudiant = $donnesEtudiant->getEtudiant();
            $prenomHTML = htmlspecialchars($etudiant->getPrenomEtudiant());
            $nomHTML = htmlspecialchars($etudiant->getNomEtudiant());
            $numHTML = htmlspecialchars($etudiant->getNumEtudiant());
            $emailHTML = htmlspecialchars($etudiant->getEmail() ?? "Pas d'email");
            $parcours = htmlspecialchars($etudiant->getParcoursEtudiant());
            $loginEtudiant = $etudiant->getLogin();
            $loginEtudiantURL = rawurlencode($loginEtudiant);?>
            <tr>
                <td><?=$prenomHTML?></td>
                <td><?=$nomHTML?></td>
                <td><?=$numHTML?></td>
                <td><?=$emailHTML?></td>
                <td><?=$parcours?></td>
                <?php
                if ($estEcole && !ControleurEcole::possedeAutorisationAccesCompteEtudiant($loginEtudiant)){
                    $loginEcoleURL = rawurlencode(ConnexionUtilisateur::getLoginUtilisateurConnecte());
                    $action = "demanderAccesProfil&loginEcole=$loginEcoleURL";
                    $texte = "Demander l'accès";
                    echo "<td><button class='btn btn-secondary' onclick=\"window.location.href='{$urlAbsolu}?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
                }
                else{
                    $action = "afficherNotes";
                    $texte = "Voir le profil";
                    echo "<td><button class='btn btn-primary' onclick=\"window.location.href='{$urlAbsolu}?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
                }
                ?>
                <?php
                foreach ($donnesEtudiant->getTabAgregationEtudiant() as $tabAgregEtudiant) :
                    $estComplete = $tabAgregEtudiant->estComplet() && !$tabAgregEtudiant->estVide();
                    $nomClasse = 'colonne-agreg-<?=$tabAgregEtudiant->getNumeroAgregation()?>';
                    $etatTooltip = $tabAgregEtudiant->estVide() ? "Vide" : "Incomplete" ?>
                    <?php if ($estComplete) : ?>
                    <td class="<?=$nomClasse?>">
                        <?=$tabAgregEtudiant->getNote()?>
                    </td>
                <?php else :?>
                    <td class="agreg-incomplete <?=$nomClasse?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip<?=$etatTooltip?>"
                        data-bs-title="
                    <?php if($tabAgregEtudiant->estVide()) : ?>
                    Cette agrégation est vide.
                    <?php else : ?>
                    Il manque <?=$tabAgregEtudiant->getNbRessourcesManquante()?> ressource(s) notée(s) pour cet étudiant
                    <?php endif;?>">
                        <?=$tabAgregEtudiant->getNote()?>
                    </td>
                <?php endif;?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php
    $precedentDisabled = $pagePrecedente ? "" : "disabled";
    $suivantDisabled = $pageSuivante ? "" : "disabled";
    ?>
    <div class='d-flex justify-content-between w-100'>
        <button <?=$precedentDisabled?> class="btn btn-primary" onclick="window.location.href='<?=$urlAbsolu?>?controleur=<?=$controleur?>&action=afficherListe<?php echo isset($recherche) ? "&recherche=".rawurlencode($recherche) : "";?>&numeroPage=<?=$numeroPage-1?>';">PAGE PRECEDENTE</button>
        <button <?=$suivantDisabled?> class="btn btn-primary" onclick="window.location.href='<?=$urlAbsolu?>?controleur=<?=$controleur?>&action=afficherListe<?php echo isset($recherche) ? "&recherche=".rawurlencode($recherche) : "";?>&numeroPage=<?=$numeroPage+1?>';">PAGE SUIVANTE</button>
    </div>
</div>
<?php else: ?>
    <p>Aucun étudiant trouvé.</p>
<?php endif; ?>
<script>
    chargerBarreDeRecherche();
</script>
