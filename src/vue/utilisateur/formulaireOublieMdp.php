<?php

/** @var string $login */

?>

<div class="AuthForm">
    <h2>Mot de passe oublié</h2>
    <form method=<?php echo \App\Jicursum\Configuration\ConfigurationSite::getDebug() ? "get" : "post"; ?> action="controleurFrontal.php">
        <input type='hidden' name='action' value='mdpOublie'>
        <input type='hidden' name='controleur' value='utilisateur'>
        <div class="Credentials">
            <div class="textfield">
                <input type="text" id="login" name="login" value='<?=htmlspecialchars($login)?>' required readonly>
                <label for="login">Votre login</label>
            </div>
            <div class="textfield">
                <input type="password" pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$" id="mdpNouveau"
                       name="mdpNouveau" placeholder='' required
                       title="Doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*">
                <label for="mdpNouveau">Nouveau Mot de passe</label>
            </div>
            <span class="toggle-password" id="toggle-password-nouveau"
                  onclick="togglePassword('mdpNouveau','toggle-password-nouveau')">Montrer 👁️</span>
            <div class="textfield">
                <input type="password" pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$" id="mdpDouble"
                       name="mdpDouble" placeholder='' required
                       title="Doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*">
                <label for="mdpDouble">Confirmer le mot de passe</label>
            </div>
            <span class="toggle-password" id="toggle-password-double"
                  onclick="togglePassword('mdpDouble','toggle-password-double')">Montrer 👁️</span>
            <span class="form-text">Le Mot de Passe doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*</span>
        </div>
        <input class="btn btn-primary px-3 py-2" type='submit' value='Changer le mot de passe'>
    </form>
</div>
