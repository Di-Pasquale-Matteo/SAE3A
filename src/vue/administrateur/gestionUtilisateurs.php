<?php
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Utilisateur;
/** @var String $typeUtilisateur */
$types = [
    'administrateur' => 'Administrateurs',
    'ecole' => 'Écoles',
    'etudiant' => 'Étudiant',
    'professeur' => 'Professeurs'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs</title>
</head>
<body>
<h1>Gestion des utilisateurs</h1>


<form action="controleurFrontal.php?action=ajouterAdministrateur" method="POST">
    <div class="form-group">
        <label for="login">Login</label>
        <input type="text" class="form-control" id="login" name="login" required>
    </div>
    <div class="form-group">
        <label for="mdp">Mot de passe</label>
        <input type="password" class="form-control" id="mdp" name="mdp" required>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <button type="submit" class="btn btn-primary">Créer Administrateur</button>
</form>

<form action="controleurFrontal.php?action=ajouterEcole" method="POST">
    <div class="form-group">
        <label for="loginEcole">Login Ecole</label>
        <input type="text" class="form-control" id="loginEcole" name="loginEcole" required>
    </div>
    <div class="form-group">
        <label for="mdpEcole">Mot de passe Ecole</label>
        <input type="password" class="form-control" id="mdpEcole" name="mdpEcole" required>
    </div>
    <div class="form-group">
        <label for="emailEcole">Email Ecole</label>
        <input type="email" class="form-control" id="emailEcole" name="emailEcole">
    </div>
    <div class="form-group">
        <label for="emailAValiderEcole">Email à valider</label>
        <input type="email" class="form-control" id="emailAValiderEcole" name="emailAValiderEcole">
    </div>
    <div class="form-group">
        <label for="nonceEcole">Nonce</label>
        <input type="text" class="form-control" id="nonceEcole" name="nonceEcole">
    </div>
    <button t


<!--<form action="controleurFrontal.php?action=add" method="<?php /*=ConfigurationSite::getDebug() ? 'get' : 'post' */?>">
    <input type="text" name="login" placeholder="Nom d'utilisateur" required>
    <input type="email" name="email" placeholder="Email" required>
    <select name="type" required>
        <option value="Admin">Admin</option>
        <option value="Ecole">Ecole</option>
        <option value="Prof">Prof</option>
        <option value="Etudiant">Etudiant</option>
    </select>
    <button type="submit">Ajouter</button>
</form>
-->
<div class="btn-group">
    <div class="btn-group">
        <?php foreach ($types as $type => $label): ?>
            <a href="controleurFrontal.php?action=afficherGestionUtilisateurs&typeUtilisateur=<?=$type?>"
               class="btn <?= $type === $typeUtilisateur ? 'btn-primary' : 'btn-secondary' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<table>
    <thead>
    <tr>
        <th>Login</th>
        <th>Email</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php
    /** @var Utilisateur[] $utilisateurs */
    foreach ($utilisateurs as $utilisateur): ?>
        <tr>
            <td><?=htmlspecialchars($utilisateur->getLogin())?></td>
            <td><?=htmlspecialchars($utilisateur->getEmail() ?? "Pas d'Email")?></td>
            <td>
                <a class="btn btn-danger" href="controleurFrontal.php?action=supprimer&login=<?=rawurlencode($utilisateur->getLogin())?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
