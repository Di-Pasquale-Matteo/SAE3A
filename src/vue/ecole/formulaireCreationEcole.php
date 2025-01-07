<?php use App\Jicursum\Configuration\ConfigurationSite;?>
<!--suppress HtmlUnknownTarget -->
<div class='AuthForm'>
    <h2>Crée un compte Ecole</h2>

    <form method='<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>' action="controleurFrontal.php">
        <input type="hidden" name='controleur' value='ecole'/>
        <input type="hidden" name='action' value='creerDemandeDepuisFormulaire'/>

        <div class='Credentials'>
            <div class='textfield'>
                <input type='text' id='login_id' name='login' placeholder='' required>
                <label for='login_id'>Identifiant</label>
            </div>

            <div class='textfield'>
                <input type='text' id='nom_id' name='nom' placeholder='' required>
                <label for='nom_id'>Nom</label>
            </div>

            <div class='textfield'>
                <input type='text' id='prenom_id' name='prenom' placeholder='' required>
                <label for='prenom_id'>Prénom</label>
            </div>

            <div class="textfield">
                <input type="email" name="email" id="email_id" placeholder='' required/>
                <label for="email_id">Email</label>
            </div>

            <div class='textfield'>
                <input type='text' id='formation_id' name='formation' placeholder='' required>
                <label for='formation_id'>Formation représentée</label>
            </div>

            <div class='textfield'>
                <input type='text' id='etablissement_id' name='etablissement' placeholder='' required>
                <label for='etablissement_id'>Nom de l'établissement</label>
            </div>

            <div class='textfield'>
                <input type='password' id='mdp_id' name='mdp' placeholder=''
                       pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$" required
                       title="Doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*">
                <label for='mdp_id'>Mot de Passe</label>
            </div>
            <span class="toggle-password" id="toggle_id" onclick="togglePassword()">Montrer 👁️</span>
            <span class="form-text">Le Mot de Passe doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*</span>
        </div>
        <input class="btn btn-primary px-3 py-2" type='submit' value='CRÉER UN COMPTE'>
    </form>
</div>

