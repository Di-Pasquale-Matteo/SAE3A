
<?php
/** @var \App\Jicursum\Modele\UtilisateurDataObject\DataObject\CompteAttente $compteAttente */
$loginHTML = htmlspecialchars($compteAttente->getLogin());
$typeHTML = htmlspecialchars($compteAttente->getType());
?>
<body>
<p>Demande de la part de : <?= $typeHTML ?> de login <?= $loginHTML ?></p>
<form action="controleurFrontal.php" method="GET">
    <input type="hidden" name="action" value="accepterDemande">
    <input type="hidden" name="login" value="<?php echo $compteAttente->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
    <button type="submit">Accepter</button>
</form>

<form action="controleurFrontal.php" method="GET">
    <input type="hidden" name="action" value="refuserDemande">
    <input type="hidden" name="login" value="<?php echo $compteAttente->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
    <button type="submit">Refuser</button>
</form>
</body>