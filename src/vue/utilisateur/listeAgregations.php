<?php

use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Lib\ConnexionUtilisateur;
use App\Jicursum\Modele\DataObject\Agregation;

/** @var Agregation[] $agregations */
$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>
<!--suppress HtmlUnknownTarget -->
<style>
    table td:nth-child(1) {width: 20%;}
    table td:nth-child(2) {width: 50%;}
    table td:nth-child(3) {width: 15%;}
    table td:nth-child(4) {width: 15%;}
</style>

<h1>Liste des agrégations</h1>
<table class='mb-5'>
    <thead>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th class='text-center'>Voir les détails et modifier</th>
        <th class='text-center'>Supprimer</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($agregations as $agregation) :
        $numero = htmlspecialchars($agregation->getNumero());
        $nom = htmlspecialchars($agregation->getNom());
        $numeroURL = rawurlencode($agregation->getNumero()); ?>
            <tr>
                <td><?=$numero?></td>
                <td><?=$nom?></td>
                <td class='text-center'><a href='controleurFrontal.php?controleur=<?=$controleur?>&action=afficherContenuAgregation&numAgregation=<?=$numeroURL?>'>
                <img src='../ressources/images/button_icons/edit.svg' alt='Bouton détails ou modifier' id='loupeEtCrayon' class='hoverInvert'>
                </a></td>
                <td class='text-center'>
                    <a href='controleurFrontal.php?controleur=<?=$controleur?>&action=supprimerAgregation&numAgregation=<?=$numeroURL?>'>
                        <img src='../ressources/images/button_icons/trash.svg' alt='Bouton supprimer' width='50'>
                    </a>
                </td>
            </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class='d-flex flex-column align-items-center'>
    <h3>Créer une agrégation</h3>

    <form method="<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>" action="controleurFrontal.php" class='d-flex flex-row align-items-center formAjout'>
        <input type="hidden" name="action" value="ajouterAgregation">
        <input type='hidden' name='controleur' value='<?=$controleur?>'>

        <div class="form-floating">
            <input class="form-control" type="text" id="numAgregation_id" name="numAgregation" placeholder="" required>
            <label for="numAgregation_id">Numéro</label>
        </div>

        <div class="form-floating">
            <input class="form-control" type="text" id="nomAgregation_id" name="nomAgregation" placeholder="">
            <label for="nomAgregation_id">Nom</label>
        </div>

        <input class="btn btn-primary" type='submit' value='Créer'>
    </form>
</div>

<style>
    tr:hover td .hoverInvert{filter: invert();}
</style>
