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
 *  @var boolean $pageSuivante
 *  @var bool[] $colonneAffiche
 *  @var string[] $colonnesPoursuites
 *  @var array[] $avisEtudiants*/
$estEcole = ConnexionUtilisateur::getTypeUtilisateurConnecte()=='ecole';
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
$urlAbsolu = ConfigurationSite::getURLAbsolue()
?>
<!--suppress HtmlUnknownTarget -->
<script type="module" src='../ressources/js/listeEtudiants.js'></script>
<!-- Bouton de recherche -->
<div class="search-container position-sticky d-flex justify-content-end">
    <?php
    $checkedEcole = isset($_REQUEST['filtreAccessible']) && $_REQUEST['filtreAccessible'] === 'true' ? 'checked' : "";
    $checkedParcours = isset($_REQUEST['filtreParcours']) && $_REQUEST['filtreParcours'] === 'true' ? 'checked' : "";
    if ($estEcole) :?>
        <label class="d-flex align-items-center me-3">
            <input class="me-1" type='checkbox' id='filtreAccessible' value='true' <?=$checkedEcole?>>Étudiants accessibles uniquement
        </label>
    <?php endif; ?>
    <label class="d-flex align-items-center me-3">
        <input class="me-1" type='checkbox' id='filtreParcours' value='true' <?=$checkedParcours?>>Étudiants avec un parcours uniquement
    </label>
    <button class="search-btn btn btn-dark h2">🔍Rechercher</button>

