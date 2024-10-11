<!DOCTYPE html>
<html>
<body>
<form method="get" action="controleurFrontal.php">
    <input type='hidden' name='action' value='verifierAuthentification'>
    <input type="hidden" name="controleur" value="utilisateur">
    <fieldset>
        <legend>Connectez vous :</legend>
        <p>
            <label class="InputAddOn-item" for="login_id">Identifiant</label> :
            <input class="InputAddOn-field" type="text" placeholder="votre identifiant" name="login" id="login_id" required/>
        </p>
        <p>
            <label class="InputAddOn-item" for="mdp_id">Mot de Passe</label> :
            <input class="InputAddOn-field" type="text" placeholder="votre mot de passe" name="mdp" id="mdp_id" required/>
        </p>
        <p>
            <input class="InputAddOn-field" type="submit" value="Envoyer" />
        </p>
    </fieldset>
</form>
</body>
<a href="controleurFrontal.php?controleur=ecole&action=afficherFormulaireCreationCompte">Crée un compte école </a>

</html>