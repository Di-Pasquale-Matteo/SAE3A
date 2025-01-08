<?php
/** @var string $adresseEmail */
?>

<div class="AuthForm">
    <h2>Modifier l'adresse e-mail'</h2>
    <form method=<?php echo \App\Jicursum\Configuration\ConfigurationSite::getDebug() ? "get" : "post"; ?> action="controleurFrontal.php">
        <input type='hidden' name='action' value='modifierEmail'>
        <input type='hidden' name='controleur' value='utilisateur'>
        <div class="Credentials">
            <div class="textfield">
                <input type="password" id="mdpAncien" name="mdpAncien" placeholder='' required>
                <label for="mdpAncien">Mot de passe</label>
            </div>
            <span class="toggle-password" id="toggle-password-ancien"
                  onclick="togglePassword('mdpAncien','toggle-password-ancien')">Montrer 👁️</span>
            <div class="textfield">
                <input type="text" id="adresseEmail" name="adresseEmail" value="<?=htmlspecialchars($adresseEmail)?>" placeholder='' required>
                <label for="adresseEmail">Nouvelle adresse e-mail</label>
            </div>
        </div>
        <input class="btn btn-primary px-3 py-2" type='submit' value="Changer l'adresse e-mail">
    </form>
</div>