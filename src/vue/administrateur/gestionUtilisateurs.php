<?php
use App\Jicursum\Configuration\ConfigurationSite;
use App\Jicursum\Modele\DataObject\Utilisateur;
/** @var String $typeUtilisateur */
/** @var String $typeACreer */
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

<?php
$types = [
    'administrateur' => 'Administrateurs',
    'professeur' => 'Professeurs'
];
?>
<div class="btn-group">
    <?php foreach ($types as $type => $label): ?>
        <button onclick="updateQueryParams({typeACreer: '<?=$type?>'});"
                class="btn <?= $type === $typeACreer ? 'btn-primary' : 'btn-secondary' ?>">
            <?= $label ?>
        </button>
    <?php endforeach; ?>
</div>

<form class="d-flex flex-row my-3 p-2 bg-light rounded gap-2 flex-wrap justify-content-evenly"
      action="<?= htmlspecialchars("controleurFrontal.php") ?>"
      method="<?= ConfigurationSite::getDebug() ? 'get' : 'post' ?>">
    <input type='hidden' name='action' value='ajouterUtilisateur'>
    <input type='hidden' name='typeACreer' value='<?=$typeACreer?>'>

    <?php if ($typeACreer !== "administrateur") : ?>
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
    <?php endif; ?>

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
    <button type="submit" class="btn btn-primary">Ajouter <?=ucfirst($typeACreer)?></button>
</form>

<?php
$types = [
    'administrateur' => 'Administrateurs',
    'ecole' => 'Écoles',
    'etudiant' => 'Étudiant',
    'professeur' => 'Professeurs'
];
?>
<div class="btn-group">
    <div class="btn-group">
        <?php foreach ($types as $type => $label): ?>
            <button onclick="updateQueryParams({typeUtilisateur: '<?=$type?>'});"
               class="btn <?= $type === $typeUtilisateur ? 'btn-primary' : 'btn-secondary' ?>">
                <?= $label ?>
            </button>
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
                <a class="btn btn-danger" href="controleurFrontal.php?action=supprimerUtilisateur&login=<?=rawurlencode($utilisateur->getLogin())?>">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
