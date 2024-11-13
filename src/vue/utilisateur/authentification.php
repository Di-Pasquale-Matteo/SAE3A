<div class='AuthForm'>
    <h2>Authentification - JiCursum</h2>

    <form method='<?php use App\Jicursum\Configuration\ConfigurationSite;

    echo (ConfigurationSite::getDebug()? 'get' : 'post') ?>' action='controleurFrontal.php'>

        <input type='hidden' name='action' value='verifierAuthentification'>
        <input type='hidden' name='controleur' value='utilisateur'>

        <div class='Credentials'>
            <div class='textfield'>
                <input type='text' id='login_id' name='login' placeholder='' required>
                <label for='login_id'>Identifiant</label>
            </div>

            <div class='textfield'>
                <input type='password' id='mdp_id' name='mdp' placeholder='' required>
<!--                       pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$"-->
<!--                       title="Doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*"-->
                <label for='mdp_id'>Mot de Passe</label>
            </div>
            <span class="toggle-password" onclick="togglePassword()">Montrer 👁️</span>
        </div>

        <input type='submit' value='SE CONNECTER'>
    </form>

    <p>Vous êtes une École et vous n'avez pas encore de compte ?</p>
    <a href='controleurFrontal.php?controleur=ecole&action=afficherFormulaireCreationCompte'>Créer un compte</a>
</div>
