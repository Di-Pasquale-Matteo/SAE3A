<div class="AuthForm">
    <h2>Mot de passe oublié</h2>
    <form method=<?php echo \App\Jicursum\Configuration\ConfigurationSite::getDebug() ? "get" : "post"; ?> action="controleurFrontal.php">
        <input type='hidden' name='action' value='envoieMailOublieMdp'>
        <input type='hidden' name='controleur' value='utilisateur'>
        <div class="Credentials">
            <div class="textfield">
                <input type="text" id="login" name="login" placeholder='' required>
                <label for="login">Votre login</label>
            </div>
        </div>
        <input class="btn btn-primary px-3 py-2" type='submit' value='Demander le changement de mot de passe'>
    </form>
</div>
