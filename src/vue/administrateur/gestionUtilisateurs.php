<?php
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Utilisateur;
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
</form>-->
<table border="1">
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
            <td><?= htmlspecialchars($utilisateur->getLogin()) ?></td>
            <td><?= htmlspecialchars($utilisateur->getEmail()) ?></td>
            <td>
                <a class="btn btn-danger" href="controleurFrontal.php?action=supprimer&login=<?=rawurlencode($utilisateur->getLogin())?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
