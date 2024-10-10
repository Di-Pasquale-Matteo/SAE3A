
<?php
/** @var Ecole $compteAttente */

use App\Jicursum\Modele\DataObject\Ecole;

$loginHTML = htmlspecialchars($compteAttente->getLogin());
?>
<link rel="stylesheet" href="../ressources/css/styleTitreTableauCentre.css">
<table>
    <thead>
    <tr>
        <th>
            Demande de la part de l'école de login <?= $loginHTML ?>
        </th>
        <th>
            <form action="controleurFrontal.php" method="GET">
                <input type="hidden" name="action" value="accepterDemande">
                <input type="hidden" name="controleur" value="administrateur">
                <input type="hidden" name="login" value="<?php echo $compteAttente->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
                <button type="submit">Accepter</button>
            </form>
        </th>
        <th>
            <form action="controleurFrontal.php" method="GET">
                <input type="hidden" name="action" value="refuserDemande">
                <input type="hidden" name="controleur" value="administrateur">
                <input type="hidden" name="login" value="<?php echo $compteAttente->getLogin(); ?>"> <!--Le formulaire encode lui même le login-->
                <button type="submit">Refuser</button>
            </form>
        </th>
    </tr>
    </thead>
</table>
