<form method="get" action="controleurFrontal.php">
    <fieldset>
        <legend>Crée un compte Ecole</legend>
        <input type="hidden" name='controleur' value='ecole'/>
        <input type="hidden" name='action' value='creerDemandeDepuisFormulaire'/>

        <p>
            <label for="login_id">Login&#42;</label>
            <input type="text" placeholder="IUT Montpellier" name="login" id="login_id" required/>
        </p>
        <p>
            <label for="email_id">Email&#42;</label>
            <input type="email" placeholder="exemple@domaine.fr" name="email" id="email_id" required/>
        </p>

        <div>
            <p>
                <label for="mdp_id">Mot de passe&#42;</label>
                <input type="password" name="mdp" id="mdp_id" pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9]).*$" required/>
            </p>
                <div class="password-icon">
                    <i data-feather="eye"></i>
                    <i data-feather="eye-off"></i>
                </div>
            <p>
                Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*
            </p>
        </div>

        <p>
            <input type="submit" value="Valider" />
        </p>
    </fieldset>
</form>

<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>

