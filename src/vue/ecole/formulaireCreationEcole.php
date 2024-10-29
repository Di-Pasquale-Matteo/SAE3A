<div class='AuthForm'>
    <h2>Crée un compte Ecole</h2>

    <form method="get" action="controleurFrontal.php">
        <input type="hidden" name='controleur' value='ecole'/>
        <input type="hidden" name='action' value='creerDemandeDepuisFormulaire'/>

        <div class='Credentials'>
            <div class='textfield'>
                <input type='text' id='login_id' name='login' placeholder='' required>
                <label for='login_id'>Identifiant</label>
            </div>
        <p>
            <label for="login_id">Login&#42;</label>
            <input type="text" placeholder="IUT Montpellier" name="login" id="login_id" required/>
        </p>
        <p>
            <label for="email_id">Email&#42;</label>
            <input type="email" placeholder="exemple@domaine.fr" name="email" id="email_id" required/>
        </p>

            <div class='textfield'>
                <input type='password' id='mdp_id' name='mdp' placeholder=''
                       pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$" required>
                <label for='mdp_id'>Mot de Passe</label>
            </div>
            <span class="toggle-password" onclick="togglePassword()">Montrer 👁️</span>
        </div>

        <p>Le Mot de Passe doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*</p>

        <input type='submit' value='CRÉER UN COMPTE'>
    </form>
</div>


<script src="https://unpkg.com/feather-icons"></script>
<script>
    togglePassword();
</script>

