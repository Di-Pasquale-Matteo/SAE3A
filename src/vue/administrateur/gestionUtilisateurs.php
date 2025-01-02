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

<!-- Formulaire pour ajouter un utilisateur -->
<form action="controleurFrontal.php?action=add" method="<?=(ConfigurationSite::getDebug()? 'get' : 'post') ?>">
    <input type="text" name="username" placeholder="Nom d'utilisateur" required>
    <input type="email" name="email" placeholder="Email" required>
    <select name="type" required>
        <option value="Admin">Admin</option>
        <option value="Ecole">Ecole</option>
        <option value="Prof">Prof</option>
        <option value="Etudiant">Etudiant</option>
    </select>
    <button type="submit">Ajouter</button>
</form>

<!-- Liste des utilisateurs -->
<h2>Liste des utilisateurs</h2>
<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Rôle</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php
    /** @var Utilisateur[] $users */
    foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['id']) ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td>
                <a href="controleurFrontal.php?action=delete&id=<?= $user['id'] ?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