</div>
<!-- Overlay de recherche -->
<div class="overlay justify-content-center align-items-center w-100 h-100 position-fixed" id="search-overlay">
    <form class="search-box" action="controleurFrontal.php?action=afficherListe" method="<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>">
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
    <div class='m-auto'>
        <div class="d-flex flex-wrap gap-2 justify-content-evenly" id="column-selector">
            <?php
            $colonnesMap = [
                "Prénom" => 'colonne-prenom',
                "Nom" => 'colonne-nom',
                "Numéro Étudiant" => 'colonne-num-etudiant',
                "Mail" => 'colonne-mail',
                "Parcours" => 'colonne-parcours',
                "Accès au profil" => 'colonne-profil',
            ];
            foreach ($colonnesMap as $label => $col): ?>
                <label class="d-flex align-items-center">
                    <input type="checkbox" data-column="<?=$col?>" <?= $colonneAffiche[$col] ? "checked" : "" ?> class=""> <?=$label?>
                </label>
            <?php endforeach;
            foreach (current(array_values($etudiants))->getTabAgregationEtudiant() as $tabAgregEtudiant) : ?>
                <label>
                    <input type="checkbox" data-column="colonne-agreg-<?=$tabAgregEtudiant->getNumeroAgregation()?>" <?php if ($colonneAffiche["colonne-agreg-".$tabAgregEtudiant->getNumeroAgregation()]) echo "checked"; ?>> <?=$tabAgregEtudiant->getNomAgregation()?>
                </label>
            <?php endforeach;
            foreach ($colonnesPoursuites as $nomPoursuite) : ?>
            <label>
                <input type="checkbox" data-column="colonne-poursuite-<?=str_replace(' ', '-', $nomPoursuite)?>" <?php if ($colonneAffiche["colonne-poursuite-".str_replace(' ', '-', $nomPoursuite)]) echo "checked"; ?>> <?=$nomPoursuite?>
            </label>
            <?php endforeach; ?>
        </div>

        <div class="table-container resizable-table">
            <table id="tableau-etudiants" class='w-100'>
                <thead>
                <tr>
                    <?php foreach ($colonnesMap as $label => $col): ?>
                        <th class="text-nowrap <?= $col ?>">
                            <?= htmlspecialchars($label) ?>
                            <?php if ($col !== 'colonne-profil') : ?>
                                <button class="btn" onclick="updateQueryParams({filtreTri: '<?=$label?>',TriCroissant:0, filtrerAgregation: null, filtrerAvis: null});">V</button>
                                <button class="btn" onclick="updateQueryParams({filtreTri: '<?=$label?>',TriCroissant:1, filtrerAgregation: null, filtrerAvis: null});">Ʌ</button>
                            <?php endif; ?>
                        </th>
                    <?php endforeach;
                    //Colonnes des agrégations
                    foreach (current(array_values($etudiants))->getTabAgregationEtudiant() as $tabAgregEtudiant): ?>
                        <th class="text-nowrap colonne-agreg-<?= $tabAgregEtudiant->getNumeroAgregation() ?>">
                            <?=htmlentities($tabAgregEtudiant->getNomAgregation())?>
                            <button class="btn" onclick="updateQueryParams({filtrerAgregation: '<?=$tabAgregEtudiant->getNumeroAgregation()?>',TriCroissant: 0, filtreTri: null, filtrerAvis: null});">V</button>
                            <button class="btn" onclick="updateQueryParams({filtrerAgregation: '<?=$tabAgregEtudiant->getNumeroAgregation()?>',TriCroissant: 1, filtreTri: null, filtrerAvis: null});">Ʌ</button>
                        </th>
                    <?php endforeach;
                    //Colonnes des poursuites
                    foreach ($colonnesPoursuites as $nomPoursuite): ?>
                        <th class="text-nowrap colonne-poursuite-<?=str_replace(' ', '-', $nomPoursuite)?>">
                            <?=htmlspecialchars($nomPoursuite)?>
                            <button class="btn" onclick="updateQueryParams({filtrerAvis: '<?=$nomPoursuite?>',TriCroissant: 0, filtreTri: null, filtrerAgregation: null});">V</button>
                            <button class="btn" onclick="updateQueryParams({filtrerAvis: '<?=$nomPoursuite?>',TriCroissant: 1, filtreTri: null, filtrerAgregation: null});">Ʌ</button>
                        </th>
                    <?php endforeach;?>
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
                    $loginEtudiantURL = rawurlencode($loginEtudiant);
                    $aAcces = !$estEcole || ControleurEcole::possedeAutorisationAccesCompteEtudiant($loginEtudiant);?>
                    <tr>
                        <td class="colonne-prenom"><?=$prenomHTML?></td>
                        <td class="colonne-nom"><?=$nomHTML?></td>
                        <td class="colonne-num-etudiant"><?=$numHTML?></td>
                        <td class="colonne-mail"><?=$emailHTML?></td>
                        <?php if($aAcces) : ?>
                            <td class="colonne-parcours">
                                <?=$parcours?>
                            </td>
                        <?php else : ?>
                            <td class="colonne-parcours indisponible">
                                Indisponible
                            </td>
                        <?php endif; ?>

                        <?php
                        if (!$aAcces){
                            $loginEcoleURL = rawurlencode(ConnexionUtilisateur::getLoginUtilisateurConnecte());
                            $action = "demanderAccesProfil&loginEcole=$loginEcoleURL";
                            $texte = "Demander l'accès";
                            echo "<td class='colonne-profil'><button class='btn btn-secondary' onclick=\"window.location.href='{$urlAbsolu}?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
                        }
                        else{
                            $action = "afficherNotes";
                            $texte = "Voir le profil";
                            echo "<td class='colonne-profil'><button class='btn btn-primary' onclick=\"window.location.href='{$urlAbsolu}?controleur=$controleur&action=$action&loginEtudiant=$loginEtudiantURL';\">$texte</button></td>";
                        }
                        ?>
                            <?php
                            foreach ($donnesEtudiant->getTabAgregationEtudiant() as $tabAgregEtudiant) :
                                $estComplete = $tabAgregEtudiant->estComplet() && !$tabAgregEtudiant->estVide();
                                $etatTooltip = $tabAgregEtudiant->estVide() ? "Vide" : "Incomplete";
                                $nomClasse = "colonne-agreg-".$tabAgregEtudiant->getNumeroAgregation();?>
                                <?php if ($aAcces) : ?>
                                    <?php if ($estComplete) : ?>
                                    <td class="<?=$nomClasse?>">
                                        <?=$tabAgregEtudiant->getNote()?>
                                    </td>
                                    <?php else :?>
                                        <td class="indisponible <?=$nomClasse?>" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip<?=$etatTooltip?>"
                                        data-bs-title="
                                        <?php if($tabAgregEtudiant->estVide()) : ?>
                                            Cette agrégation est vide.
                                        <?php else : ?>
                                            Il manque <?=$tabAgregEtudiant->getNbRessourcesManquante()?> ressource(s) notée(s) pour cet étudiant
                                        <?php endif;?>">
                                    <?=$tabAgregEtudiant->getNote()?>
                                    </td>
                                    <?php endif;?>
                                <?php else : ?>
                                    <td class="<?=$nomClasse?> indisponible">Indisponible</td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php
                        foreach ($avisEtudiants[$loginEtudiant] as $avis) :
                            $nomClasse = "colonne-poursuite-".str_replace(' ', '-', $avis[0]);?>
                            <?php if ($aAcces) :
                                if ($avis[2]==0 && $controleur=="ecole") : ?>
                                    <td class="<?=$nomClasse?> indisponible">
                                        Non publié
                                    </td>
                                <?php else : ?>
                                    <td class="<?=$nomClasse?>">
                                        <?=htmlspecialchars($avis[1])?>
                                    </td>
                                <?php endif;
                            else : ?>
                                <td class="<?=$nomClasse?> indisponible">
                                    Indisponible
                                </td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $precedentDisabled = $pagePrecedente ? "" : "disabled";
        $suivantDisabled = $pageSuivante ? "" : "disabled";
        ?>
        <div class='d-flex justify-content-between w-100'>
            <button <?=$precedentDisabled?> class="btn btn-primary" onclick="updateQueryParams({numeroPage: <?=$numeroPage-1?>});">PAGE PRECEDENTE</button>
            <button <?=$suivantDisabled?>   class="btn btn-primary" onclick="updateQueryParams({numeroPage: <?=$numeroPage+1?>});">PAGE SUIVANTE</button>
        </div>
    </div>
<?php else: ?>
    <p>Aucun étudiant trouvé.</p>
<?php endif; ?>
