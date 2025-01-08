<?php use App\Jicursum\Configuration\ConfigurationSite;?>

<div class='AuthForm'>
    <h2>Authentification - JiCursum</h2>

    <form method='<?=ConfigurationSite::getDebug()? 'get' : 'post'?>' action='controleurFrontal.php'>

        <input type='hidden' name='action' value='verifierAuthentification'>
        <input type='hidden' name='controleur' value='utilisateur'>

        <div class='Credentials'>
            <div class='textfield'>
                <input type='text' id='login_id' name='login' placeholder='' required>
                <label for='login_id'>Identifiant</label>
            </div>

            <div class='textfield'>
                <input type='password' class="form-control" id='mdp_id' name='mdp' placeholder='' required>
                <label for='mdp_id'>Mot de Passe</label>
            </div>
            <span class="toggle-password" id="toggle_id" onclick="togglePassword()">Montrer 👁️</span>
            <a class="text-center d-block" href='controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireDemandeMdp'>Mot de passe oublié</a>
        </div>

        <input class="btn btn-primary px-3 py-2" type='submit' value='SE CONNECTER'>
    </form>

    <p class="text-center">Vous êtes une École et vous n'avez pas encore de compte ?</p>
    <a class="text-center d-block" href='controleurFrontal.php?controleur=ecole&action=afficherFormulaireCreationCompte'>Créer un compte</a>
</div>