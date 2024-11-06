<?php
use App\Jicursum\Lib\ConnexionUtilisateur;

$controleur = ConnexionUtilisateur::getTypeUtilisateurConnecte();
?>

<div id="agregForm">
<h3>Créer une agrégation</h3>

<form method="get" action="controleurFrontal.php">
    <input type="hidden" name="action" value="ajouterAggregation">
    <input type='hidden' name='controleur' value='<?=$controleur?>'>

    <div class="textfield">
        <input type="text" id="numAggregation_id" name="numAggregation" placeholder="" required>
        <label for="numAggregation_id">Numéro</label>
    </div>

    <div class="textfield">
        <input type="text" id="nomAggregation_id" name="nomAggregation" placeholder="">
        <label for="nomAggregation_id">Nom</label>
    </div>

    <input type='submit' value='Créer'>
</form>
</div>