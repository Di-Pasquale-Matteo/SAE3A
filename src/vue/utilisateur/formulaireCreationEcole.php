<form method="post" action="controleurFrontal.php">
    <fieldset>
        <legend>Crée un compte Ecole</legend>
        <input type="hidden" name='action' value='creerDemandeDepuisFormulaire'/>

        <p>
            <label for="login_id">Login&#42;</label>
            <input type="text" placeholder="IUT Montpellier" name="login" id="login_id" required/>
        </p>

        <p>
            <label for="mdp_id">Mot de passe&#42;
                <input type="password" name="mdp" id="mdp_id" onChange="onChange()" pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9])(?=.*[a-z]*).{8,}$" required/>
                <div class="password-icon">
                    <i data-feather="eye"></i>
                    <i data-feather="eye-off"></i>
                </div>
            </label>
            <script src="https://unpkg.com/feather-icons"></script>
            <script>
                feather.replace();
            </script>
        </p>

        <div>
            <label for="confirmation_mdp_id">Confirmer le mot de passe&#42;</label>
            <input type="password" name="confirmation_mdp" id="confirmation_mdp_id" onChange="onChange()" pattern="^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9])(?=.*[a-z]*).{8,}$" required/>
            <p>
                Le mot de passe doit contenir au moins une majuscule, un chiffre et un caractère spécial parmi !@#$&*
            </p>
        </div>

        <p>
            <input type="submit" value="Valider" />
        </p>
    </fieldset>
</form>